<?php

namespace App\Services;

class BakongKhqrService
{
    /**
     * Generate an NBC KHQR compliant EMV string.
     *
     * @param string $bakongId   e.g. "dara_market@abaa" or "012345678@abaa"
     * @param string $merchantName e.g. "DARA MARKET"
     * @param string $merchantCity e.g. "Phnom Penh"
     * @param float  $amount       e.g. 28.00
     * @param string $currency     "USD" or "KHR"
     * @param string $billNumber   e.g. "ORD-2026-1050"
     * @param string|null $mobileNumber optional mobile number
     * @return string EMVCo formatted KHQR payload
     */
    public static function generateKhqr(
        string $bakongId,
        string $merchantName = 'DARA MARKET',
        string $merchantCity = 'Phnom Penh',
        float $amount = 0.0,
        string $currency = 'USD',
        string $billNumber = '',
        ?string $mobileNumber = null
    ): string {
        $cleanBakongId = trim($bakongId ?: 'dara_market@abaa');
        $cleanMerchantName = strtoupper(substr(preg_replace('/[^A-Za-z0-9 ]/', '', $merchantName ?: 'DARA MARKET'), 0, 25));
        $cleanMerchantName = trim($cleanMerchantName) !== '' ? trim($cleanMerchantName) : 'DARA MARKET';
        $cleanCity = substr(preg_replace('/[^A-Za-z0-9 ]/', '', $merchantCity ?: 'Phnom Penh'), 0, 15);
        $cleanCity = trim($cleanCity) !== '' ? trim($cleanCity) : 'Phnom Penh';
        $currencyCode = strtoupper($currency) === 'KHR' ? '116' : '840';

        // KHQR / Bakong Individual Merchant Account Information (Tag 29)
        // 00: Globally Unique Identifier (Bakong) = A000000727
        // 01: Bakong Account ID (e.g. name@bank or phone@bank)
        $tag29Value = self::formatTlv('00', 'A000000727');
        $tag29Value .= self::formatTlv('01', substr($cleanBakongId, 0, 32));

        // Additional Data Field (Tag 62)
        $tag62Value = '';
        if (!empty($billNumber)) {
            $tag62Value .= self::formatTlv('01', substr((string) $billNumber, 0, 25)); // Bill Number
        }
        $mobile = preg_replace('/[^0-9+]/', '', (string) ($mobileNumber ?? ''));
        if (!empty($mobile)) {
            $tag62Value .= self::formatTlv('02', substr($mobile, 0, 25)); // Mobile Number
        }
        $tag62Value .= self::formatTlv('07', 'DARAORDER');
        $tag62Value .= self::formatTlv('08', 'CollectionTrend');

        // Build Payload without CRC
        $payload = '';
        $payload .= self::formatTlv('00', '01'); // Payload Format Indicator
        $payload .= self::formatTlv('01', $amount > 0 ? '12' : '11'); // 12 = dynamic, 11 = static
        $payload .= self::formatTlv('29', $tag29Value); // Merchant Account Information (Individual)
        $payload .= self::formatTlv('52', '5999'); // Merchant Category Code
        $payload .= self::formatTlv('53', $currencyCode); // Transaction Currency

        if ($amount > 0) {
            $formattedAmount = strtoupper($currency) === 'KHR'
                ? (string) max(0, (int) round($amount))
                : number_format($amount, 2, '.', '');
            $payload .= self::formatTlv('54', $formattedAmount); // Transaction Amount
        }

        $payload .= self::formatTlv('58', 'KH'); // Country Code
        $payload .= self::formatTlv('59', $cleanMerchantName); // Merchant Name
        $payload .= self::formatTlv('60', $cleanCity); // Merchant City
        $payload .= self::formatTlv('62', $tag62Value); // Additional Data Field

        // CRC (Tag 63)
        $payloadForCrc = $payload . '6304';
        $crc = self::calculateCrc16($payloadForCrc);

        return $payloadForCrc . $crc;
    }

    /**
     * Format a Tag-Length-Value (TLV) segment.
     */
    private static function formatTlv(string $tag, string $value): string
    {
        $len = strlen($value);
        return sprintf('%02d%02d%s', (int) $tag, $len, $value);
    }

    /**
     * Compute CRC16-CCITT (0xFFFF initial value, 0x1021 polynomial).
     */
    private static function calculateCrc16(string $data): string
    {
        $crc = 0xFFFF;
        $len = strlen($data);

        for ($i = 0; $i < $len; $i++) {
            $crc ^= (ord($data[$i]) << 8);
            for ($j = 0; $j < 8; $j++) {
                if ($crc & 0x8000) {
                    $crc = (($crc << 1) ^ 0x1021) & 0xFFFF;
                } else {
                    $crc = ($crc << 1) & 0xFFFF;
                }
            }
        }

        return strtoupper(sprintf('%04X', $crc));
    }

    /**
     * Return QR code image URL for displaying the KHQR code
     */
    public static function getQrImageUrl(string $khqrPayload, int $size = 320): string
    {
        return 'https://api.qrserver.com/v1/create-qr-code/?size=' . $size . 'x' . $size . '&margin=8&data=' . urlencode($khqrPayload);
    }

    /**
     * Compute the MD5 hash of a KHQR payload for Bakong Open API verification.
     */
    public static function generateMd5(string $khqrPayload): string
    {
        return md5($khqrPayload);
    }

    /**
     * Check transaction status with NBC Bakong Open API using KHQR MD5 hash.
     *
     * @return array{ok: bool, paid: bool, data: array<string, mixed>|null, message: string}
     */
    public static function checkTransactionByMd5(string $md5, ?string $token = null): array
    {
        // Priority: explicit token param > settings-stored token > .env config
        $explicit = trim((string) ($token ?? ''));
        $apiToken = $explicit !== '' ? $explicit : trim((string) config('services.bakong.token'));
        if ($apiToken === '') {
            return [
                'ok' => false,
                'paid' => false,
                'data' => null,
                'message' => 'BAKONG_API_TOKEN is not configured. Please set it in .env or Admin Settings > Payment Gateways.',
            ];
        }

        $baseUrl = rtrim((string) config('services.bakong.base_url', 'https://api-bakong.nbc.gov.kh/v1'), '/');

        try {
            $response = \Illuminate\Support\Facades\Http::withToken($apiToken)
                ->acceptJson()
                ->timeout(10)
                ->post($baseUrl . '/check_transaction_by_md5', [
                    'md5' => $md5,
                ]);

            $json = $response->json();
            if (!is_array($json)) {
                return [
                    'ok' => false,
                    'paid' => false,
                    'data' => null,
                    'message' => 'Invalid response from Bakong API.',
                ];
            }

            $responseCode = $json['responseCode'] ?? null;
            $txData = is_array($json['data'] ?? null) ? $json['data'] : null;

            if ($response->successful() && (int) $responseCode === 0 && !empty($txData)) {
                return [
                    'ok' => true,
                    'paid' => true,
                    'data' => $txData,
                    'message' => (string) ($json['responseMessage'] ?? 'Transaction confirmed.'),
                ];
            }

            return [
                'ok' => $response->successful(),
                'paid' => false,
                'data' => null,
                'message' => (string) ($json['responseMessage'] ?? 'Transaction not found yet.'),
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'paid' => false,
                'data' => null,
                'message' => $e->getMessage(),
            ];
        }
    }
}
