<?php

namespace App\Services;

use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Encoder\Encoder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BakongKhqrService
{
    /**
     * Generate a genuine NBC KHQR-compliant EMV string.
     *
     * KHQR Tag 29 structure (Individual / Consumer account):
     *   29 LL
     *     00 LL <bakongAccountId>   (e.g. ny_net@aclb)
     *     01 LL <accountInfo>       (optional)
     *     02 LL <acquiringBank>     (optional)
     *
     * The old implementation incorrectly embedded the "A000000727" GUID and
     * wrapped the Bakong account in an extra "01" TLV. That produces a payload
     * that Bakong cannot associate with a real account, so payments never
     * matched the MD5 lookup. This follows the official KHQR/EMV layout instead.
     *
     * @param  string  $bakongId  e.g. "ny_net@aclb" or "012345678@abaa"
     * @param  string  $merchantName  e.g. "NY NET"
     * @param  string  $merchantCity  e.g. "Phnom Penh"
     * @param  float  $amount  e.g. 27.50
     * @param  string  $currency  "USD" or "KHR"
     * @param  string  $billNumber  e.g. "ORD-2026-1050"
     * @param  string|null  $mobileNumber  optional mobile number
     * @param  string|null  $accountInformation  optional KHQR account information (tag 29-01)
     * @param  string|null  $acquiringBank  optional acquiring bank code (tag 29-02)
     * @param  string|null  $creationTimestamp  optional 13-digit creation timestamp (tag 99-00)
     * @param  string|null  $expirationTimestamp  optional 13-digit expiration timestamp (tag 99-01)
     * @return string EMVCo formatted KHQR payload
     */
    public static function generateKhqr(
        string $bakongId,
        string $merchantName = 'NY NET',
        string $merchantCity = 'Phnom Penh',
        float $amount = 0.0,
        string $currency = 'USD',
        string $billNumber = '',
        ?string $mobileNumber = null,
        ?string $accountInformation = null,
        ?string $acquiringBank = null,
        ?string $creationTimestamp = null,
        ?string $expirationTimestamp = null
    ): string {
        $bakongId = trim($bakongId ?: 'ny_net@aclb');

        // Tag 59/60 are UTF-8 and limited, so cut on a safe byte boundary.
        $cleanMerchantName = trim(preg_replace('/\s+/u', ' ', (string) ($merchantName ?: 'NY NET')));
        $cleanMerchantName = mb_strcut($cleanMerchantName, 0, 25, 'UTF-8');
        if ($cleanMerchantName === '') {
            $cleanMerchantName = 'NY NET';
        }

        $cleanCity = trim(preg_replace('/\s+/u', ' ', (string) ($merchantCity ?: 'Phnom Penh')));
        $cleanCity = mb_strcut($cleanCity, 0, 15, 'UTF-8');
        if ($cleanCity === '') {
            $cleanCity = 'Phnom Penh';
        }

        $currencyCode = strtoupper($currency) === 'KHR' ? '116' : '840';

        // ---- Tag 29: Merchant Account Information (individual account) ----
        $tag29Value = self::formatTlv('00', $bakongId);
        if ($accountInformation !== null && trim($accountInformation) !== '') {
            $tag29Value .= self::formatTlv('01', mb_strcut(trim($accountInformation), 0, 25, 'UTF-8'));
        }
        // Only emit the optional acquiring bank when explicitly configured.
        // Individual Bakong QRs are valid (and most compatible) without it.
        if ($acquiringBank !== null && trim($acquiringBank) !== '') {
            $tag29Value .= self::formatTlv('02', mb_strcut(trim($acquiringBank), 0, 25, 'UTF-8'));
        }

        // ---- Tag 62: Additional Data Field Template (optional) ----
        $tag62Value = '';
        if ($billNumber !== '') {
            $tag62Value .= self::formatTlv('01', mb_strcut((string) $billNumber, 0, 25, 'UTF-8')); // Bill Number
        }
        $mobile = preg_replace('/[^0-9+]/', '', (string) ($mobileNumber ?? ''));
        if ($mobile !== '') {
            $tag62Value .= self::formatTlv('02', mb_strcut($mobile, 0, 25, 'UTF-8')); // Mobile Number
        }

        // ---- Build payload ----
        $payload = '';
        $payload .= self::formatTlv('00', '01'); // Payload Format Indicator
        $payload .= self::formatTlv('01', $amount > 0 ? '12' : '11'); // 12 = dynamic, 11 = static
        $payload .= self::formatTlv('29', $tag29Value); // Merchant Account Information
        $payload .= self::formatTlv('52', '5999'); // Merchant Category Code (general)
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

        if ($tag62Value !== '') {
            $payload .= self::formatTlv('62', $tag62Value); // Additional Data
        }

        $tag99Value = '';
        if ($creationTimestamp !== null && preg_match('/^\d{13}$/', (string) $creationTimestamp)) {
            $tag99Value .= self::formatTlv('00', (string) $creationTimestamp);
        }
        if ($expirationTimestamp !== null && preg_match('/^\d{13}$/', (string) $expirationTimestamp)) {
            $tag99Value .= self::formatTlv('01', (string) $expirationTimestamp);
        }
        if ($tag99Value !== '') {
            // Tag 99: timestamp template (00 = creation ms, 01 = expiration ms).
            $payload .= self::formatTlv('99', $tag99Value);
        }

        $payload .= '6304'; // CRC ID + length

        $crc = self::calculateCrc16($payload);

        return $payload.$crc;
    }

    /**
     * Extract the Tag 99-01 expiration timestamp (ms) from a KHQR payload, if present.
     */
    public static function extractExpirationTimestamp(string $payload): ?int
    {
        $pos = 0;
        $len = strlen($payload);

        while ($pos + 4 <= $len) {
            $tag = substr($payload, $pos, 2);
            $valLenStr = substr($payload, $pos + 2, 2);
            if (! ctype_digit($valLenStr)) {
                return null;
            }

            $valLen = (int) $valLenStr;
            $valStart = $pos + 4;
            if ($valStart + $valLen > $len) {
                return null;
            }

            $value = substr($payload, $valStart, $valLen);
            if ($tag === '99') {
                $subPos = 0;
                $subTotal = strlen($value);
                while ($subPos + 4 <= $subTotal) {
                    $subTag = substr($value, $subPos, 2);
                    $subLenStr = substr($value, $subPos + 2, 2);
                    if (! ctype_digit($subLenStr)) {
                        return null;
                    }
                    $subLen = (int) $subLenStr;
                    $subStart = $subPos + 4;
                    if ($subStart + $subLen > $subTotal) {
                        return null;
                    }
                    $subVal = substr($value, $subStart, $subLen);
                    if ($subTag === '01' && preg_match('/^\d{13}$/', $subVal)) {
                        return (int) $subVal;
                    }
                    $subPos = $subStart + $subLen;
                }

                return null;
            }

            $pos = $valStart + $valLen;
        }

        return null;
    }

    /**
     * Extract the acquiring bank code from a Bakong ID (part after @).
     * e.g. "ny_net@aclb" -> "aclb", "012345678@abaa" -> "abaa"
     */
    public static function extractBankCode(string $bakongId): string
    {
        if (preg_match('/@([A-Za-z0-9]+)$/', trim($bakongId), $m)) {
            return strtolower($m[1]);
        }

        return '';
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
     * Compute CRC16-CCITT (0xFFFF initial value, 0x1021 polynomial) - EMVCo standard.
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
     * Render a KHQR payload as a real PNG QR image (server-side, no third-party service).
     *
     * We build the PNG from the QR matrix ourselves instead of relying on the GD
     * extension, so this works on any PHP build (XAMPP, Docker, shared hosting).
     */
    public static function renderQrPng(string $khqrPayload, int $size = 420, int $margin = 4): string
    {
        $size = max(120, min(1024, $size));
        $margin = max(0, min(16, $margin));

        $qr = Encoder::encode(
            $khqrPayload,
            ErrorCorrectionLevel::M(),
            'UTF-8'
        );
        $matrix = $qr->getMatrix();
        $moduleCount = $matrix->getWidth();

        $targetModules = $moduleCount + ($margin * 2);
        $scale = max(1, (int) floor($size / $targetModules));
        $dimension = $targetModules * $scale;

        // Pre-fill every row with white, then paint dark modules.
        // Each scanline is one filter byte (0 = None) followed by RGB triples.
        $whiteRow = "\x00".str_repeat("\xFF\xFF\xFF", $dimension);
        $rows = array_fill(0, $dimension, $whiteRow);

        // Horizontal run of $scale black pixels: 3 bytes per pixel.
        $blackRun = str_repeat("\x00\x00\x00", $scale);

        for ($moduleY = 0; $moduleY < $moduleCount; $moduleY++) {
            for ($moduleX = 0; $moduleX < $moduleCount; $moduleX++) {
                if ($matrix->get($moduleX, $moduleY) !== 1) {
                    continue;
                }

                $pixelX = ($moduleX + $margin) * $scale;
                $pixelY = ($moduleY + $margin) * $scale;

                for ($offset = 0; $offset < $scale; $offset++) {
                    $rowIndex = $pixelY + $offset;
                    $rows[$rowIndex] = substr_replace($rows[$rowIndex], $blackRun, 1 + ($pixelX * 3), $scale * 3);
                }
            }
        }

        $raw = implode('', $rows);

        return self::buildPng($dimension, $dimension, $raw);
    }

    /**
     * Minimal PNG encoder (8-bit truecolour, no interlace) with zlib compression.
     */
    private static function buildPng(int $width, int $height, string $rawPixels): string
    {
        $chunk = static function (string $type, string $data): string {
            return pack('N', strlen($data))
                .$type
                .$data
                .pack('N', crc32($type.$data));
        };

        $ihdr = pack('NNCCCCC', $width, $height, 8, 2, 0, 0, 0);

        return "\x89PNG\r\n\x1a\n"
            .$chunk('IHDR', $ihdr)
            .$chunk('IDAT', gzcompress($rawPixels, 9))
            .$chunk('IEND', '');
    }

    /**
     * Return a self-contained data URI for the QR image.
     * Kept for backwards compatibility; prefer serving the PNG through a route.
     */
    public static function getQrImageUrl(string $khqrPayload, int $size = 320): string
    {
        return 'data:image/png;base64,'.base64_encode(self::renderQrPng($khqrPayload, $size));
    }

    /**
     * Compute the MD5 hash of a KHQR payload for Bakong Open API verification.
     * Bakong expects md5 of the full KHQR string (including CRC).
     */
    public static function generateMd5(string $khqrPayload): string
    {
        return md5($khqrPayload);
    }

    /**
     * Check transaction status with NBC Bakong Open API using KHQR MD5 hash.
     *
     * Endpoint: POST {base_url}/check_transaction_by_md5
     * Header:   Authorization: Bearer {token}
     * Body:     { "md5": "..." }
     *
     * @return array{ok: bool, paid: bool, data: array<string, mixed>|null, message: string}
     */
    public static function checkTransactionByMd5(string $md5, ?string $token = null): array
    {
        $explicit = trim((string) ($token ?? ''));
        $apiToken = $explicit !== '' ? $explicit : trim((string) config('services.bakong.token'));

        if ($apiToken === '') {
            return [
                'ok' => false,
                'paid' => false,
                'data' => null,
                'message' => 'BAKONG_API_TOKEN is not configured. Set it in Admin Settings > Payment Gateways or .env.',
            ];
        }

        $baseUrl = rtrim((string) config('services.bakong.base_url', 'https://api-bakong.nbc.gov.kh/v1'), '/');

        try {
            $response = Http::withToken($apiToken)
                ->acceptJson()
                ->timeout(15)
                ->post($baseUrl.'/check_transaction_by_md5', [
                    'md5' => $md5,
                ]);

            $json = $response->json();
            if (! is_array($json)) {
                Log::warning('Bakong API returned non-JSON', ['status' => $response->status(), 'body' => $response->body()]);

                return [
                    'ok' => false,
                    'paid' => false,
                    'data' => null,
                    'message' => 'Invalid response from Bakong API (HTTP '.$response->status().').',
                ];
            }

            $responseCode = $json['responseCode'] ?? null;
            $code = is_numeric($responseCode) ? (int) $responseCode : -1;
            $errorCode = is_numeric($json['errorCode'] ?? null) ? (int) $json['errorCode'] : null;
            $txData = is_array($json['data'] ?? null) ? $json['data'] : null;
            $responseMessage = (string) ($json['responseMessage'] ?? '');

            // Bakong returns responseCode 0 on success and 1 on failure.
            // A granular errorCode explains failures:
            //   1 = transaction not found yet, 2 = static QR not supported,
            //   3 = transaction failed, 6/10 = credential problems.
            if ($response->successful() && $code === 0 && ! empty($txData)) {
                return [
                    'ok' => true,
                    'paid' => true,
                    'code' => 0,
                    'error_code' => null,
                    'data' => $txData,
                    'message' => $responseMessage !== '' ? $responseMessage : 'Transaction confirmed.',
                ];
            }

            $defaultMessages = [
                1 => 'Transaction not found yet. Please complete the KHQR payment first.',
                2 => 'This is a static KHQR. Bakong can only verify dynamic amount-specific QRs.',
                3 => 'Bakong reports this transaction as failed.',
                6 => 'Bakong rejected the API token. Please renew it in Admin Settings > Payment Gateways.',
                10 => 'Bakong API credentials are invalid or expired.',
                17 => 'Bakong API daily request limit (100/day) exceeded. Please try again tomorrow or renew your token.',
            ];

            return [
                'ok' => $response->successful() && $code === 1 && ($errorCode === null || $errorCode === 1),
                'paid' => false,
                'code' => $errorCode ?? $code,
                'error_code' => $errorCode,
                'data' => null,
                'message' => $responseMessage !== ''
                    ? $responseMessage
                    : ($defaultMessages[$errorCode ?? $code] ?? 'Transaction could not be verified.'),
            ];
        } catch (\Throwable $e) {
            Log::error('Bakong API request failed', ['error' => $e->getMessage()]);

            return [
                'ok' => false,
                'paid' => false,
                'data' => null,
                'message' => 'Bakong API error: '.$e->getMessage(),
            ];
        }
    }

    /**
     * Validate that a Bakong API token works by calling a lightweight endpoint.
     * Returns a human-readable status for the admin settings page.
     */
    public static function verifyToken(?string $token = null): array
    {
        $explicit = trim((string) ($token ?? ''));
        $apiToken = $explicit !== '' ? $explicit : trim((string) config('services.bakong.token'));

        if ($apiToken === '') {
            return ['valid' => false, 'message' => 'No token configured.'];
        }

        $baseUrl = rtrim((string) config('services.bakong.base_url', 'https://api-bakong.nbc.gov.kh/v1'), '/');

        try {
            $response = Http::withToken($apiToken)
                ->acceptJson()
                ->timeout(15)
                ->post($baseUrl.'/check_transaction_by_md5', [
                    'md5' => str_repeat('0', 32),
                ]);

            $json = $response->json();
            if (! is_array($json)) {
                return ['valid' => false, 'message' => 'Invalid API response (HTTP '.$response->status().').'];
            }

            // A valid token yields a structured JSON response with responseCode,
            // even if the dummy md5 isn't found (code 1 = not found).
            if (array_key_exists('responseCode', $json)) {
                if ($response->status() === 401) {
                    return ['valid' => false, 'message' => 'Token rejected (401 Unauthorized). Please check the JWT token.'];
                }

                return ['valid' => true, 'message' => 'Token is valid and connected to Bakong API.'];
            }

            return ['valid' => false, 'message' => 'Unexpected API response (HTTP '.$response->status().'): '.substr($response->body(), 0, 120)];
        } catch (\Throwable $e) {
            return ['valid' => false, 'message' => 'Connection error: '.$e->getMessage()];
        }
    }
}
