<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        // Mock data - later will be replaced with database queries
        $categories = [
            [
                'id' => 'trafik-kurallari',
                'name' => 'Trafik Kuralları',
                'description' => 'Temel trafik kuralları ve işaretler',
                'totalVideos' => 8,
                'completedVideos' => 0,
                'icon' => '🚦',
            ],
            [
                'id' => 'arac-bilgisi',
                'name' => 'Araç Bilgisi',
                'description' => 'Araç mekanizması ve bakım bilgileri',
                'totalVideos' => 6,
                'completedVideos' => 0,
                'icon' => '🚗',
            ],
            [
                'id' => 'ilk-yardim',
                'name' => 'İlk Yardım',
                'description' => 'Acil durumlarda ilk yardım teknikleri',
                'totalVideos' => 5,
                'completedVideos' => 0,
                'icon' => '🏥',
            ],
            [
                'id' => 'motor-ve-trafik',
                'name' => 'Motor ve Trafik',
                'description' => 'Motor tekniği ve trafik güvenliği',
                'totalVideos' => 7,
                'completedVideos' => 0,
                'icon' => '⚙️',
            ],
            [
                'id' => 'ceza-ve-para',
                'name' => 'Ceza ve Para Cezaları',
                'description' => 'Trafik cezaları ve para cezaları',
                'totalVideos' => 4,
                'completedVideos' => 0,
                'icon' => '⚖️',
            ],
            [
                'id' => 'guvenli-surus',
                'name' => 'Güvenli Sürüş',
                'description' => 'Savunma sürüşü ve güvenlik',
                'totalVideos' => 6,
                'completedVideos' => 0,
                'icon' => '🛡️',
            ],
        ];

        $stats = [
            'totalVideos' => array_sum(array_column($categories, 'totalVideos')),
            'completedVideos' => array_sum(array_column($categories, 'completedVideos')),
        ];

        return Inertia::render('Dashboard', [
            'categories' => $categories,
            'stats' => $stats,
        ]);
    }
}
