<?php

namespace Tests\Unit;

use App\Services\BakongKhqrService;
use PHPUnit\Framework\TestCase;

class BakongKhqrTest extends TestCase
{
    /**
     * Official KHQR specification example. If this payload and MD5 change, the
     * generator is no longer producing a standard KHQR string.
     */
    private const OFFICIAL_PAYLOAD = '00020101021229180014jonhsmith@nbcq52045999530311654035005802KH5910Jonh Smith6010PHNOM PENH99170013173949577872263046894';

    public function test_it_matches_the_official_khqr_test_vector(): void
    {
        $payload = BakongKhqrService::generateKhqr(
            bakongId: 'jonhsmith@nbcq',
            merchantName: 'Jonh Smith',
            merchantCity: 'PHNOM PENH',
            amount: 500,
            currency: 'KHR',
            billNumber: '',
            mobileNumber: null,
            accountInformation: null,
            acquiringBank: null,
            creationTimestamp: '1739495778722'
        );

        $this->assertSame(self::OFFICIAL_PAYLOAD, $payload);
        $this->assertSame('b1c250304b8594e4c6b53dd44791b57a', md5($payload));
    }

    public function test_tag_29_contains_the_bakong_account_not_the_emv_guid(): void
    {
        $payload = BakongKhqrService::generateKhqr(
            bakongId: 'ny_net@aclb',
            merchantName: 'NY NET',
            merchantCity: 'Phnom Penh',
            amount: 27.50,
            currency: 'USD',
            billNumber: 'ORD-2026-1050'
        );

        // 29 15 00 11 ny_net@aclb
        $this->assertStringContainsString('29150011ny_net@aclb', $payload);
        $this->assertStringNotContainsString('A000000727', $payload);
        $this->assertStringContainsString('5303840', $payload);
        $this->assertStringContainsString('540527.50', $payload);
        $this->assertStringContainsString('62170113ORD-2026-1050', $payload);
    }

    public function test_it_reproduces_the_real_merchant_tag_29_layout(): void
    {
        // The production account is khqr@aclb with account info 0714504547 and
        // acquiring bank ACLEDA. Tag 29 must encode all three exactly.
        $payload = BakongKhqrService::generateKhqr(
            bakongId: 'khqr@aclb',
            merchantName: 'NY NET',
            merchantCity: 'Phnom Penh',
            amount: 13.50,
            currency: 'USD',
            billNumber: 'ORD-2026-1050',
            mobileNumber: '0714504547',
            accountInformation: '0714504547',
            acquiringBank: 'ACLEDA'
        );

        $this->assertStringStartsWith(
            '00020101021229370009khqr@aclb011007145045470206ACLEDA520459995303840540513.50',
            $payload
        );
    }

    public function test_it_renders_a_real_png_qr_code_without_gd(): void
    {
        $png = BakongKhqrService::renderQrPng(self::OFFICIAL_PAYLOAD, 320);

        $this->assertStringStartsWith("\x89PNG\r\n\x1a\n", $png);
        $this->assertStringContainsString('IHDR', $png);
        $this->assertStringContainsString('IDAT', $png);
        $this->assertGreaterThan(500, strlen($png));
    }

    /**
     * Regression: an earlier renderer replaced a module's run with too many
     * bytes, so every following scanline shifted and the PNG became undecodable
     * (scanners saw a blurred/corrupt code). Every scanline must be exactly one
     * filter byte plus width * 3 RGB bytes.
     */
    public function test_rendered_png_has_intact_scanlines(): void
    {
        $png = BakongKhqrService::renderQrPng(self::OFFICIAL_PAYLOAD, 420);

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

        $this->assertGreaterThan(0, $width);
        $this->assertGreaterThan(0, $height);

        $raw = gzuncompress($idat);
        $rowBytes = 1 + ($width * 3);

        $this->assertSame($height * $rowBytes, strlen($raw), 'PNG scanline data is the wrong size.');

        for ($row = 0; $row < $height; $row++) {
            $this->assertSame("\x00", $raw[$row * $rowBytes], "Row {$row} has an unexpected filter byte.");
        }
    }

    public function test_it_encodes_and_extracts_tag_99_creation_and_expiration_timestamps(): void
    {
        $created = '1739495778722';
        $expires = '1739496678722';

        $payload = BakongKhqrService::generateKhqr(
            bakongId: 'khqr@aclb',
            merchantName: 'NY NET',
            merchantCity: 'Phnom Penh',
            amount: 115.00,
            currency: 'USD',
            billNumber: 'ORD-2026-1051',
            accountInformation: '0714504547',
            acquiringBank: 'ACLEDA',
            creationTimestamp: $created,
            expirationTimestamp: $expires
        );

        $this->assertStringContainsString("99340013{$created}0113{$expires}", $payload);
        $this->assertSame((int) $expires, BakongKhqrService::extractExpirationTimestamp($payload));
        $this->assertNull(BakongKhqrService::extractExpirationTimestamp(self::OFFICIAL_PAYLOAD));
    }
}
