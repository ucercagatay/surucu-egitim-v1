<?php

namespace App\Jobs;

use App\Models\SmsCampaign;
use App\Models\SmsLog;
use App\Services\VatanSmsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class RetryFailedSmsJob implements ShouldQueue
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
        Log::info('Retry Failed SMS Job: Başlatılıyor', [
            'campaign_id' => $this->campaign->id,
            'campaign_title' => $this->campaign->title,
        ]);

        try {
            // Hatalı log kayıtlarını çek
            $failedLogs = SmsLog::where('campaign_id', $this->campaign->id)
                ->where('status', 'failed')
                ->get();

            Log::info('Retry Failed SMS Job: Hatalı kayıtlar bulundu', [
                'campaign_id' => $this->campaign->id,
                'failed_count' => $failedLogs->count(),
            ]);

            if ($failedLogs->isEmpty()) {
                Log::warning('Retry Failed SMS Job: Hatalı kayıt bulunamadı', [
                    'campaign_id' => $this->campaign->id,
                ]);
                return;
            }

            $successCount = 0;
            $stillFailedCount = 0;

            // Log kayıtlarını 100'lük paketler halinde işle
            $logChunks = $failedLogs->chunk(100);

            Log::info('Retry Failed SMS Job: Paketlere bölündü', [
                'campaign_id' => $this->campaign->id,
                'chunk_count' => $logChunks->count(),
            ]);

            foreach ($logChunks as $chunkIndex => $logChunk) {
                // Bu paketteki telefon numaralarını çek
                $phones = $logChunk->pluck('phone_number')->toArray();

                Log::info('Retry Failed SMS Job: Paket gönderiliyor', [
                    'campaign_id' => $this->campaign->id,
                    'chunk_index' => $chunkIndex + 1,
                    'chunk_size' => count($phones),
                ]);

                $result = $smsService->send($phones, $this->campaign->message);

                Log::info('Retry Failed SMS Job: Paket sonucu', [
                    'campaign_id' => $this->campaign->id,
                    'chunk_index' => $chunkIndex + 1,
                    'success' => $result['success'],
                    'errors' => $result['errors'] ?? [],
                ]);

                // Her log kaydını güncelle
                foreach ($logChunk as $log) {
                    if ($result['success']) {
                        // Başarılı oldu - log kaydını güncelle
                        $log->update([
                            'status' => 'success',
                            'error_message' => null,
                        ]);

                        // Kampanya istatistiklerini güncelle
                        $this->campaign->refresh();
                        $this->campaign->increment('success_count');
                        $this->campaign->decrement('failed_count');

                        $successCount++;

                        Log::debug('Retry Failed SMS Job: Log kaydı başarılı olarak güncellendi', [
                            'campaign_id' => $this->campaign->id,
                            'log_id' => $log->id,
                            'phone' => $log->phone_number,
                        ]);
                    } else {
                        // Yine hata aldı - error_message'i güncelle (tarihçe ile)
                        $oldError = $log->error_message ?? '';
                        $newError = now()->format('Y-m-d H:i:s') . ': ' . implode(', ', $result['errors']);
                        $updatedError = $oldError ? $oldError . "\n" . $newError : $newError;

                        $log->update([
                            'error_message' => $updatedError,
                        ]);

                        $stillFailedCount++;

                        Log::debug('Retry Failed SMS Job: Log kaydı hata mesajı güncellendi', [
                            'campaign_id' => $this->campaign->id,
                            'log_id' => $log->id,
                            'phone' => $log->phone_number,
                        ]);
                    }
                }
            }

            Log::info('Retry Failed SMS Job: Tamamlandı', [
                'campaign_id' => $this->campaign->id,
                'success_count' => $successCount,
                'still_failed_count' => $stillFailedCount,
            ]);

        } catch (\Exception $e) {
            Log::error('Retry Failed SMS Job Hatası', [
                'campaign_id' => $this->campaign->id,
                'error_message' => $e->getMessage(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw $e;
        }
    }
}
