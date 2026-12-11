<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MembershipAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_with_expired_membership_is_logged_out(): void
    {
        $student = User::factory()->create([
            'role' => 'student',
            'membership_expires_at' => now()->subDay(),
        ]);

        $response = $this->actingAs($student)->get('/dashboard');

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_student_with_active_membership_can_access_dashboard(): void
    {
        $student = User::factory()->create([
            'role' => 'student',
            'membership_expires_at' => now()->addDay(),
        ]);

        $this->actingAs($student)->get('/dashboard')->assertOk();
    }

    public function test_student_without_end_date_can_access_dashboard(): void
    {
        $student = User::factory()->create([
            'role' => 'student',
            'membership_expires_at' => null,
        ]);

        $this->actingAs($student)->get('/dashboard')->assertOk();
    }

    public function test_admin_is_never_blocked_by_membership_date(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'membership_expires_at' => now()->subDay(),
        ]);

        $this->actingAs($admin)->get('/dashboard')->assertOk();
    }
}
