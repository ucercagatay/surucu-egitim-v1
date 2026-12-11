<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class AdminUserSeederTest extends TestCase
{
    use RefreshDatabase;

    private function configureAdmin(?string $email, ?string $password): void
    {
        config([
            'app.initial_admin.name' => 'Ana Yönetici',
            'app.initial_admin.email' => $email,
            'app.initial_admin.password' => $password,
        ]);
    }

    public function test_creates_admin_from_config(): void
    {
        $this->configureAdmin('yonetim@example.com', 'cok-gizli-sifre');

        $this->seed(AdminUserSeeder::class);

        $admin = User::where('email', 'yonetim@example.com')->firstOrFail();
        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertNull($admin->school_id);
        $this->assertTrue(Hash::check('cok-gizli-sifre', $admin->password));
        $this->post('/login', ['email' => 'yonetim@example.com', 'password' => 'cok-gizli-sifre']);
        $this->get('/admin')->assertOk();
    }

    public function test_rerun_does_not_change_existing_password(): void
    {
        $this->configureAdmin('yonetim@example.com', 'ilk-sifre-123');
        $this->seed(AdminUserSeeder::class);

        $this->configureAdmin('yonetim@example.com', 'baska-sifre-456');
        $this->seed(AdminUserSeeder::class);

        $this->assertSame(1, User::where('email', 'yonetim@example.com')->count());
        $this->assertTrue(Hash::check('ilk-sifre-123', User::where('email', 'yonetim@example.com')->value('password')));
    }

    public function test_rejects_short_password(): void
    {
        $this->configureAdmin('yonetim@example.com', 'kisa');

        $this->expectException(RuntimeException::class);
        $this->seed(AdminUserSeeder::class);
    }

    public function test_production_seed_creates_only_admin(): void
    {
        $this->configureAdmin('yonetim@example.com', 'cok-gizli-sifre');
        $this->app['env'] = 'production';

        $this->artisan('db:seed', ['--class' => DatabaseSeeder::class, '--force' => true])->assertSuccessful();

        $this->assertSame(['yonetim@example.com'], User::pluck('email')->all());
        $this->assertDatabaseCount('schools', 0);
    }
}
