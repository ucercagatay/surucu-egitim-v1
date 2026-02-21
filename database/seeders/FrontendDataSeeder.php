<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseVideo;
use App\Models\Exam;
use App\Models\Question;
use Illuminate\Database\Seeder;

class FrontendDataSeeder extends Seeder
{
    /**
     * Frontend'deki mock dataları backend'e aktarır
     */
    public function run(): void
    {
        // İlk exam'i al veya oluştur
        $exam = Exam::first();
        if (!$exam) {
            // Eğer exam yoksa varsayılan bir tane oluştur
            $exam = Exam::create([
                'title' => 'Genel Deneme Sınavı',
                'description' => 'Sürücü kursu ehliyet sınavı için hazırlanmış genel deneme sınavı.',
                'time_limit' => 30,
                'question_limit' => null,
                'passing_score' => 70,
            ]);
            $this->command->info('Varsayılan sınav oluşturuldu.');
        }

        // Kursları oluştur
        $courses = [
            [
                'name' => 'Trafik Kuralları',
                'description' => 'Temel trafik kuralları ve işaretler',
                'icon' => '🚦',
                'order' => 1,
                'videos' => [
                    ['title' => 'Trafik İşaretleri - Bölüm 1', 'description' => 'Uyarı işaretleri ve anlamları', 'duration' => '15:30', 'video_url' => 'video-url-1', 'order' => 1],
                    ['title' => 'Trafik İşaretleri - Bölüm 2', 'description' => 'Düzenleme işaretleri', 'duration' => '12:45', 'video_url' => 'video-url-2', 'order' => 2],
                    ['title' => 'Yol Çizgileri', 'description' => 'Beyaz ve sarı çizgilerin anlamları', 'duration' => '10:20', 'video_url' => 'video-url-3', 'order' => 3],
                    ['title' => 'Kavşak Kuralları', 'description' => 'Kavşaklarda öncelik durumları', 'duration' => '18:15', 'video_url' => 'video-url-4', 'order' => 4],
                    ['title' => 'Şerit Kullanımı', 'description' => 'Doğru şerit kullanımı kuralları', 'duration' => '14:30', 'video_url' => 'video-url-5', 'order' => 5],
                    ['title' => 'Park Etme Kuralları', 'description' => 'Yasak ve serbest park yerleri', 'duration' => '11:40', 'video_url' => 'video-url-6', 'order' => 6],
                    ['title' => 'Işıklı İşaret Kullanımı', 'description' => 'Far ve sinyal kullanımı', 'duration' => '13:25', 'video_url' => 'video-url-7', 'order' => 7],
                    ['title' => 'Hız Limitleri', 'description' => 'Yerleşim ve şehir dışı hız sınırları', 'duration' => '9:50', 'video_url' => 'video-url-8', 'order' => 8],
                ],
            ],
            [
                'name' => 'Araç Bilgisi',
                'description' => 'Araç mekanizması ve bakım bilgileri',
                'icon' => '🚗',
                'order' => 2,
                'videos' => [
                    ['title' => 'Motor Sistemi', 'description' => 'Motor çalışma prensibi', 'duration' => '20:15', 'video_url' => 'video-url-9', 'order' => 1],
                    ['title' => 'Fren Sistemi', 'description' => 'Fren türleri ve bakımı', 'duration' => '16:30', 'video_url' => 'video-url-10', 'order' => 2],
                    ['title' => 'Lastik Bilgisi', 'description' => 'Lastik seçimi ve bakımı', 'duration' => '12:20', 'video_url' => 'video-url-11', 'order' => 3],
                    ['title' => 'Yağ Değişimi', 'description' => 'Motor yağı ve değişim periyodu', 'duration' => '14:45', 'video_url' => 'video-url-12', 'order' => 4],
                    ['title' => 'Elektrik Sistemi', 'description' => 'Akü ve elektrik donanımı', 'duration' => '15:10', 'video_url' => 'video-url-13', 'order' => 5],
                    ['title' => 'Periyodik Bakım', 'description' => 'Düzenli bakım işlemleri', 'duration' => '18:00', 'video_url' => 'video-url-14', 'order' => 6],
                ],
            ],
            [
                'name' => 'İlk Yardım',
                'description' => 'Acil durumlarda ilk yardım teknikleri',
                'icon' => '🏥',
                'order' => 3,
                'videos' => [
                    ['title' => 'Temel İlk Yardım', 'description' => 'İlk yardım temel bilgileri', 'duration' => '22:30', 'video_url' => 'video-url-15', 'order' => 1],
                    ['title' => 'Kanama Kontrolü', 'description' => 'Kanama durumunda müdahale', 'duration' => '15:20', 'video_url' => 'video-url-16', 'order' => 2],
                    ['title' => 'Kırık ve Çıkıklar', 'description' => 'Kemik kırıklarında yaklaşım', 'duration' => '18:45', 'video_url' => 'video-url-17', 'order' => 3],
                    ['title' => 'Yanık Tedavisi', 'description' => 'Yanık durumunda ilk yardım', 'duration' => '12:10', 'video_url' => 'video-url-18', 'order' => 4],
                    ['title' => 'CPR (Kalp Masajı)', 'description' => 'Temel yaşam desteği', 'duration' => '25:00', 'video_url' => 'video-url-19', 'order' => 5],
                ],
            ],
            [
                'name' => 'Motor ve Trafik',
                'description' => 'Motor tekniği ve trafik güvenliği',
                'icon' => '⚙️',
                'order' => 4,
                'videos' => [
                    ['title' => 'Motor Tekniği 1', 'description' => 'Debriyaj kullanımı', 'duration' => '16:40', 'video_url' => 'video-url-20', 'order' => 1],
                    ['title' => 'Motor Tekniği 2', 'description' => 'Vites geçişleri', 'duration' => '14:25', 'video_url' => 'video-url-21', 'order' => 2],
                    ['title' => 'Direksyon Hakimiyeti', 'description' => 'Doğru direksiyon kullanımı', 'duration' => '17:30', 'video_url' => 'video-url-22', 'order' => 3],
                    ['title' => 'Geri Manevra', 'description' => 'Geri park ve manevra teknikleri', 'duration' => '19:15', 'video_url' => 'video-url-23', 'order' => 4],
                    ['title' => 'Paralel Park', 'description' => 'Paralel park yapma teknikleri', 'duration' => '15:50', 'video_url' => 'video-url-24', 'order' => 5],
                    ['title' => 'Kötü Hava Koşulları', 'description' => 'Yağmur ve karda sürüş', 'duration' => '20:30', 'video_url' => 'video-url-25', 'order' => 6],
                    ['title' => 'Otoyol Sürüşü', 'description' => 'Otoyolda güvenli sürüş', 'duration' => '18:20', 'video_url' => 'video-url-26', 'order' => 7],
                ],
            ],
            [
                'name' => 'Ceza ve Para Cezaları',
                'description' => 'Trafik cezaları ve para cezaları',
                'icon' => '⚖️',
                'order' => 5,
                'videos' => [
                    ['title' => 'Trafik Cezaları 1', 'description' => 'Hız cezaları ve tutarları', 'duration' => '13:15', 'video_url' => 'video-url-27', 'order' => 1],
                    ['title' => 'Trafik Cezaları 2', 'description' => 'Alkol ve uyuşturucu cezaları', 'duration' => '16:30', 'video_url' => 'video-url-28', 'order' => 2],
                    ['title' => 'Belge İşlemleri', 'description' => 'Ehliyet ve ruhsat işlemleri', 'duration' => '14:40', 'video_url' => 'video-url-29', 'order' => 3],
                    ['title' => 'Sigorta Bilgileri', 'description' => 'Zorunlu trafik sigortası', 'duration' => '11:25', 'video_url' => 'video-url-30', 'order' => 4],
                ],
            ],
            [
                'name' => 'Güvenli Sürüş',
                'description' => 'Savunma sürüşü ve güvenlik',
                'icon' => '🛡️',
                'order' => 6,
                'videos' => [
                    ['title' => 'Savunma Sürüşü', 'description' => 'Önleyici sürüş teknikleri', 'duration' => '21:10', 'video_url' => 'video-url-31', 'order' => 1],
                    ['title' => 'Emniyet Kemeri', 'description' => 'Emniyet kemeri kullanım önemi', 'duration' => '10:30', 'video_url' => 'video-url-32', 'order' => 2],
                    ['title' => 'Kör Nokta', 'description' => 'Kör nokta farkındalığı', 'duration' => '12:45', 'video_url' => 'video-url-33', 'order' => 3],
                    ['title' => 'Yorgunluk ve Sürüş', 'description' => 'Yorgun sürücü riskleri', 'duration' => '14:20', 'video_url' => 'video-url-34', 'order' => 4],
                    ['title' => 'Dikkat Dağınıklığı', 'description' => 'Telefon ve dikkat dağıtıcılar', 'duration' => '11:50', 'video_url' => 'video-url-35', 'order' => 5],
                    ['title' => 'Çocuk Güvenliği', 'description' => 'Çocuk koltuğu ve güvenlik', 'duration' => '15:40', 'video_url' => 'video-url-36', 'order' => 6],
                ],
            ],
        ];

        foreach ($courses as $courseData) {
            $videos = $courseData['videos'];
            unset($courseData['videos']);

            $course = Course::updateOrCreate(
                ['name' => $courseData['name']],
                $courseData
            );

            foreach ($videos as $videoData) {
                CourseVideo::updateOrCreate(
                    [
                        'course_id' => $course->id,
                        'title' => $videoData['title'],
                    ],
                    $videoData
                );
            }

            $this->command->info("Kurs oluşturuldu: {$course->name} ({$course->videos()->count()} video)");
        }

        // Quiz Sorularını oluştur
        $questions = [
            ['question_text' => 'Kırmızı ışıkta kavşağa girmek ne kadar para cezası gerektirir?', 'option_a' => '235 TL', 'option_b' => '401 TL', 'option_c' => '625 TL', 'option_d' => '1.010 TL', 'correct_answer' => 'b', 'topic' => 'Trafik Kuralları', 'order' => 1],
            ['question_text' => 'Yerleşim yeri içinde azami hız limiti kaç km/saat\'tir?', 'option_a' => '50 km/s', 'option_b' => '60 km/s', 'option_c' => '70 km/s', 'option_d' => '80 km/s', 'correct_answer' => 'a', 'topic' => 'Trafik Kuralları', 'order' => 2],
            ['question_text' => 'Emniyet kemeri takmamak kaç para cezası gerektirir?', 'option_a' => '108 TL', 'option_b' => '235 TL', 'option_c' => '401 TL', 'option_d' => '625 TL', 'correct_answer' => 'b', 'topic' => 'Güvenli Sürüş', 'order' => 3],
            ['question_text' => 'Aracın motor yağı ne sıklıkla kontrol edilmelidir?', 'option_a' => 'Her 5.000 km\'de', 'option_b' => 'Her 10.000 km\'de', 'option_c' => 'Her 15.000 km\'de', 'option_d' => 'Her 20.000 km\'de', 'correct_answer' => 'b', 'topic' => 'Araç Bilgisi', 'order' => 4],
            ['question_text' => 'Trafik kazasında ilk önce ne yapılmalıdır?', 'option_a' => 'Aracı hareket ettirmek', 'option_b' => 'Fotoğraf çekmek', 'option_c' => 'Yaralılara müdahale etmek', 'option_d' => 'Polis çağırmak', 'correct_answer' => 'c', 'topic' => 'İlk Yardım', 'order' => 5],
            ['question_text' => 'Kırmızı üçgen trafik işareti ne anlama gelir?', 'option_a' => 'Dur', 'option_b' => 'Yol ver', 'option_c' => 'Tehlike uyarısı', 'option_d' => 'Park yapma', 'correct_answer' => 'c', 'topic' => 'Trafik Kuralları', 'order' => 6],
            ['question_text' => 'Otoyolda en soldaki şerit ne için kullanılır?', 'option_a' => 'Yavaş araçlar için', 'option_b' => 'Ağır araçlar için', 'option_c' => 'Sollama için', 'option_d' => 'Acil durum için', 'correct_answer' => 'c', 'topic' => 'Motor ve Trafik', 'order' => 7],
            ['question_text' => 'Alkollü araç kullanmak kaç para cezası gerektirir?', 'option_a' => '1.257 TL', 'option_b' => '2.514 TL', 'option_c' => '3.771 TL', 'option_d' => '5.028 TL', 'correct_answer' => 'd', 'topic' => 'Ceza ve Para Cezaları', 'order' => 8],
            ['question_text' => 'Araç lastiklerinin dış sırtlardaki derinlik en az kaç mm olmalıdır?', 'option_a' => '1,6 mm', 'option_b' => '2,0 mm', 'option_c' => '2,5 mm', 'option_d' => '3,0 mm', 'correct_answer' => 'a', 'topic' => 'Araç Bilgisi', 'order' => 9],
            ['question_text' => 'Kör noktayı kontrol etmek için ne yapmalıyız?', 'option_a' => 'Sadece aynaya bakmak', 'option_b' => 'Omuz kontrolü yapmak', 'option_c' => 'Klakson çalmak', 'option_d' => 'Işık yakmak', 'correct_answer' => 'b', 'topic' => 'Güvenli Sürüş', 'order' => 10],
            ['question_text' => 'Acil fren yapıldığında ne yapılmalıdır?', 'option_a' => 'Direksiyonu sağa kırmak', 'option_b' => 'Direksiyonu sola kırmak', 'option_c' => 'ABS varsa pedala basmaya devam', 'option_d' => 'Fren pedalını bırakmak', 'correct_answer' => 'c', 'topic' => 'Motor ve Trafik', 'order' => 11],
            ['question_text' => 'Bilinç kaybı olan kazazedeye ne yapılmalıdır?', 'option_a' => 'Su içirmek', 'option_b' => 'Yan yatırmak', 'option_c' => 'Oturtmak', 'option_d' => 'Ayağa kaldırmak', 'correct_answer' => 'b', 'topic' => 'İlk Yardım', 'order' => 12],
            ['question_text' => 'Kavşaklarda hangi araç geçiş önceliğine sahiptir?', 'option_a' => 'Soldaki', 'option_b' => 'Sağdaki', 'option_c' => 'Hızlı olan', 'option_d' => 'Büyük olan', 'correct_answer' => 'b', 'topic' => 'Trafik Kuralları', 'order' => 13],
            ['question_text' => 'Telefon kullanarak araç kullanmak ne kadar ceza gerektirir?', 'option_a' => '235 TL', 'option_b' => '401 TL', 'option_c' => '625 TL', 'option_d' => '1.010 TL', 'correct_answer' => 'b', 'topic' => 'Ceza ve Para Cezaları', 'order' => 14],
            ['question_text' => 'Motor soğutma sıvısı hangi renktedir?', 'option_a' => 'Sarı veya yeşil', 'option_b' => 'Mavi veya kırmızı', 'option_c' => 'Şeffaf', 'option_d' => 'Kahverengi', 'correct_answer' => 'a', 'topic' => 'Araç Bilgisi', 'order' => 15],
            ['question_text' => 'Hava yastığı (airbag) ne zaman açılır?', 'option_a' => 'Her çarpışmada', 'option_b' => 'Güçlü çarpışmalarda', 'option_c' => 'Düşük hızda', 'option_d' => 'Park ederken', 'correct_answer' => 'b', 'topic' => 'Güvenli Sürüş', 'order' => 16],
            ['question_text' => 'Yağmurlu havada takip mesafesi ne kadar olmalıdır?', 'option_a' => 'Normal mesafe', 'option_b' => '2 kat fazla', 'option_c' => '3 kat fazla', 'option_d' => 'Değişmez', 'correct_answer' => 'b', 'topic' => 'Motor ve Trafik', 'order' => 17],
            ['question_text' => 'Yanık durumunda ilk yapılması gereken nedir?', 'option_a' => 'Buz koymak', 'option_b' => 'Soğuk su tutmak', 'option_c' => 'Yara pomadı sürmek', 'option_d' => 'Hiçbir şey yapmamak', 'correct_answer' => 'b', 'topic' => 'İlk Yardım', 'order' => 18],
            ['question_text' => 'Beyaz kesik çizgi ne anlama gelir?', 'option_a' => 'Geçilmez', 'option_b' => 'Geçilebilir', 'option_c' => 'Dur', 'option_d' => 'Park et', 'correct_answer' => 'b', 'topic' => 'Trafik Kuralları', 'order' => 19],
            ['question_text' => 'Ehliyet belgesi kaç yıl geçerlidir?', 'option_a' => '5 yıl', 'option_b' => '10 yıl', 'option_c' => '15 yıl', 'option_d' => 'Süresiz', 'correct_answer' => 'b', 'topic' => 'Ceza ve Para Cezaları', 'order' => 20],
        ];

        foreach ($questions as $questionData) {
            Question::updateOrCreate(
                [
                    'exam_id' => $exam->id,
                    'question_text' => $questionData['question_text'],
                ],
                $questionData
            );
        }

        $this->command->info("Toplam {$exam->questions()->count()} soru oluşturuldu.");
        $this->command->info('Frontend dataları başarıyla aktarıldı!');
    }
}
