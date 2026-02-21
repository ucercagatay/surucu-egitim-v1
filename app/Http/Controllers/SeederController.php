<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

class SeederController extends Controller
{
    /**
     * Frontend datalarını seed et
     */
    public function seedFrontendData(Request $request)
    {
        try {
            Artisan::call('db:seed', [
                '--class' => 'FrontendDataSeeder',
                '--force' => true,
            ]);

            $output = Artisan::output();

            Log::info('Frontend data seeder çalıştırıldı', [
                'output' => $output,
                'user_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Frontend dataları başarıyla yüklendi!',
                'output' => $output,
            ]);
        } catch (\Exception $e) {
            Log::error('Frontend data seeder hatası', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Seeder çalıştırılırken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }
}
