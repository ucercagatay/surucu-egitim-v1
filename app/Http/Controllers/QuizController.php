<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\Question;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class QuizController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Course/QuizList', [
            'exams' => self::examsForSchool(auth()->user()->school_id),
        ]);
    }

    public function show(string $exam): Response
    {
        $schoolId = auth()->user()->school_id;
        $examModel = Exam::with('questions')->availableForSchool($schoolId)->findOrFail($exam);
        $settings = $examModel->settingsForSchool($schoolId);

        // Soruları formatla
        // The correct answer is deliberately not sent to the browser; grading happens in submit().
        $questions = $examModel->questions->map(function ($question) {
            return [
                'id' => $question->id,
                'question' => strip_tags($question->question_text),
                'question_html' => $question->question_text,
                'image' => $question->image_path ? asset('storage/' . $question->image_path) : null,
                'options' => [
                    $question->option_a,
                    $question->option_b,
                    $question->option_c,
                    $question->option_d,
                ],
                'option_images' => [
                    $question->option_a_image ? asset('storage/' . $question->option_a_image) : null,
                    $question->option_b_image ? asset('storage/' . $question->option_b_image) : null,
                    $question->option_c_image ? asset('storage/' . $question->option_c_image) : null,
                    $question->option_d_image ? asset('storage/' . $question->option_d_image) : null,
                ],
                'category' => $question->topic ?? 'Genel',
            ];
        })->toArray();

        // Eğer question_limit varsa, rastgele seç
        if ($settings['question_limit'] && $settings['question_limit'] < count($questions)) {
            shuffle($questions);
            $questions = array_slice($questions, 0, $settings['question_limit']);
        }

        // Remember which questions this attempt was given, so a submission is graded
        // against exactly this set (unanswered questions count as wrong).
        session()->put($this->attemptKey($examModel), [
            'question_ids' => array_column($questions, 'id'),
            'started_at' => now()->timestamp,
        ]);

        return Inertia::render('Course/Quiz', [
            'exam' => [
                'id' => $examModel->id,
                'title' => $examModel->title,
                'description' => $examModel->description,
                'time_limit' => $settings['time_limit'],
                'passing_score' => $settings['passing_score'],
            ],
            'questions' => $questions,
        ]);
    }

    public function submit(Request $request, string $exam): JsonResponse
    {
        $schoolId = $request->user()->school_id;
        $examModel = Exam::availableForSchool($schoolId)->findOrFail($exam);

        $validated = $request->validate([
            'answers' => ['present', 'array'],
            'answers.*' => ['nullable', 'integer', 'between:0,3'],
        ]);

        $attempt = $request->session()->pull($this->attemptKey($examModel));

        if (! $attempt || empty($attempt['question_ids'])) {
            return response()->json([
                'message' => 'Sınav oturumu bulunamadı. Lütfen sınavı yeniden başlatın.',
            ], 422);
        }

        $questionIds = $attempt['question_ids'];
        $correctAnswers = Question::where('exam_id', $examModel->id)
            ->whereIn('id', $questionIds)
            ->pluck('correct_answer', 'id');

        $answerLetters = ['a', 'b', 'c', 'd'];
        $correctCount = 0;

        foreach ($questionIds as $questionId) {
            $given = $validated['answers'][$questionId] ?? null;

            if ($given !== null && ($answerLetters[$given] ?? null) === $correctAnswers->get($questionId)) {
                $correctCount++;
            }
        }

        $totalQuestions = count($questionIds);
        $score = (int) round($correctCount / $totalQuestions * 100);
        $passed = $score >= $examModel->settingsForSchool($schoolId)['passing_score'];

        ExamResult::create([
            'user_id' => $request->user()->id,
            'exam_id' => $examModel->id,
            'score' => $score,
            'correct_count' => $correctCount,
            'incorrect_count' => $totalQuestions - $correctCount,
            'total_questions' => $totalQuestions,
            'time_spent_seconds' => max(0, now()->timestamp - $attempt['started_at']),
            'status' => $passed ? 'passed' : 'failed',
            'completed_at' => now(),
        ]);

        return response()->json([
            'correct_count' => $correctCount,
            'total_questions' => $totalQuestions,
            'score' => $score,
            'passed' => $passed,
        ]);
    }

    /**
     * Exams a school's students see, with that school's time / question / passing settings applied.
     */
    public static function examsForSchool(?int $schoolId): array
    {
        return Exam::withCount('questions')
            ->with('schoolSettings')
            ->availableForSchool($schoolId)
            ->get()
            ->map(function (Exam $exam) use ($schoolId) {
                return [
                    'id' => $exam->id,
                    'title' => $exam->title,
                    'description' => $exam->description,
                    ...$exam->settingsForSchool($schoolId),
                    'questions_count' => $exam->questions_count,
                ];
            })
            ->values()
            ->toArray();
    }

    private function attemptKey(Exam $exam): string
    {
        return "quiz_attempt.{$exam->id}";
    }
}
