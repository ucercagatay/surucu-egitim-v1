<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\LessonProgress;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $user = auth()->user();
        
        // Aktif kursları çek
        $courses = Course::where('is_active', true)
            ->orderBy('order')
            ->get();
        
        // Kullanıcının tamamladığı videoları çek
        $completedVideoIds = LessonProgress::where('user_id', $user->id)
            ->whereNotNull('completed_at')
            ->pluck('course_video_id')
            ->toArray();
        
        // Kursları formatla
        $categories = $courses->map(function ($course) use ($completedVideoIds) {
            $totalVideos = $course->videos()->count();
            $completedVideos = $course->videos()
                ->whereIn('id', $completedVideoIds)
                ->count();
            
            return [
                'id' => $course->id,
                'name' => $course->name,
                'description' => $course->description ?? '',
                'totalVideos' => $totalVideos,
                'completedVideos' => $completedVideos,
                'icon' => $course->icon ?? '📚',
            ];
        })->toArray();


        $stats = [
            'totalVideos' => array_sum(array_column($categories, 'totalVideos')),
            'completedVideos' => array_sum(array_column($categories, 'completedVideos')),
        ];

        return Inertia::render('Dashboard', [
            'categories' => $categories,
            'stats' => $stats,
            'exams' => QuizController::examsForSchool($user->school_id),
        ]);
    }
}
