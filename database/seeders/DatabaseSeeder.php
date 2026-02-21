<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Exam;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // İlk Admin Kullanıcısı
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'phone' => null,
                'is_sms_approved' => false,
                'email_verified_at' => now(),
            ]
        );

        // Test Öğrenci Kullanıcısı (opsiyonel)
        User::firstOrCreate(
            ['email' => 'student@example.com'],
            [
                'name' => 'Test Öğrenci',
                'password' => bcrypt('password'),
                'role' => 'student',
                'phone' => '05551234567',
                'is_sms_approved' => true,
                'email_verified_at' => now(),
            ]
        );

        // Varsayılan Sınav (opsiyonel - multiple sınavlar destekleniyor)
        Exam::firstOrCreate(
            ['title' => 'Genel Deneme Sınavı'],
            [
                'description' => 'Sürücü kursu ehliyet sınavı için hazırlanmış genel deneme sınavı. Trafik kuralları, motor bilgisi, ilk yardım ve güvenli sürüş konularını kapsar.',
                'time_limit' => 30,
                'question_limit' => null, // Tüm sorular
                'passing_score' => 70,
            ]
        );
    }
}
