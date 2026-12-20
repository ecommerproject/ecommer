<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\BakongKhqrService;
use App\Services\StoreSettingService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class CheckoutController extends Controller
{
    public function checkout(Request $request): View|RedirectResponse
    {
        if (! auth()->check()) {
            return redirect()->guest(route('login'))->with('info', $this->resolveLocale($request) === 'km'
                ? 'សូមចូលគណនីពិតប្រាកដរបស់អ្នកជាមុនសិន ដើម្បីបន្តការទិញទំនិញ!'
                : 'Please log in to your account before proceeding to checkout!');
        }
        /*
        }
    {
        // */
        $locale = $this->resolveLocale($request);
        $user = auth()->user();
        $settings = StoreSettingService::all();

        $directItem = null;
        if ($request->filled('product_id')) {
            $product = Product::find($request->input('product_id'));
            if ($product) {
                $qty = max(1, (int) $request->input('qty', 1));
                $optionDesc = [];
                if ($request->filled('color')) {
                    $optionDesc[] = $request->input('color');
                }
                if ($request->filled('size')) {
                    $optionDesc[] = $request->input('size');
                }
                $baseName = $locale === 'km'
                    ? ($product->name_km ?: $product->name_en ?: $product->name ?? 'Product')
                    : ($product->name_en ?: $product->name_km ?: $product->name ?? 'Product');
                $name = $baseName.(! empty($optionDesc) ? ' ('.implode(', ', $optionDesc).')' : '');

                $directItem = [
                    'id' => (string) $product->id,
                    'name' => $name,
                    'price' => (float) $product->price,
                    'quantity' => $qty,
                    'image' => $request->input('image') ?: $product->main_image,
                ];
            }
        }

        return view('store.pages.checkout', [
            'locale' => $locale,
            'user' => $user,
            'translations' => __('store'),
            'settings' => $settings,
            'directItem' => $directItem,
        ]);
    }

    public function placeOrder(Request $request): JsonResponse|RedirectResponse
    {
        if (! auth()->check()) {
            return response()->json([
                'success' => false,
                'redirect' => route('login'),
                'message' => 'សូមចូលគណនីពិតប្រាកដជាមុនសិន ទើបអាចធ្វើការកុម្ម៉ង់ទិញបាន!',
            ], 401);
        }
        /*
        }
    {
        // */
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'min:2', 'max:100'],
            'customer_phone' => ['required', 'string', 'min:8', 'max:25'],
            'customer_email' => ['nullable', 'email', 'max:100'],
            'delivery_method' => ['nullable', 'string', 'in:delivery,pickup'],
            'province' => ['required_unless:delivery_method,pickup', 'nullable', 'string', 'max:100'],
            'street_address' => ['required_unless:delivery_method,pickup', 'nullable', 'string', 'min:3', 'max:500'],
            'payment_method' => ['required', 'string', 'in:aba_pay,bakong,cod'],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.name' => ['required', 'string', 'max:255'],
            'items.*.price' => ['required', 'numeric', 'min:0'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.image' => ['nullable', 'string', 'max:500'],
            'items.*.id' => ['nullable'],
        ]);

        // Calculate Subtotal & Shipping
        $subtotal = 0;
        $orderItems = [];
        foreach ($validated['items'] as $it) {
            $price = (float) $it['price'];
            $qty = (int) $it['quantity'];
            $subtotal += ($price * $qty);

            $orderItems[] = [
                'id' => $it['id'] ?? null,
                'name' => $it['name'],
                'price' => $price,
                'quantity' => $qty,
                'image' => $it['image'] ?? 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=100&auto=format&fit=crop&q=80',
            ];

            // If ID matches product, decrease stock
            if (! empty($it['id'])) {
                $product = Product::find($it['id']);
                if ($product && $product->stock > 0) {
                    $product->decrement('stock', min($product->stock, $qty));
                }
            }
        }

        $deliveryMethod = ($validated['delivery_method'] ?? 'delivery') === 'pickup' ? 'pickup' : 'delivery';
        $shippingFee = 0.00;

        if ($deliveryMethod === 'pickup') {
            $settings = StoreSettingService::all();
            $storeAddress = trim((string) ($settings['store_address'] ?? 'Phnom Penh, Cambodia'));
            $fullAddress = 'មកយកផ្ទាល់នៅហាង (Store Pickup) — '.$storeAddress;
        } else {
            $province = trim((string) ($validated['province'] ?? ''));
            $streetAddress = trim((string) ($validated['street_address'] ?? ''));
            // Avoid repeatedly appending the province if street_address already includes it (e.g. from saved user->address).
            if ($province !== '' && str_contains(mb_strtolower($streetAddress), mb_strtolower($province))) {
                $fullAddress = $streetAddress;
            } else {
                $fullAddress = trim($streetAddress.($province !== '' ? ', '.$province : ''), ', ');
            }
        }

        $totalAmount = round($subtotal, 2);

        // Determine payment method label & status
        $paymentMethodLabels = [
            'aba_pay' => 'ABA PAY (KHQR)',
            'bakong' => 'Bakong KHQR',
            'cod' => 'Cash on Delivery (COD)',
        ];
        $paymentMethodName = $paymentMethodLabels[$validated['payment_method']] ?? 'ABA PAY (KHQR)';

        // Payment starts as pending until verified via Bakong Open API / receipt or COD
        $paymentStatus = 'pending';
        $orderStatus = 'processing';

        // Auto-associate or create Customer Account in Users table
        $currentUser = auth()->user();
        if ($currentUser) {
            $email = $currentUser->email;
            $customerUser = $currentUser;
            $customerUser->update([
                'name' => $validated['customer_name'] ?: $currentUser->name,
                'phone' => $validated['customer_phone'] ?: $currentUser->phone,
                'address' => $deliveryMethod === 'delivery' ? ($fullAddress ?: $currentUser->address) : $currentUser->address,
            ]);
        } else {
            $email = ! empty($validated['customer_email']) ? trim($validated['customer_email']) : ('shopper.'.preg_replace('/[^0-9]/', '', $validated['customer_phone']).'@daramarket.com');
            $customerUser = User::where('email', $email)
                ->orWhere('phone', $validated['customer_phone'])
                ->first();

            if (! $customerUser) {
                $customerUser = User::create([
                    'name' => $validated['customer_name'],
                    'email' => $email,
                    'phone' => $validated['customer_phone'],
                    'address' => $fullAddress,
                    'password' => Hash::make(Str::random(12)),
                    'is_admin' => false,
                    'email_verified_at' => now(),
                ]);
            } else {
                // Update phone / address if empty
                $customerUser->update([
                    'name' => $validated['customer_name'],
                    'phone' => $validated['customer_phone'],
                    'address' => $fullAddress,
                ]);
            }
        }

        // Generate unique order number
        $orderNumber = 'ORD-2026-'.str_pad((string) mt_rand(1050, 9999), 4, '0', STR_PAD_LEFT);

        $order = Order::create([
            'order_number' => $orderNumber,
            'customer_name' => $validated['customer_name'],
            'customer_email' => $email,
            'customer_phone' => $validated['customer_phone'],
            'shipping_address' => $fullAddress,
            'total_amount' => $totalAmount,
            'payment_method' => $paymentMethodName,
            'payment_status' => $paymentStatus,
            'order_status' => $orderStatus,
            'items' => $orderItems,
            'notes' => $validated['notes'] ?? null,
        ]);

        // Persist one canonical KHQR payload + MD5 per order. The QR shown to the
        // customer and the MD5 sent to Bakong must always be the same string.
        if ($order->isKhqrPayment()) {
            $this->ensureKhqrForOrder($order);
        }

        $redirectUrl = route('store.order.success', $order->id);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'ការបញ្ជាទិញទទួលបានជោគជ័យ!',
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'total_amount' => number_format($totalAmount, 2),
                'payment_method' => $paymentMethodName,
                'redirect_url' => $redirectUrl,
            ]);
        }

        return redirect($redirectUrl);
    }

    public function orderSuccess(Request $request, Order $order): View
    {
        // */
        $locale = $this->resolveLocale($request);
        $settings = StoreSettingService::all();
        $exchangeRate = (float) ($settings['exchange_rate'] ?? 4100);
        $totalKhr = round((float) $order->total_amount * $exchangeRate);

        // Reuse the canonical KHQR payload stored when the order was created so
        // the displayed QR always matches the MD5 we later verify with Bakong.
        $isKhqrOrder = $order->isKhqrPayment();
        $khqrPayload = $isKhqrOrder ? $this->ensureKhqrForOrder($order) : '';
        $khqrMd5 = $order->khqr_md5 ?: ($khqrPayload !== '' ? md5($khqrPayload) : '');
        // A relative URL avoids broken QRs when APP_URL/proxy scheme differs
        // from the public domain (mixed content, localhost URLs behind a proxy).
        $khqrImageUrl = $isKhqrOrder
            ? route('store.order.qr', ['order' => $order->id, 'v' => $khqrMd5 ?: $order->id], absolute: false)
            : '';

        return view('store.pages.order-success', [
            'locale' => $locale,
            'order' => $order,
            'translations' => __('store'),
            'settings' => $settings,
            'khqrPayload' => $khqrPayload,
            'khqrMd5' => $khqrMd5,
            'bakongConfigured' => ! empty(config('services.bakong.token')) || ! empty($settings['bakong_api_token']),
            'khqrImageUrl' => $khqrImageUrl,
            'totalKhr' => $totalKhr,
        ]);
    }

    public function uploadReceipt(Request $request, Order $order): JsonResponse|RedirectResponse
    {
        // A receipt is proof for the admin to review, not a payment confirmation.
        // The order stays pending until Bakong confirms it or an admin verifies it.
        if ($order->payment_status === 'paid') {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'already_paid' => true,
                    'message' => 'ការទូទាត់នេះត្រូវបានផ្ទៀងផ្ទាត់រួចហើយ។',
                ]);
            }

            return back()->with('success', 'This order is already paid.');
        }

        $validated = $request->validate([
            'payment_proof' => ['required', 'file', 'mimes:jpeg,png,jpg,webp,pdf', 'max:10240'],
            'transaction_ref' => ['nullable', 'string', 'max:100'],
        ]);

        $file = $request->file('payment_proof');
        $path = $file->store('receipts', 'public');

        $order->update([
            'payment_proof' => '/storage/'.$path,
            'transaction_ref' => $validated['transaction_ref'] ?? $order->transaction_ref,
            'payment_status' => $order->payment_status === 'paid' ? 'paid' : 'pending',
        ]);

        $message = 'បានផ្ញើបង្កាន់ដៃបង់ប្រាក់! ក្រុមការងារនឹងផ្ទៀងផ្ទាត់ និងបញ្ជាក់ការទូទាត់របស់អ្នក។ (Receipt received, awaiting verification)';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'pending_verification' => true,
                'message' => $message,
                'proof_url' => '/storage/'.$path,
                'transaction_ref' => $order->transaction_ref,
            ]);
        }

        return back()->with('success', $message);
    }

    public function checkBakongPayment(Request $request, Order $order): JsonResponse
    {
        if ($order->payment_status === 'paid') {
            return response()->json([
                'ok' => true,
                'paid' => true,
                'already_paid' => true,
                'transaction_ref' => $order->transaction_ref,
                'redirect_url' => route('store.order.success', $order->id).'?invoice=1',
            ]);
        }

        if (! $order->isKhqrPayment()) {
            return response()->json([
                'ok' => false,
                'paid' => false,
                'message' => 'This order is not paid through Bakong KHQR.',
            ], 422);
        }

        $settings = StoreSettingService::all();
        $khqrPayload = $this->ensureKhqrForOrder($order);

        // Never trust a client-supplied MD5: it could point at someone else's
        // transaction and would let an attacker mark this order as paid.
        $md5 = (string) ($order->khqr_md5 ?: md5($khqrPayload));
        if ($order->khqr_md5 !== $md5) {
            $order->forceFill(['khqr_md5' => $md5])->save();
        }

        $settingsToken = trim((string) ($settings['bakong_api_token'] ?? ''));
        $result = BakongKhqrService::checkTransactionByMd5($md5, $settingsToken !== '' ? $settingsToken : null);

        if ($result['paid']) {
            $txData = $result['data'] ?? [];
            $verification = $this->verifyBakongTransaction($txData, $order, $this->bakongAccountId($settings));

            if (! $verification['ok']) {
                Log::warning('Bakong payment mismatch for order', [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                    'reason' => $verification['message'],
                    'transaction' => $txData,
                ]);

                return response()->json([
                    'ok' => false,
                    'paid' => false,
                    'configured' => true,
                    'message' => $verification['message'],
                ], 422);
            }

            $txRef = $txData['hash']
                ?? $txData['externalRef']
                ?? $txData['transactionId']
                ?? ('KHQR-'.strtoupper(substr($md5, 0, 8)));

            $order->update([
                'payment_status' => 'paid',
                'order_status' => $order->order_status === 'pending' ? 'processing' : $order->order_status,
                'transaction_ref' => (string) $txRef,
            ]);

            return response()->json([
                'ok' => true,
                'paid' => true,
                'transaction_ref' => $order->transaction_ref,
                'redirect_url' => route('store.order.success', $order->id).'?invoice=1',
            ]);
        }

        return response()->json([
            'ok' => $result['ok'],
            'paid' => false,
            'code' => $result['code'] ?? null,
            'configured' => ! empty(config('services.bakong.token')) || ! empty($settings['bakong_api_token']),
            'message' => $result['message'],
        ]);
    }

    /**
     * Serve the order's real KHQR as a PNG generated on our own server.
     */
    public function khqrImage(Order $order): Response
    {
        $payload = $this->ensureKhqrForOrder($order);
        $png = BakongKhqrService::renderQrPng($payload, 420);

        return response($png, 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'inline; filename="KHQR-'.$order->order_number.'.png"',
            // Always revalidate: a previously cached broken render must never
            // keep a blank QR on the page. The ?v= hash busts URL-level caches.
            'Cache-Control' => 'no-store, max-age=0',
        ]);
    }

    /**
     * Return (and persist) the single canonical KHQR payload for an order.
     */
    private function ensureKhqrForOrder(Order $order): string
    {
        $settings = StoreSettingService::all();
        $bakongId = $this->bakongAccountId($settings);
        $accountTlv = '00'.str_pad((string) strlen($bakongId), 2, '0', STR_PAD_LEFT).$bakongId;

        $nowMs = (int) floor(microtime(true) * 1000);
        $stored = (string) ($order->khqr_payload ?? '');
        $storedExpiryMs = $stored !== '' ? BakongKhqrService::extractExpirationTimestamp($stored) : null;
        $isPaid = $order->payment_status === 'paid';
        $hasValidDynamicExpiry = (float) $order->total_amount <= 0
            || $isPaid
            || ($storedExpiryMs !== null && $storedExpiryMs > $nowMs);

        if ($stored !== '' && str_contains($stored, $accountTlv) && $hasValidDynamicExpiry) {
            if (! $order->khqr_md5) {
                $order->forceFill(['khqr_md5' => md5($stored)])->save();
            }

            return $stored;
        }

        $merchantName = $this->bakongMerchantName($settings, $bakongId);
        $expiresMs = $nowMs + (15 * 60 * 1000);

        $payload = BakongKhqrService::generateKhqr(
            bakongId: $bakongId,
            merchantName: $merchantName,
            merchantCity: 'Phnom Penh',
            amount: (float) $order->total_amount,
            currency: 'USD',
            billNumber: (string) $order->order_number,
            accountInformation: $this->bakongAccountInformation($settings),
            acquiringBank: $this->bakongAcquiringBank($settings),
            creationTimestamp: (string) $nowMs,
            expirationTimestamp: (string) $expiresMs
        );

        $order->forceFill([
            'khqr_payload' => $payload,
            'khqr_md5' => md5($payload),
            'khqr_generated_at' => now(),
        ])->save();

        return $payload;
    }

    private function bakongAccountId(array $settings): string
    {
        $fromSettings = trim((string) ($settings['bakong_account_id'] ?? ''));
        if ($fromSettings !== '') {
            return $fromSettings;
        }

        return (string) (config('services.bakong.account_id') ?: 'khqr@aclb');
    }

    private function bakongAccountInformation(array $settings): ?string
    {
        $value = trim((string) ($settings['bakong_account_information'] ?? ''));
        if ($value === '') {
            $value = trim((string) config('services.bakong.account_information'));
        }

        return $value !== '' ? $value : null;
    }

    private function bakongAcquiringBank(array $settings): ?string
    {
        $value = trim((string) ($settings['bakong_acquiring_bank'] ?? ''));
        if ($value === '') {
            $value = trim((string) config('services.bakong.acquiring_bank'));
        }

        return $value !== '' ? $value : null;
    }

    private function bakongMerchantName(array $settings, string $bakongId): string
    {
        $configured = trim((string) ($settings['bakong_merchant_name'] ?? ''));
        if ($configured !== '') {
            return $configured;
        }

        return strtoupper(str_replace('_', ' ', strtok($bakongId, '@') ?: 'NY NET'));
    }

    /**
     * Confirm that the Bakong transaction really belongs to this order.
     *
     * @param  array<string, mixed>  $txData
     * @return array{ok: bool, message: string}
     */
    private function verifyBakongTransaction(array $txData, Order $order, string $bakongAccountId): array
    {
        $amount = $txData['amount'] ?? $txData['transactionAmount'] ?? $txData['transaction_amount'] ?? null;
        if ($amount === null || ! is_numeric($amount)) {
            return ['ok' => false, 'message' => 'Bakong did not return a transaction amount; refusing to mark the order paid.'];
        }

        $paidAmount = (float) $amount;
        $expectedAmount = (float) $order->total_amount;
        if (abs($paidAmount - $expectedAmount) > 0.01) {
            return [
                'ok' => false,
                'message' => 'Paid amount '.number_format($paidAmount, 2).' does not match order total '.number_format($expectedAmount, 2).'.',
            ];
        }

        $currency = strtoupper(trim((string) ($txData['currency'] ?? $txData['currencyCode'] ?? $txData['currency_code'] ?? '')));
        if ($currency !== '' && ! in_array($currency, ['USD', '840'], true)) {
            return ['ok' => false, 'message' => "Unexpected payment currency ({$currency}); this order is priced in USD."];
        }

        $toAccount = $txData['toAccountId'] ?? $txData['to_account_id'] ?? $txData['receiverAccountId'] ?? $txData['receiver_account_id'] ?? null;
        if (is_string($toAccount) && trim($toAccount) !== '' && strcasecmp(trim($toAccount), trim($bakongAccountId)) !== 0) {
            return ['ok' => false, 'message' => 'Payment was sent to a different Bakong account.'];
        }

        $status = strtoupper(trim((string) ($txData['paymentStatus'] ?? $txData['status'] ?? '')));
        if ($status !== '' && ! in_array($status, ['SUCCESS', 'SUCCEEDED', 'COMPLETED', 'PAID'], true)) {
            return ['ok' => false, 'message' => "Bakong transaction status is {$status}, not a completed payment."];
        }

        return ['ok' => true, 'message' => 'Transaction verified.'];
    }

    private function resolveLocale(Request $request): string
    {
        $requestedLocale = $request->query('lang');
        if (is_string($requestedLocale) && in_array($requestedLocale, config('store.supported_locales'), true)) {
            $request->session()->put('store_locale', $requestedLocale);
        }
        $locale = $request->session()->get('store_locale', config('store.default_locale'));
        app()->setLocale($locale);

        return $locale;
    }
}
