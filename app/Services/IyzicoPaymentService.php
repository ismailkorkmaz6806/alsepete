<?php

namespace App\Services;

use Illuminate\Support\Str;

class IyzicoPaymentService
{
    /**
     * Standart İyzico Sandbox Test Kartları ve Durumları
     */
    public const TEST_CARD_SUCCESS = '5890040000000001';

    public const TEST_CARD_FAIL_LIMIT = '5890040000000002';

    public const TEST_CARD_3D_SECURE = '5890040000000003';

    /**
     * İyzico Sandbox / Simülasyon Ödeme İşlemi
     *
     * @param array{
     *   card_holder_name: string,
     *   card_number: string,
     *   expire_month: string,
     *   expire_year: string,
     *   cvv: string,
     *   installment?: int
     * } $cardData
     * @return array{
     *   success: bool,
     *   transaction_id: ?string,
     *   message: string,
     *   status: string,
     *   requires_3d: bool,
     *   raw_response: array
     * }
     */
    public function processPayment(array $cardData, float $amount, array $basketDetails = []): array
    {
        $cleanCardNumber = preg_replace('/\D/', '', $cardData['card_number'] ?? '');
        $expireMonth = (int) ($cardData['expire_month'] ?? 0);
        $expireYear = (int) ($cardData['expire_year'] ?? 0);
        $currentYear = (int) date('y');
        $currentMonth = (int) date('n');

        // Kart tarih kontrolü
        if ($expireYear < $currentYear || ($expireYear === $currentYear && $expireMonth < $currentMonth)) {
            return [
                'success' => false,
                'transaction_id' => null,
                'message' => __('Kredi kartınızın son kullanma tarihi geçmiş.'),
                'status' => 'basarisiz',
                'requires_3d' => false,
                'raw_response' => [
                    'status' => 'failure',
                    'errorCode' => 'CARD_EXPIRED',
                    'errorMessage' => 'Kartın son kullanma tarihi geçmiş.',
                ],
            ];
        }

        // Bakiye yetersiz test kartı
        if ($cleanCardNumber === self::TEST_CARD_FAIL_LIMIT || Str::endsWith($cleanCardNumber, '0002')) {
            return [
                'success' => false,
                'transaction_id' => null,
                'message' => __('Kart bakiyesi yetersiz veya işlem bankanız tarafından onaylanmadı (Hata Kodu: 51 - Yetersiz Bakiye).'),
                'status' => 'basarisiz',
                'requires_3d' => false,
                'raw_response' => [
                    'status' => 'failure',
                    'errorCode' => 'INSUFFICIENT_FUNDS',
                    'errorMessage' => 'Limit yetersiz.',
                ],
            ];
        }

        // Geçersiz kart test senaryosu
        if (strlen($cleanCardNumber) < 15 || Str::endsWith($cleanCardNumber, '0000')) {
            return [
                'success' => false,
                'transaction_id' => null,
                'message' => __('Geçersiz kart numarası. Lütfen kart bilgilerinizi kontrol ediniz.'),
                'status' => 'basarisiz',
                'requires_3d' => false,
                'raw_response' => [
                    'status' => 'failure',
                    'errorCode' => 'INVALID_CARD_NUMBER',
                    'errorMessage' => 'Geçersiz kart numarası.',
                ],
            ];
        }

        // 3D Secure gerektiren test kartı
        if ($cleanCardNumber === self::TEST_CARD_3D_SECURE || Str::endsWith($cleanCardNumber, '0003')) {
            $conversationId = 'IYZI-3D-'.strtoupper(Str::random(12));

            return [
                'success' => false,
                'transaction_id' => $conversationId,
                'message' => __('3D Secure doğrulaması gerekiyor.'),
                'status' => '3d_secure_required',
                'requires_3d' => true,
                'raw_response' => [
                    'status' => '3d_required',
                    'conversationId' => $conversationId,
                    'htmlContent' => 'Simulated 3D Secure Form',
                ],
            ];
        }

        // Başarılı ödeme
        $transactionId = 'IYZI-TX-'.strtoupper(Str::random(16));

        return [
            'success' => true,
            'transaction_id' => $transactionId,
            'message' => __('Ödeme başarıyla tamamlandı.'),
            'status' => 'odendi',
            'requires_3d' => false,
            'raw_response' => [
                'status' => 'success',
                'paymentId' => $transactionId,
                'price' => $amount,
                'paidPrice' => $amount,
                'currency' => 'TRY',
                'installment' => $cardData['installment'] ?? 1,
                'basketId' => $basketDetails['basket_id'] ?? null,
            ],
        ];
    }

    /**
     * 3D Secure SMS Kodunu Doğrular
     */
    public function verify3DSecure(string $otpCode, float $amount): array
    {
        if ($otpCode === '123456' || $otpCode === '1234') {
            $transactionId = 'IYZI-3D-TX-'.strtoupper(Str::random(16));

            return [
                'success' => true,
                'transaction_id' => $transactionId,
                'message' => __('3D Secure doğrulaması başarılı.'),
                'status' => 'odendi',
                'raw_response' => [
                    'status' => 'success',
                    'paymentId' => $transactionId,
                    'authCode' => '3D_AUTH_OK',
                ],
            ];
        }

        return [
            'success' => false,
            'transaction_id' => null,
            'message' => __('Hatalı veya süresi dolmuş 3D Secure doğrulama kodu.'),
            'status' => 'basarisiz',
            'raw_response' => [
                'status' => 'failure',
                'errorCode' => 'INVALID_3D_CODE',
            ],
        ];
    }
}
