<?php

namespace Tests\Feature;

use App\Filament\School\Resources\ExamSettingResource\Pages\ListExamSettings;
use App\Filament\School\Resources\StudentResource\Pages\CreateStudent;
use App\Models\Exam;
use App\Models\Question;
use App\Models\School;
use App\Models\SchoolExamSetting;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SchoolPanelTest extends TestCase
{
    use RefreshDatabase;

    private School $school;

    private School $otherSchool;

    private User $manager;

    private User $student;

    private User $otherStudent;

    protected function setUp(): void
    {
        parent::setUp();

        $this->school = School::create(['name' => 'Demo Kurs']);
        $this->otherSchool = School::create(['name' => 'Rakip Kurs']);

        $this->manager = User::factory()->create(['role' => User::ROLE_SCHOOL_ADMIN, 'school_id' => $this->school->id]);
        $this->student = User::factory()->create(['name' => 'Kendi Öğrencim', 'role' => User::ROLE_STUDENT, 'school_id' => $this->school->id]);
        $this->otherStudent = User::factory()->create(['name' => 'Başka Kursun Öğrencisi', 'role' => User::ROLE_STUDENT, 'school_id' => $this->otherSchool->id]);
    }

    private function makeExam(int $questionCount = 4, array $attributes = []): Exam
    {
        $exam = Exam::create(['title' => 'Deneme', 'time_limit' => 30, 'passing_score' => 70, ...$attributes]);

        foreach (range(1, $questionCount) as $i) {
            Question::create([
                'exam_id' => $exam->id,
                'question_text' => "Soru {$i}",
                'option_a' => 'A',
                'option_b' => 'B',
                'option_c' => 'C',
                'option_d' => 'D',
                'correct_answer' => 'a',
                'order' => $i,
            ]);
        }

        return $exam;
    }

    public function test_panels_are_separated_by_role(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($this->manager)->get('/panel')->assertOk();
        $this->actingAs($this->manager)->get('/admin')->assertForbidden();
        $this->actingAs($admin)->get('/panel')->assertForbidden();
        $this->actingAs($this->student)->get('/panel')->assertForbidden();
    }

    public function test_manager_only_sees_own_students(): void
    {
        $this->actingAs($this->manager)
            ->get('/panel/ogrenciler')
            ->assertOk()
            ->assertSee('Kendi Öğrencim')
            ->assertDontSee('Başka Kursun Öğrencisi');

        $this->get("/panel/ogrenciler/{$this->student->id}/edit")->assertOk();
        $this->get("/panel/ogrenciler/{$this->otherStudent->id}/edit")->assertNotFound();
        $this->get("/panel/ogrenciler/{$this->manager->id}/edit")->assertNotFound();
    }

    public function test_created_student_always_belongs_to_managers_school(): void
    {
        $this->actingAs($this->manager);
        Filament::setCurrentPanel(Filament::getPanel('school'));

        Livewire::test(CreateStudent::class)
            ->fillForm([
                'name' => 'Yeni Öğrenci',
                'email' => 'yeni@example.com',
                'password' => 'gizli-sifre-123',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $created = User::where('email', 'yeni@example.com')->firstOrFail();
        $this->assertSame(User::ROLE_STUDENT, $created->role);
        $this->assertSame($this->school->id, $created->school_id);
    }

    public function test_student_limit_blocks_new_students(): void
    {
        $this->school->update(['student_limit' => 1]);
        $this->actingAs($this->manager);
        Filament::setCurrentPanel(Filament::getPanel('school'));

        Livewire::test(CreateStudent::class)
            ->fillForm([
                'name' => 'Fazla Öğrenci',
                'email' => 'fazla@example.com',
                'password' => 'gizli-sifre-123',
            ])
            ->call('create');

        $this->assertDatabaseMissing('users', ['email' => 'fazla@example.com']);
    }

    public function test_suspended_school_locks_out_students_and_manager(): void
    {
        $this->school->update(['is_active' => false]);

        $this->actingAs($this->student)
            ->get(route('dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->actingAs($this->manager)->get('/panel')->assertForbidden();

        $this->school->update(['is_active' => true, 'license_expires_at' => now()->subDay()]);
        $this->actingAs($this->manager->fresh())->get('/panel')->assertForbidden();
    }

    public function test_school_manager_is_sent_to_panel_after_login(): void
    {
        $this->post('/login', ['email' => $this->manager->email, 'password' => 'password'])
            ->assertRedirect('/panel');
    }

    public function test_manager_can_configure_exam_for_own_school_only(): void
    {
        $exam = $this->makeExam();
        $this->actingAs($this->manager);
        Filament::setCurrentPanel(Filament::getPanel('school'));

        Livewire::test(ListExamSettings::class)
            ->callTableAction('configure', $exam, data: [
                'is_active' => true,
                'time_limit' => 45,
                'question_limit' => 2,
                'passing_score' => 50,
            ])
            ->assertHasNoTableActionErrors();

        $this->assertDatabaseHas('school_exam_settings', [
            'school_id' => $this->school->id,
            'exam_id' => $exam->id,
            'time_limit' => 45,
            'question_limit' => 2,
            'passing_score' => 50,
        ]);
    }

    public function test_school_exam_settings_apply_to_its_students_only(): void
    {
        $exam = $this->makeExam(4);
        SchoolExamSetting::create([
            'school_id' => $this->school->id,
            'exam_id' => $exam->id,
            'time_limit' => 45,
            'question_limit' => 2,
            'passing_score' => 50,
        ]);

        $props = $this->actingAs($this->student)->get(route('quiz.show', $exam))->viewData('page')['props'];
        $this->assertSame(45, $props['exam']['time_limit']);
        $this->assertSame(50, $props['exam']['passing_score']);
        $this->assertCount(2, $props['questions']);

        // 1 of 2 correct = 50%: passes with this school's passing score, would fail the exam's default 70.
        $ids = array_column($props['questions'], 'id');
        $this->postJson(route('quiz.submit', $exam), ['answers' => [$ids[0] => 0, $ids[1] => 1]])
            ->assertOk()
            ->assertJson(['score' => 50, 'passed' => true]);

        $otherProps = $this->actingAs($this->otherStudent)->get(route('quiz.show', $exam))->viewData('page')['props'];
        $this->assertSame(30, $otherProps['exam']['time_limit']);
        $this->assertCount(4, $otherProps['questions']);
    }

    public function test_disabled_exam_is_hidden_from_that_schools_students(): void
    {
        $exam = $this->makeExam();
        SchoolExamSetting::create(['school_id' => $this->school->id, 'exam_id' => $exam->id, 'is_active' => false]);

        $this->actingAs($this->student)->get(route('quiz.show', $exam))->assertNotFound();
        $this->postJson(route('quiz.submit', $exam), ['answers' => []])->assertNotFound();
        $listed = $this->get(route('quiz.index'))->viewData('page')['props']['exams'];
        $this->assertEmpty($listed);

        $this->actingAs($this->otherStudent)->get(route('quiz.show', $exam))->assertOk();
    }
}
