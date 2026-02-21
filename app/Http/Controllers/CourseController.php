<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseVideo;
use App\Models\LessonProgress;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CourseController extends Controller
{
    // Mock videos data - later will be replaced with database queries
    private function getVideosByCategory(): array
    {
        return [
            'trafik-kurallari' => [
                ['id' => 'v1', 'title' => 'Trafik İşaretleri - Bölüm 1', 'description' => 'Uyarı işaretleri ve anlamları', 'duration' => '15:30', 'url' => 'video-url-1', 'completed' => false],
                ['id' => 'v2', 'title' => 'Trafik İşaretleri - Bölüm 2', 'description' => 'Düzenleme işaretleri', 'duration' => '12:45', 'url' => 'video-url-2', 'completed' => false],
                ['id' => 'v3', 'title' => 'Yol Çizgileri', 'description' => 'Beyaz ve sarı çizgilerin anlamları', 'duration' => '10:20', 'url' => 'video-url-3', 'completed' => false],
                ['id' => 'v4', 'title' => 'Kavşak Kuralları', 'description' => 'Kavşaklarda öncelik durumları', 'duration' => '18:15', 'url' => 'video-url-4', 'completed' => false],
                ['id' => 'v5', 'title' => 'Şerit Kullanımı', 'description' => 'Doğru şerit kullanımı kuralları', 'duration' => '14:30', 'url' => 'video-url-5', 'completed' => false],
                ['id' => 'v6', 'title' => 'Park Etme Kuralları', 'description' => 'Yasak ve serbest park yerleri', 'duration' => '11:40', 'url' => 'video-url-6', 'completed' => false],
                ['id' => 'v7', 'title' => 'Işıklı İşaret Kullanımı', 'description' => 'Far ve sinyal kullanımı', 'duration' => '13:25', 'url' => 'video-url-7', 'completed' => false],
                ['id' => 'v8', 'title' => 'Hız Limitleri', 'description' => 'Yerleşim ve şehir dışı hız sınırları', 'duration' => '9:50', 'url' => 'video-url-8', 'completed' => false],
            ],
            'arac-bilgisi' => [
                ['id' => 'v9', 'title' => 'Motor Sistemi', 'description' => 'Motor çalışma prensibi', 'duration' => '20:15', 'url' => 'video-url-9', 'completed' => false],
                ['id' => 'v10', 'title' => 'Fren Sistemi', 'description' => 'Fren türleri ve bakımı', 'duration' => '16:30', 'url' => 'video-url-10', 'completed' => false],
                ['id' => 'v11', 'title' => 'Lastik Bilgisi', 'description' => 'Lastik seçimi ve bakımı', 'duration' => '12:20', 'url' => 'video-url-11', 'completed' => false],
                ['id' => 'v12', 'title' => 'Yağ Değişimi', 'description' => 'Motor yağı ve değişim periyodu', 'duration' => '14:45', 'url' => 'video-url-12', 'completed' => false],
                ['id' => 'v13', 'title' => 'Elektrik Sistemi', 'description' => 'Akü ve elektrik donanımı', 'duration' => '15:10', 'url' => 'video-url-13', 'completed' => false],
                ['id' => 'v14', 'title' => 'Periyodik Bakım', 'description' => 'Düzenli bakım işlemleri', 'duration' => '18:00', 'url' => 'video-url-14', 'completed' => false],
            ],
            'ilk-yardim' => [
                ['id' => 'v15', 'title' => 'Temel İlk Yardım', 'description' => 'İlk yardım temel bilgileri', 'duration' => '22:30', 'url' => 'video-url-15', 'completed' => false],
                ['id' => 'v16', 'title' => 'Kanama Kontrolü', 'description' => 'Kanama durumunda müdahale', 'duration' => '15:20', 'url' => 'video-url-16', 'completed' => false],
                ['id' => 'v17', 'title' => 'Kırık ve Çıkıklar', 'description' => 'Kemik kırıklarında yaklaşım', 'duration' => '18:45', 'url' => 'video-url-17', 'completed' => false],
                ['id' => 'v18', 'title' => 'Yanık Tedavisi', 'description' => 'Yanık durumunda ilk yardım', 'duration' => '12:10', 'url' => 'video-url-18', 'completed' => false],
                ['id' => 'v19', 'title' => 'CPR (Kalp Masajı)', 'description' => 'Temel yaşam desteği', 'duration' => '25:00', 'url' => 'video-url-19', 'completed' => false],
            ],
            'motor-ve-trafik' => [
                ['id' => 'v20', 'title' => 'Motor Tekniği 1', 'description' => 'Debriyaj kullanımı', 'duration' => '16:40', 'url' => 'video-url-20', 'completed' => false],
                ['id' => 'v21', 'title' => 'Motor Tekniği 2', 'description' => 'Vites geçişleri', 'duration' => '14:25', 'url' => 'video-url-21', 'completed' => false],
                ['id' => 'v22', 'title' => 'Direksyon Hakimiyeti', 'description' => 'Doğru direksiyon kullanımı', 'duration' => '17:30', 'url' => 'video-url-22', 'completed' => false],
                ['id' => 'v23', 'title' => 'Geri Manevra', 'description' => 'Geri park ve manevra teknikleri', 'duration' => '19:15', 'url' => 'video-url-23', 'completed' => false],
                ['id' => 'v24', 'title' => 'Paralel Park', 'description' => 'Paralel park yapma teknikleri', 'duration' => '15:50', 'url' => 'video-url-24', 'completed' => false],
                ['id' => 'v25', 'title' => 'Kötü Hava Koşulları', 'description' => 'Yağmur ve karda sürüş', 'duration' => '20:30', 'url' => 'video-url-25', 'completed' => false],
                ['id' => 'v26', 'title' => 'Otoyol Sürüşü', 'description' => 'Otoyolda güvenli sürüş', 'duration' => '18:20', 'url' => 'video-url-26', 'completed' => false],
            ],
            'ceza-ve-para' => [
                ['id' => 'v27', 'title' => 'Trafik Cezaları 1', 'description' => 'Hız cezaları ve tutarları', 'duration' => '13:15', 'url' => 'video-url-27', 'completed' => false],
                ['id' => 'v28', 'title' => 'Trafik Cezaları 2', 'description' => 'Alkol ve uyuşturucu cezaları', 'duration' => '16:30', 'url' => 'video-url-28', 'completed' => false],
                ['id' => 'v29', 'title' => 'Belge İşlemleri', 'description' => 'Ehliyet ve ruhsat işlemleri', 'duration' => '14:40', 'url' => 'video-url-29', 'completed' => false],
                ['id' => 'v30', 'title' => 'Sigorta Bilgileri', 'description' => 'Zorunlu trafik sigortası', 'duration' => '11:25', 'url' => 'video-url-30', 'completed' => false],
            ],
            'guvenli-surus' => [
                ['id' => 'v31', 'title' => 'Savunma Sürüşü', 'description' => 'Önleyici sürüş teknikleri', 'duration' => '21:10', 'url' => 'video-url-31', 'completed' => false],
                ['id' => 'v32', 'title' => 'Emniyet Kemeri', 'description' => 'Emniyet kemeri kullanım önemi', 'duration' => '10:30', 'url' => 'video-url-32', 'completed' => false],
                ['id' => 'v33', 'title' => 'Kör Nokta', 'description' => 'Kör nokta farkındalığı', 'duration' => '12:45', 'url' => 'video-url-33', 'completed' => false],
                ['id' => 'v34', 'title' => 'Yorgunluk ve Sürüş', 'description' => 'Yorgun sürücü riskleri', 'duration' => '14:20', 'url' => 'video-url-34', 'completed' => false],
                ['id' => 'v35', 'title' => 'Dikkat Dağınıklığı', 'description' => 'Telefon ve dikkat dağıtıcılar', 'duration' => '11:50', 'url' => 'video-url-35', 'completed' => false],
                ['id' => 'v36', 'title' => 'Çocuk Güvenliği', 'description' => 'Çocuk koltuğu ve güvenlik', 'duration' => '15:40', 'url' => 'video-url-36', 'completed' => false],
            ],
        ];
    }

    private function getCategoryInfo(string $categoryId): ?array
    {
        $categories = [
            'trafik-kurallari' => ['id' => 'trafik-kurallari', 'name' => 'Trafik Kuralları', 'icon' => '🚦'],
            'arac-bilgisi' => ['id' => 'arac-bilgisi', 'name' => 'Araç Bilgisi', 'icon' => '🚗'],
            'ilk-yardim' => ['id' => 'ilk-yardim', 'name' => 'İlk Yardım', 'icon' => '🏥'],
            'motor-ve-trafik' => ['id' => 'motor-ve-trafik', 'name' => 'Motor ve Trafik', 'icon' => '⚙️'],
            'ceza-ve-para' => ['id' => 'ceza-ve-para', 'name' => 'Ceza ve Para Cezaları', 'icon' => '⚖️'],
            'guvenli-surus' => ['id' => 'guvenli-surus', 'name' => 'Güvenli Sürüş', 'icon' => '🛡️'],
        ];

        return $categories[$categoryId] ?? null;
    }

    public function show(string $id): Response
    {
        $user = auth()->user();
        
        // Course'u bul
        $course = Course::where('id', $id)
            ->orWhere('name', 'like', '%' . $id . '%')
            ->first();
        
        if (!$course) {
            // Eski slug sistemini destekle
            $category = $this->getCategoryInfo($id);
            if ($category) {
                $course = Course::where('name', $category['name'])->first();
            }
        }
        
        if (!$course) {
            abort(404, 'Kurs bulunamadı');
        }

        // Videoları çek
        $videos = $course->videos()->orderBy('order')->get();
        
        // Kullanıcının tamamladığı videoları bul
        $completedVideoIds = LessonProgress::where('user_id', $user->id)
            ->whereIn('course_video_id', $videos->pluck('id'))
            ->whereNotNull('completed_at')
            ->pluck('course_video_id')
            ->toArray();
        
        // Videoları formatla
        $formattedVideos = $videos->map(function ($video) use ($completedVideoIds) {
            return [
                'id' => $video->id,
                'title' => $video->title,
                'description' => $video->description,
                'duration' => $video->duration,
                'url' => $video->video_url,
                'completed' => in_array($video->id, $completedVideoIds),
            ];
        })->toArray();
        
        $completedVideos = count($completedVideoIds);

        return Inertia::render('Course/Watch', [
            'category' => [
                'id' => $course->id,
                'name' => $course->name,
                'description' => $course->description,
                'icon' => $course->icon,
            ],
            'videos' => $formattedVideos,
            'completedVideos' => $completedVideos,
        ]);
    }

    public function completeVideo(Request $request, string $category, string $video)
    {
        $user = auth()->user();
        
        // Video ID'yi direkt kullan (route'dan gelen video ID)
        $courseVideo = CourseVideo::find($video);
        
        if (!$courseVideo) {
            return response()->json(['error' => 'Video bulunamadı'], 404);
        }
        
        // Lesson progress kaydı oluştur veya güncelle
        LessonProgress::updateOrCreate(
            [
                'user_id' => $user->id,
                'course_video_id' => $courseVideo->id,
            ],
            [
                'completed_at' => now(),
            ]
        );
        
        // Kursun tamamlanan video sayısını hesapla
        $completedCount = LessonProgress::where('user_id', $user->id)
            ->whereHas('courseVideo', function ($query) use ($courseVideo) {
                $query->where('course_id', $courseVideo->course_id);
            })
            ->whereNotNull('completed_at')
            ->count();
        
        return response()->json([
            'success' => true,
            'message' => 'Video tamamlandı olarak işaretlendi',
            'completed_count' => $completedCount,
        ]);
    }
}
