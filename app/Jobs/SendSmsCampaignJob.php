<?php

namespace App\Jobs;

use App\Models\SmsCampaign;
use App\Models\SmsLog;
use App\Models\User;
use App\Services\VatanSmsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SendSmsCampaignJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public SmsCampaign $campaign
    ) {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(VatanSmsService $smsService): void
    {
        Log::info('SMS Campaign Job: Başlatılıyor', [
            'campaign_id' => $this->campaign->id,
            'campaign_title' => $this->campaign->title,
            'target_audience' => $this->campaign->target_audience,
            'sms_group_id' => $this->campaign->sms_group_id,
        ]);

        // Kampanya durumunu processing olarak güncelle
        $this->campaign->update([
            'status' => 'processing',
        ]);

        try {
            // Hedef kitleye göre telefon numaralarını çek
            Log::info('SMS Campaign Job: Telefon numaraları çekiliyor', [
                'campaign_id' => $this->campaign->id,
            ]);

            $phones = $this->getTargetPhones();

            Log::info('SMS Campaign Job: Telefon numaraları çekildi', [
                'campaign_id' => $this->campaign->id,
                'phone_count' => count($phones),
            ]);

            if (empty($phones)) {
                Log::warning('SMS Campaign Job: Telefon numarası bulunamadı', [
                    'campaign_id' => $this->campaign->id,
                    'target_audience' => $this->campaign->target_audience,
                ]);

                $this->campaign->update([
                    'status' => 'failed',
                ]);
                return;
            }

            $totalCount = count($phones);
            $this->campaign->update(['total_count' => $totalCount]);

            Log::info('SMS Campaign Job: Toplam telefon sayısı güncellendi', [
                'campaign_id' => $this->campaign->id,
                'total_count' => $totalCount,
            ]);

            // Telefonları 100'lük paketler halinde gönder
            $chunks = array_chunk($phones, 100);
            $successCount = 0;
            $failedCount = 0;

            Log::info('SMS Campaign Job: Paketlere bölündü', [
                'campaign_id' => $this->campaign->id,
                'chunk_count' => count($chunks),
                'chunk_size' => 100,
            ]);

            foreach ($chunks as $chunkIndex => $chunk) {
                Log::info('SMS Campaign Job: Paket gönderiliyor', [
                    'campaign_id' => $this->campaign->id,
                    'chunk_index' => $chunkIndex + 1,
                    'chunk_size' => count($chunk),
                ]);

                $result = $smsService->send(
                    array_column($chunk, 'phone'),
                    $this->campaign->message
                );

                Log::info('SMS Campaign Job: Paket sonucu', [
                    'campaign_id' => $this->campaign->id,
                    'chunk_index' => $chunkIndex + 1,
                    'success' => $result['success'],
                    'errors' => $result['errors'] ?? [],
                ]);

                // Her telefon için log kaydı oluştur
                foreach ($chunk as $phoneData) {
                    if ($result['success']) {
                        SmsLog::create([
                            'campaign_id' => $this->campaign->id,
                            'user_id' => $phoneData['user_id'] ?? null,
                            'phone_number' => $phoneData['phone'],
                            'status' => 'success',
                            'error_message' => null,
                        ]);
                        $successCount++;
                    } else {
                        // Detaylı hata mesajı oluştur
                        $errorDetails = [];
                        $errorDetails[] = implode(', ', $result['errors'] ?? []);
                        
                        if (isset($result['status_code'])) {
                            $errorDetails[] = 'HTTP Status: ' . $result['status_code'];
                        }
                        
                        if (isset($result['raw_response'])) {
                            $rawResponse = substr($result['raw_response'], 0, 500);
                            $errorDetails[] = 'Raw Response: ' . $rawResponse;
                        }
                        
                        $errorMessage = implode(' | ', array_filter($errorDetails));

                        SmsLog::create([
                            'campaign_id' => $this->campaign->id,
                            'user_id' => $phoneData['user_id'] ?? null,
                            'phone_number' => $phoneData['phone'],
                            'status' => 'failed',
                            'error_message' => $errorMessage,
                        ]);
                        $failedCount++;
                    }
                }

                Log::debug('SMS Campaign Job: Paket log kayıtları oluşturuldu', [
                    'campaign_id' => $this->campaign->id,
                    'chunk_index' => $chunkIndex + 1,
                    'success_count' => $result['success'] ? count($chunk) : 0,
                    'failed_count' => $result['success'] ? 0 : count($chunk),
                ]);
            }

            // Kampanya sayaçlarını güncelle
            $this->campaign->refresh();
            $this->campaign->update([
                'success_count' => $successCount,
                'failed_count' => $failedCount,
            ]);

            Log::info('SMS Campaign Job: Sayaçlar güncellendi', [
                'campaign_id' => $this->campaign->id,
                'success_count' => $successCount,
                'failed_count' => $failedCount,
                'total_count' => $totalCount,
            ]);

            // Kampanya durumunu tamamlandı olarak işaretle
            $this->campaign->update([
                'status' => 'completed',
                'sent_at' => now(),
            ]);

            Log::info('SMS Campaign Job: Tamamlandı', [
                'campaign_id' => $this->campaign->id,
                'success_count' => $successCount,
                'failed_count' => $failedCount,
            ]);

        } catch (\Exception $e) {
            Log::error('SMS Campaign Job Hatası', [
                'campaign_id' => $this->campaign->id,
                'error_message' => $e->getMessage(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            $this->campaign->update([
                'status' => 'failed',
            ]);
        }
    }

    /**
     * Hedef kitleye göre telefon numaralarını çek
     */
    private function getTargetPhones(): array
    {
        Log::debug('SMS Campaign Job: getTargetPhones çağrıldı', [
            'campaign_id' => $this->campaign->id,
            'target_audience' => $this->campaign->target_audience,
            'sms_group_id' => $this->campaign->sms_group_id,
        ]);

        switch ($this->campaign->target_audience) {
            case 'all_students':
                Log::debug('SMS Campaign Job: Tüm öğrenciler çekiliyor');
                $users = User::whereNotNull('phone')
                    ->where('is_sms_approved', true)
                    ->where('role', 'student')
                    ->when($this->campaign->school_id, fn ($query, $schoolId) => $query->where('school_id', $schoolId))
                    ->get();
                
                Log::debug('SMS Campaign Job: Öğrenci sayısı', [
                    'count' => $users->count(),
                ]);
                
                return $users->map(function ($user) {
                    return [
                        'user_id' => $user->id,
                        'phone' => $user->phone,
                    ];
                })->toArray();
                
            case 'active_students':
                Log::debug('SMS Campaign Job: Güncel öğrenciler (aktif üyelik) çekiliyor');
                $users = User::whereNotNull('phone')
                    ->where('is_sms_approved', true)
                    ->where('role', 'student')
                    ->when($this->campaign->school_id, fn ($query, $schoolId) => $query->where('school_id', $schoolId))
                    ->where(function ($query) {
                        $query->whereNull('membership_expires_at')
                            ->orWhere('membership_expires_at', '>=', now());
                    })
                    ->get();
                
                Log::debug('SMS Campaign Job: Güncel öğrenci sayısı', [
                    'count' => $users->count(),
                ]);
                
                return $users->map(function ($user) {
                    return [
                        'user_id' => $user->id,
                        'phone' => $user->phone,
                    ];
                })->toArray();
                
            case 'expired_students':
                Log::debug('SMS Campaign Job: Eski öğrenciler (süresi dolmuş) çekiliyor');
                $users = User::whereNotNull('phone')
                    ->where('is_sms_approved', true)
                    ->where('role', 'student')
                    ->when($this->campaign->school_id, fn ($query, $schoolId) => $query->where('school_id', $schoolId))
                    ->whereNotNull('membership_expires_at')
                    ->where('membership_expires_at', '<', now())
                    ->get();
                
                Log::debug('SMS Campaign Job: Eski öğrenci sayısı', [
                    'count' => $users->count(),
                ]);
                
                return $users->map(function ($user) {
                    return [
                        'user_id' => $user->id,
                        'phone' => $user->phone,
                    ];
                })->toArray();
                
            case 'all_admins':
                Log::debug('SMS Campaign Job: Tüm adminler çekiliyor');
                $users = User::whereNotNull('phone')
                    ->where('is_sms_approved', true)
                    ->where('role', 'admin')
                    ->get();
                
                Log::debug('SMS Campaign Job: Admin sayısı', [
                    'count' => $users->count(),
                ]);
                
                return $users->map(function ($user) {
                    return [
                        'user_id' => $user->id,
                        'phone' => $user->phone,
                    ];
                })->toArray();
                
            case 'custom_group':
                Log::debug('SMS Campaign Job: Özel rehber grubu çekiliyor', [
                    'sms_group_id' => $this->campaign->sms_group_id,
                ]);

                // Özel rehber grubundan telefon numaralarını çek
                if (!$this->campaign->sms_group_id) {
                    Log::warning('SMS Campaign Job: sms_group_id boş', [
                        'campaign_id' => $this->campaign->id,
                    ]);
                    return [];
                }
                
                $members = \App\Models\SmsGroupMember::where('sms_group_id', $this->campaign->sms_group_id)
                    ->get();
                
                Log::debug('SMS Campaign Job: Rehber grubu üye sayısı', [
                    'count' => $members->count(),
                ]);
                
                return $members->map(function ($member) {
                    return [
                        'user_id' => null, // Rehber grubundaki kişiler sistem kullanıcısı olmayabilir
                        'phone' => $member->phone,
                    ];
                })->toArray();
                
            case 'custom_list':
                Log::debug('SMS Campaign Job: Custom list seçildi (henüz desteklenmiyor)');
                // Custom list için şimdilik boş (ileride genişletilebilir)
                return [];
                
            default:
                Log::warning('SMS Campaign Job: Bilinmeyen target_audience', [
                    'target_audience' => $this->campaign->target_audience,
                ]);
                return [];
        }
    }
}
