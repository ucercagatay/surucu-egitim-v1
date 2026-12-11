<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Canlıda demo kurs/öğrenci hesapları (bilinen şifrelerle) asla oluşturulmaz.
        if (app()->isProduction()) {
            $this->call(AdminUserSeeder::class);

            return;
        }

        $this->call([
            FrontendDataSeeder::class,
        ]);
    }
}
