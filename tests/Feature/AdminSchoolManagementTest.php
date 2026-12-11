<?php

namespace Tests\Feature;

use App\Filament\Resources\SchoolResource\Pages\CreateSchool;
use App\Filament\Resources\SchoolResource\Pages\EditSchool;
use App\Filament\Resources\SchoolResource\Pages\ListSchools;
use App\Filament\Resources\SchoolResource\RelationManagers\ManagersRelationManager;
use App\Filament\Resources\UserResource\Pages\CreateUser;
use App\Models\School;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminSchoolManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->actingAs($this->admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_admin_pages_for_schools_load(): void
    {
        $school = School::create(['name' => 'Demo Kurs']);

        $this->get('/admin/schools')->assertOk()->assertSee('Demo Kurs');
        $this->get('/admin/schools/create')->assertOk();
        $this->get("/admin/schools/{$school->id}/edit")->assertOk();
    }

    public function test_school_manager_cannot_open_admin_school_pages(): void
    {
        $school = School::create(['name' => 'Demo Kurs']);
        $manager = User::factory()->create(['role' => User::ROLE_SCHOOL_ADMIN, 'school_id' => $school->id]);

        $this->actingAs($manager)->get('/admin/schools')->assertForbidden();
    }

    public function test_admin_creates_school_and_lands_on_its_edit_page(): void
    {
        Livewire::test(CreateSchool::class)
            ->fillForm([
                'name' => 'Yeni Sürücü Kursu',
                'city' => 'İzmir',
                'is_active' => true,
                'student_limit' => 50,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect('/admin/schools/' . School::where('name', 'Yeni Sürücü Kursu')->value('id') . '/edit');

        $this->assertDatabaseHas('schools', ['name' => 'Yeni Sürücü Kursu', 'city' => 'İzmir', 'student_limit' => 50]);
    }

    public function test_school_name_is_required(): void
    {
        Livewire::test(CreateSchool::class)
            ->fillForm(['name' => ''])
            ->call('create')
            ->assertHasFormErrors(['name' => 'required']);
    }

    public function test_admin_adds_manager_who_can_then_use_the_school_panel(): void
    {
        $school = School::create(['name' => 'Demo Kurs']);

        Livewire::test(ManagersRelationManager::class, ['ownerRecord' => $school, 'pageClass' => EditSchool::class])
            ->callTableAction('create', data: [
                'name' => 'Kurs Müdürü',
                'email' => 'mudur@example.com',
                'password' => 'gizli-sifre-123',
            ])
            ->assertHasNoTableActionErrors();

        $manager = User::where('email', 'mudur@example.com')->firstOrFail();
        $this->assertSame(User::ROLE_SCHOOL_ADMIN, $manager->role);
        $this->assertSame($school->id, $manager->school_id);

        auth()->logout();
        $this->post('/login', ['email' => 'mudur@example.com', 'password' => 'gizli-sifre-123'])
            ->assertRedirect('/panel');
        $this->get('/panel')->assertOk()->assertSee('Demo Kurs');
    }

    public function test_manager_email_must_be_unique(): void
    {
        $school = School::create(['name' => 'Demo Kurs']);
        User::factory()->create(['email' => 'dolu@example.com']);

        Livewire::test(ManagersRelationManager::class, ['ownerRecord' => $school, 'pageClass' => EditSchool::class])
            ->callTableAction('create', data: [
                'name' => 'Kurs Müdürü',
                'email' => 'dolu@example.com',
                'password' => 'gizli-sifre-123',
            ])
            ->assertHasTableActionErrors(['email' => 'unique']);
    }

    public function test_deactivating_school_from_list_locks_out_its_users(): void
    {
        $school = School::create(['name' => 'Demo Kurs']);
        $manager = User::factory()->create(['role' => User::ROLE_SCHOOL_ADMIN, 'school_id' => $school->id]);

        Livewire::test(ListSchools::class)
            ->call('updateTableColumnState', 'is_active', (string) $school->id, false);

        $this->assertFalse($school->fresh()->is_active);
        $this->actingAs($manager)->get('/panel')->assertForbidden();
    }

    public function test_admin_creating_school_manager_must_pick_a_school(): void
    {
        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Kurs Müdürü',
                'email' => 'mudur2@example.com',
                'role' => User::ROLE_SCHOOL_ADMIN,
                'password' => 'gizli-sifre-123',
            ])
            ->call('create')
            ->assertHasFormErrors(['school_id' => 'required']);

        $school = School::create(['name' => 'Demo Kurs']);

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Kurs Müdürü',
                'email' => 'mudur2@example.com',
                'role' => User::ROLE_SCHOOL_ADMIN,
                'school_id' => $school->id,
                'password' => 'gizli-sifre-123',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('users', ['email' => 'mudur2@example.com', 'role' => 'school_admin', 'school_id' => $school->id]);
    }

    public function test_admin_user_never_keeps_a_school(): void
    {
        $school = School::create(['name' => 'Demo Kurs']);

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'İkinci Admin',
                'email' => 'admin2@example.com',
                'role' => User::ROLE_SCHOOL_ADMIN,
                'school_id' => $school->id,
            ])
            ->fillForm([
                'role' => User::ROLE_ADMIN,
                'password' => 'gizli-sifre-123',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertNull(User::where('email', 'admin2@example.com')->value('school_id'));
    }
}
