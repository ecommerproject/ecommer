<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use App\Services\BakongKhqrService;
use App\Services\StoreSettingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BakongCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_placing_a_khqr_order_stores_the_payload_and_matching_md5(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('store.checkout.place'), [
            'customer_name' => 'Dara Shopper',
            'customer_phone' => '0714504547',
            'province' => 'Phnom Penh',
            'street_address' => 'Street 271',
            'payment_method' => 'bakong',
            'items' => [
                ['name' => 'Everyday backpack', 'price' => 12.50, 'quantity' => 1],
            ],
        ])->assertRedirect();

        $order = Order::query()->latest('id')->firstOrFail();

        $this->assertSame('pending', $order->payment_status);
        $this->assertTrue($order->isKhqrPayment());
        $this->assertNotEmpty($order->khqr_payload);
        $this->assertSame(md5($order->khqr_payload), $order->khqr_md5);
        $this->assertSame('12.50', $order->total_amount);

        $settings = StoreSettingService::all();
        $accountId = $settings['bakong_account_id'];
        $this->assertStringContainsString('00'.str_pad((string) strlen($accountId), 2, '0', STR_PAD_LEFT).$accountId, $order->khqr_payload);
        $this->assertStringContainsString('5303840', $order->khqr_payload);
        $expiryMs = BakongKhqrService::extractExpirationTimestamp($order->khqr_payload);
        $this->assertNotNull($expiryMs);
        $this->assertGreaterThan((int) floor(microtime(true) * 1000), $expiryMs);
    }

    public function test_legacy_or_expired_khqr_payload_is_regenerated_with_tag_99(): void
    {
        $order = $this->makeKhqrOrder();
        $accountId = StoreSettingService::all()['bakong_account_id'];

        // Simulate a previously persisted dynamic payload without Tag 99.
        $legacyPayload = BakongKhqrService::generateKhqr(
            bakongId: $accountId,
            merchantName: 'NY NET',
            merchantCity: 'Phnom Penh',
            amount: (float) $order->total_amount,
            currency: 'USD',
            billNumber: (string) $order->order_number
        );
        $order->forceFill([
            'khqr_payload' => $legacyPayload,
            'khqr_md5' => md5($legacyPayload),
        ])->save();

        $this->get(route('store.order.qr', $order))->assertOk();

        $fresh = $order->fresh();
        $this->assertNotSame($legacyPayload, $fresh->khqr_payload);
        $this->assertSame(md5($fresh->khqr_payload), $fresh->khqr_md5);
        $this->assertNotNull(BakongKhqrService::extractExpirationTimestamp($fresh->khqr_payload));
    }

    public function test_store_pickup_checkout_charges_zero_delivery_fee(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('store.checkout.place'), [
            'customer_name' => 'Dara Shopper',
            'customer_phone' => '0714504547',
            'delivery_method' => 'pickup',
            'payment_method' => 'bakong',
            'items' => [
                ['name' => 'Pure Glow 50ml', 'price' => 0.20, 'quantity' => 1],
            ],
        ])->assertRedirect();

        $order = Order::query()->latest('id')->firstOrFail();

        $this->assertSame('0.20', $order->total_amount);
        $this->assertStringContainsString('Store Pickup', $order->shipping_address);
        $this->assertStringContainsString('54040.20', $order->khqr_payload);
    }

    public function test_the_khqr_route_returns_a_real_png(): void
    {
        $order = $this->makeKhqrOrder();

        $response = $this->get(route('store.order.qr', $order));

        $response->assertOk();
        $this->assertSame('image/png', $response->headers->get('content-type'));
        $this->assertStringStartsWith("\x89PNG\r\n\x1a\n", $response->getContent());

        // The served PNG must be structurally decodable, not just a valid header.
        [$width, $height, $idat] = $this->readPngChunks($response->getContent());
        $raw = gzuncompress($idat);

        $this->assertGreaterThan(100, $width);
        $this->assertSame($height * (1 + $width * 3), strlen($raw));
    }

    public function test_payment_check_always_uses_the_server_stored_md5(): void
    {
        $order = $this->makeKhqrOrder();
        $clientMd5 = str_repeat('a', 32);

        Http::fake([
            '*/check_transaction_by_md5' => Http::response([
                'responseCode' => 1,
                'responseMessage' => 'Transaction not found',
            ]),
        ]);

        $this->postJson(route('store.order.check-bakong', $order), ['md5' => $clientMd5])
            ->assertOk()
            ->assertJson(['paid' => false, 'code' => 1]);

        Http::assertSent(function (ClientRequest $request) use ($order, $clientMd5): bool {
            return str_contains($request->url(), 'check_transaction_by_md5')
                && ($request['md5'] ?? null) === $order->fresh()->khqr_md5
                && ($request['md5'] ?? null) !== $clientMd5;
        });

        $this->assertSame('pending', $order->fresh()->payment_status);
    }

    public function test_payment_is_rejected_when_the_amount_does_not_match_the_order(): void
    {
        $order = $this->makeKhqrOrder();
        $accountId = StoreSettingService::all()['bakong_account_id'];

        Http::fake([
            '*/check_transaction_by_md5' => Http::response([
                'responseCode' => 0,
                'responseMessage' => 'Success',
                'data' => [
                    'hash' => 'tx-wrong-amount',
                    'amount' => 1.00,
                    'currency' => 'USD',
                    'toAccountId' => $accountId,
                ],
            ]),
        ]);

        $this->postJson(route('store.order.check-bakong', $order))
            ->assertStatus(422)
            ->assertJson(['paid' => false]);

        $this->assertSame('pending', $order->fresh()->payment_status);
    }

    public function test_payment_is_rejected_when_sent_to_another_bakong_account(): void
    {
        $order = $this->makeKhqrOrder();

        Http::fake([
            '*/check_transaction_by_md5' => Http::response([
                'responseCode' => 0,
                'responseMessage' => 'Success',
                'data' => [
                    'hash' => 'tx-wrong-account',
                    'amount' => (float) $order->total_amount,
                    'currency' => 'USD',
                    'toAccountId' => 'someone_else@aclb',
                ],
            ]),
        ]);

        $this->postJson(route('store.order.check-bakong', $order))
            ->assertStatus(422)
            ->assertJson(['paid' => false]);

        $this->assertSame('pending', $order->fresh()->payment_status);
    }

    public function test_a_verified_matching_transaction_marks_the_order_paid(): void
    {
        $order = $this->makeKhqrOrder();
        $accountId = StoreSettingService::all()['bakong_account_id'];

        Http::fake([
            '*/check_transaction_by_md5' => Http::response([
                'responseCode' => 0,
                'responseMessage' => 'Success',
                'data' => [
                    'hash' => 'tx-paid-123',
                    'amount' => (float) $order->total_amount,
                    'currency' => 'USD',
                    'toAccountId' => $accountId,
                ],
            ]),
        ]);

        $this->postJson(route('store.order.check-bakong', $order))
            ->assertOk()
            ->assertJson(['paid' => true, 'transaction_ref' => 'tx-paid-123']);

        $order->refresh();
        $this->assertSame('paid', $order->payment_status);
        $this->assertSame('tx-paid-123', $order->transaction_ref);
    }

    public function test_cod_orders_cannot_be_confirmed_through_bakong(): void
    {
        $order = $this->makeKhqrOrder('Cash on Delivery (COD)');

        $this->postJson(route('store.order.check-bakong', $order))
            ->assertStatus(422)
            ->assertJson(['paid' => false]);

        Http::assertNothingSent();
    }

    public function test_uploading_a_receipt_keeps_the_order_pending_until_verified(): void
    {
        Storage::fake('public');

        $order = $this->makeKhqrOrder();

        $this->post(route('store.order.upload-receipt', $order), [
            'payment_proof' => UploadedFile::fake()->create('slip.jpg', 100, 'image/jpeg'),
            'transaction_ref' => 'REF-998877',
        ], ['Accept' => 'application/json'])
            ->assertOk()
            ->assertJson(['success' => true, 'pending_verification' => true]);

        $order->refresh();
        $this->assertSame('pending', $order->payment_status);
        $this->assertSame('REF-998877', $order->transaction_ref);
        $this->assertStringContainsString('/storage/receipts/', $order->payment_proof);
    }

    public function test_order_success_page_shows_the_khqr_card_only_for_khqr_orders(): void
    {
        $khqrOrder = $this->makeKhqrOrder();
        $khqrPath = '/order/'.$khqrOrder->id.'/khqr.png';

        $this->get(route('store.order.success', ['order' => $khqrOrder, 'lang' => 'en']))
            ->assertOk()
            ->assertSee($khqrPath, false)
            ->assertSee('Verify Payment Now')
            ->assertDontSee('Upload Payment Slip')
            ->assertSee('retryQrImage', false);

        $codOrder = $this->makeKhqrOrder('Cash on Delivery (COD)');
        $this->get(route('store.order.success', ['order' => $codOrder, 'lang' => 'en']))
            ->assertOk()
            ->assertDontSee('/order/'.$codOrder->id.'/khqr.png', false)
            ->assertDontSee('Upload Payment Slip')
            ->assertSee('Cash on Delivery');
    }

    /**
     * @return array{0: int, 1: int, 2: string}
     */
    private function readPngChunks(string $png): array
    {
        $offset = 8;
        $width = $height = 0;
        $idat = '';

        while ($offset < strlen($png)) {
            $length = unpack('N', substr($png, $offset, 4))[1];
            $type = substr($png, $offset + 4, 4);
            $data = substr($png, $offset + 8, $length);
            $offset += 12 + $length;

            if ($type === 'IHDR') {
                $width = unpack('N', substr($data, 0, 4))[1];
                $height = unpack('N', substr($data, 4, 4))[1];
            } elseif ($type === 'IDAT') {
                $idat .= $data;
            } elseif ($type === 'IEND') {
                break;
            }
        }

        return [$width, $height, $idat];
    }

    private function makeKhqrOrder(string $paymentMethod = 'Bakong KHQR'): Order
    {
        return Order::create([
            'order_number' => 'ORD-TEST-'.mt_rand(100000, 999999),
            'customer_name' => 'Dara Shopper',
            'customer_email' => 'dara@example.com',
            'customer_phone' => '0714504547',
            'shipping_address' => 'Street 271, Phnom Penh',
            'total_amount' => 13.50,
            'payment_method' => $paymentMethod,
            'payment_status' => 'pending',
            'order_status' => 'processing',
            'items' => [
                ['name' => 'Everyday backpack', 'price' => 12.50, 'quantity' => 1],
            ],
        ]);
    }
}
