<?php

namespace Tests\Feature;

use App\Models\Exam;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizGradingTest extends TestCase
{
    use RefreshDatabase;

    private User $student;

    private Exam $exam;

    /** @var array<int, Question> */
    private array $questions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->student = User::factory()->create(['role' => 'student']);
        $this->exam = Exam::create([
            'title' => 'Deneme',
            'time_limit' => 30,
            'passing_score' => 50,
        ]);

        $this->questions = collect(['a', 'b', 'c', 'd'])->map(fn (string $correct, int $i) => Question::create([
            'exam_id' => $this->exam->id,
            'question_text' => "Soru {$i}",
            'option_a' => 'A',
            'option_b' => 'B',
            'option_c' => 'C',
            'option_d' => 'D',
            'correct_answer' => $correct,
            'order' => $i,
        ]))->all();
    }

    public function test_quiz_page_does_not_send_correct_answers(): void
    {
        $response = $this->actingAs($this->student)->get(route('quiz.show', $this->exam));

        $response->assertOk();
        foreach ($response->viewData('page')['props']['questions'] as $question) {
            $this->assertArrayNotHasKey('correctAnswer', $question);
            $this->assertArrayNotHasKey('correct_answer', $question);
        }
    }

    public function test_submission_is_graded_on_the_server_and_saved(): void
    {
        $this->actingAs($this->student)->get(route('quiz.show', $this->exam));

        // Q0 correct (a=0), Q1 correct (b=1), Q2 wrong, Q3 unanswered.
        $answers = [
            $this->questions[0]->id => 0,
            $this->questions[1]->id => 1,
            $this->questions[2]->id => 0,
            $this->questions[3]->id => null,
        ];

        $response = $this->postJson(route('quiz.submit', $this->exam), ['answers' => $answers]);

        $response->assertOk()->assertJson([
            'correct_count' => 2,
            'total_questions' => 4,
            'score' => 50,
            'passed' => true,
        ]);

        $this->assertDatabaseHas('exam_results', [
            'user_id' => $this->student->id,
            'exam_id' => $this->exam->id,
            'correct_count' => 2,
            'incorrect_count' => 2,
            'total_questions' => 4,
            'status' => 'passed',
        ]);
    }

    public function test_submitting_only_known_questions_does_not_inflate_the_score(): void
    {
        $this->actingAs($this->student)->get(route('quiz.show', $this->exam));

        $response = $this->postJson(route('quiz.submit', $this->exam), [
            'answers' => [$this->questions[0]->id => 0],
        ]);

        $response->assertOk()->assertJson([
            'correct_count' => 1,
            'total_questions' => 4,
            'score' => 25,
            'passed' => false,
        ]);
    }

    public function test_submission_without_an_attempt_is_rejected(): void
    {
        $response = $this->actingAs($this->student)->postJson(route('quiz.submit', $this->exam), [
            'answers' => [$this->questions[0]->id => 0],
        ]);

        $response->assertStatus(422);
        $this->assertDatabaseCount('exam_results', 0);
    }

    public function test_an_attempt_can_only_be_submitted_once(): void
    {
        $this->actingAs($this->student)->get(route('quiz.show', $this->exam));
        $answers = ['answers' => [$this->questions[0]->id => 0]];

        $this->postJson(route('quiz.submit', $this->exam), $answers)->assertOk();
        $this->postJson(route('quiz.submit', $this->exam), $answers)->assertStatus(422);

        $this->assertDatabaseCount('exam_results', 1);
    }
}
