<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseVideo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseAccessTest extends TestCase
{
    use RefreshDatabase;

    private function videoFor(Course $course): CourseVideo
    {
        return CourseVideo::create([
            'course_id' => $course->id,
            'title' => 'Video',
            'video_url' => 'https://example.com/video',
        ]);
    }

    public function test_active_course_is_visible(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $course = Course::create(['name' => 'Trafik', 'is_active' => true]);

        $this->actingAs($student)->get(route('course.show', $course->id))->assertOk();
    }

    public function test_inactive_course_is_not_found(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $course = Course::create(['name' => 'Gizli Kurs', 'is_active' => false]);

        $this->actingAs($student)->get(route('course.show', $course->id))->assertNotFound();
        $this->actingAs($student)->get('/course/Gizli')->assertNotFound();
    }

    public function test_video_of_inactive_course_cannot_be_completed(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $video = $this->videoFor(Course::create(['name' => 'Gizli Kurs', 'is_active' => false]));

        $this->actingAs($student)->post(route('course.video.complete', $video->id));

        $this->assertDatabaseCount('lesson_progress', 0);
    }

    public function test_video_of_active_course_can_be_completed(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $video = $this->videoFor(Course::create(['name' => 'Trafik', 'is_active' => true]));

        $this->actingAs($student)->post(route('course.video.complete', $video->id));

        $this->assertDatabaseHas('lesson_progress', [
            'user_id' => $student->id,
            'course_video_id' => $video->id,
        ]);
    }
}
