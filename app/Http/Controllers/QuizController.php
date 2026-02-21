<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Question;
use Inertia\Inertia;
use Inertia\Response;

class QuizController extends Controller
{
    public function index(): Response
    {
        // Tüm sınavları listele
        $exams = Exam::withCount('questions')->get();
        
        return Inertia::render('Course/QuizList', [
            'exams' => $exams->map(function ($exam) {
                return [
                    'id' => $exam->id,
                    'title' => $exam->title,
                    'description' => $exam->description,
                    'time_limit' => $exam->time_limit,
                    'question_limit' => $exam->question_limit,
                    'passing_score' => $exam->passing_score,
                    'questions_count' => $exam->questions_count,
                ];
            })->toArray(),
        ]);
    }

    public function show(string $exam): Response
    {
        $examModel = Exam::with('questions')->findOrFail($exam);
        
        // Soruları formatla
        $questions = $examModel->questions->map(function ($question) {
            // Doğru cevabı index'e çevir (a=0, b=1, c=2, d=3)
            $correctAnswerIndex = match($question->correct_answer) {
                'a' => 0,
                'b' => 1,
                'c' => 2,
                'd' => 3,
                default => 0,
            };
            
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
                'correctAnswer' => $correctAnswerIndex,
                'category' => $question->topic ?? 'Genel',
            ];
        })->toArray();
        
        // Eğer question_limit varsa, rastgele seç
        if ($examModel->question_limit && $examModel->question_limit < count($questions)) {
            shuffle($questions);
            $questions = array_slice($questions, 0, $examModel->question_limit);
        }

        return Inertia::render('Course/Quiz', [
            'exam' => [
                'id' => $examModel->id,
                'title' => $examModel->title,
                'description' => $examModel->description,
                'time_limit' => $examModel->time_limit,
                'passing_score' => $examModel->passing_score,
            ],
            'questions' => $questions,
        ]);
    }
}
