<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * Canlı ortam için ilk ana admin hesabını oluşturur.
 *
 * Bilgiler .env'deki ADMIN_NAME / ADMIN_EMAIL / ADMIN_PASSWORD değerlerinden
 * okunur; boşsa komut satırında sorulur. Şifre koda yazılmaz.
 * Hesap zaten varsa şifresine dokunulmaz, yalnızca admin rolü garanti edilir.
 *
 *   php artisan db:seed --class=AdminUserSeeder --force
 */
class AdminUserSeeder extends Seeder
{
    private const MIN_PASSWORD_LENGTH = 10;

    public function run(): void
    {
        $email = config('app.initial_admin.email') ?: $this->command?->ask('Admin e-posta adresi');

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Geçerli bir ADMIN_EMAIL gerekli.');
        }

        $existing = User::where('email', $email)->first();

        if ($existing) {
            $existing->update(['role' => User::ROLE_ADMIN, 'school_id' => null]);
            $this->command?->info("{$email} zaten var; admin rolü verildi, şifre değiştirilmedi.");

            return;
        }

        $password = config('app.initial_admin.password') ?: $this->command?->secret('Admin şifresi');

        if (mb_strlen((string) $password) < self::MIN_PASSWORD_LENGTH) {
            throw new RuntimeException('Admin şifresi en az '.self::MIN_PASSWORD_LENGTH.' karakter olmalı.');
        }

        User::create([
            'name' => config('app.initial_admin.name') ?: 'Sistem Yöneticisi',
            'email' => $email,
            'password' => $password,
            'role' => User::ROLE_ADMIN,
            'school_id' => null,
        ]);

        $this->command?->info("Admin hesabı oluşturuldu: {$email}");
    }
}
