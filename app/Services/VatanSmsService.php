<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class VatanSmsService
{
    protected string $apiId;
    protected string $apiKey;
    protected string $sender;

    public function __construct()
    {
        $this->apiId = config('services.vatansms.api_id', env('VATANSMS_API_ID'));
        $this->apiKey = config('services.vatansms.api_key', env('VATANSMS_API_KEY'));
        $this->sender = config('services.vatansms.sender', env('VATANSMS_SENDER', 'VATANSMS'));
    }

    /**
     * Toplu SMS gönderimi (1-to-N)
     *
     * @param array $phones Telefon numaraları array (örn: ['05551234567', '05559876543'])
     * @param string $message Gönderilecek mesaj
     * @return array ['success' => bool, 'data' => array, 'errors' => array]
     */
    public function send(array $phones, string $message): array
    {
        try {
            Log::info('VatanSMS: Gönderim başlatılıyor', [
                'phone_count' => count($phones),
                'message_length' => strlen($message),
                'sender' => $this->sender, // Gönderici adı eklendi
                'api_id' => substr($this->apiId, 0, 10) . '...', // Güvenlik için kısaltılmış
            ]);

            // VatanSMS API endpoint (1-to-N toplu gönderim)
            $url = 'https://api.vatansms.net/api/v1/1toN';

            // Telefon numaralarını temizle ve formatla
            $formattedPhones = array_map(function ($phone) {
                // Başındaki + ve boşlukları temizle
                $phone = preg_replace('/[^0-9]/', '', $phone);
                // 0 ile başlamıyorsa 0 ekle
                if (!str_starts_with($phone, '0')) {
                    $phone = '0' . $phone;
                }
                return $phone;
            }, $phones);

            // Phone numbers are personal data; log only masked values.
            Log::debug('VatanSMS: Formatlanmış telefon numaraları', [
                'formatted_phones' => array_map(
                    fn (string $phone): string => substr($phone, 0, 4) . '***' . substr($phone, -2),
                    $formattedPhones,
                ),
                'count' => count($formattedPhones),
            ]);

            $requestData = [
                'api_id' => $this->apiId,
                'api_key' => $this->apiKey,
                'sender' => $this->sender,
                'message' => $message,
                'message_type' => 'normal',
                'phones' => $formattedPhones, // Dizi olarak gönder (API dizi bekliyor)
            ];
            Log::debug('VatanSMS: API isteği gönderiliyor', [
                'url' => $url,
                'sender' => $this->sender, // Gönderici adı eklendi
                'request_data' => array_merge($requestData, [
                    'api_id' => substr($this->apiId, 0, 4) . '...',
                    'api_key' => '***',
                    'sender' => $this->sender, // Gönderici adı açıkça gösteriliyor
                    'phones' => count($formattedPhones) . ' numara',
                ]),
            ]);

            $response = Http::timeout(30)->post($url, $requestData);

            Log::info('VatanSMS: API yanıtı alındı', [
                'status_code' => $response->status(),
                'successful' => $response->successful(),
            ]);

            // Response body'yi hem JSON hem de raw olarak al
            $responseBody = $response->body();
            $responseData = $response->json();
            print_r($responseData);
            print_r($responseBody);
            Log::debug('VatanSMS: API yanıt verisi (JSON)', [
                'response_json' => $responseData,
            ]);

            Log::debug('VatanSMS: API yanıt verisi (RAW)', [
                'response_raw' => $responseBody,
            ]);

            // Başarı kontrolü
            if ($response->successful()) {
                // API başarılı yanıt verdi, içeriğini kontrol et
                if (isset($responseData['status']) && $responseData['status'] === 'success') {
                    Log::info('VatanSMS: Gönderim başarılı', [
                        'phone_count' => count($formattedPhones),
                        'response' => $responseData,
                    ]);

                    return [
                        'success' => true,
                        'data' => $responseData,
                        'errors' => [],
                    ];
                } else {
                    // API başarılı yanıt verdi ama status success değil
                    $errorMessage = $responseData['message'] ?? $responseData['description'] ?? $responseData['error'] ?? $responseData['msg'] ?? 'API başarılı yanıt verdi ancak status success değil';

                    Log::error('VatanSMS API: Status başarısız', [
                        'status_code' => $response->status(),
                        'response_data' => $responseData,
                        'response_raw' => $responseBody,
                        'phones_count' => count($formattedPhones),
                        'phones' => $formattedPhones,
                        'sender' => $this->sender, // Gönderici adı eklendi
                        'error_message' => $errorMessage,
                        'error_code' => $responseData['code'] ?? null,
                        'error_description' => $responseData['description'] ?? null,
                    ]);

                    return [
                        'success' => false,
                        'data' => $responseData ?? [],
                        'errors' => [$errorMessage],
                        'raw_response' => $responseBody,
                    ];
                }
            }

            // HTTP hatası (4xx, 5xx)
            $errorMessage = 'HTTP Hatası: ' . $response->status();

            // Response'dan hata mesajını çıkarmaya çalış
            if ($responseData) {
                $apiError = $responseData['message'] ?? $responseData['error'] ?? $responseData['msg'] ?? $responseData['description'] ?? null;
                if ($apiError) {
                    $errorMessage = $apiError;
                }
            } else {
                // JSON parse edilemediyse raw body'yi göster
                $errorMessage = 'HTTP ' . $response->status() . ' - ' . substr($responseBody, 0, 200);
            }

            Log::error('VatanSMS API HTTP Hatası', [
                'status_code' => $response->status(),
                'response_data' => $responseData,
                'response_raw' => $responseBody,
                'phones_count' => count($formattedPhones),
                'phones' => $formattedPhones,
                'sender' => $this->sender, // Gönderici adı eklendi
                'error_message' => $errorMessage,
                'error_code' => $responseData['code'] ?? null,
                'error_description' => $responseData['description'] ?? null,
                'request_url' => $url,
                'request_data_keys' => array_keys($requestData),
            ]);

            return [
                'success' => false,
                'data' => $responseData ?? [],
                'errors' => [$errorMessage],
                'raw_response' => $responseBody,
                'status_code' => $response->status(),
            ];

        } catch (\Exception $e) {
            print_r('catch');
            Log::error('VatanSMS Service Exception', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'sender' => $this->sender, // Gönderici adı eklendi
                'trace' => $e->getTraceAsString(),
            ]);

            return [
                'success' => false,
                'data' => [],
                'errors' => [$e->getMessage()],
            ];
        }
    }
}
