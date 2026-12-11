<?php

namespace Database\Seeders;

use App\Models\Advertisement;
use App\Models\AdvertisementView;
use App\Models\Course;
use App\Models\CourseVideo;
use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\LessonProgress;
use App\Models\Question;
use App\Models\School;
use App\Models\SmsCampaign;
use App\Models\SmsGroup;
use App\Models\SmsGroupMember;
use App\Models\SmsLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class FrontendDataSeeder extends Seeder
{
    public function run(): void
    {
        $users = $this->seedUsers();
        $this->seedSchools($users);
        $courses = $this->seedCourses();
        $exams = $this->seedExams();

        $this->seedLessonProgress($users, $courses);
        $this->seedExamResults($users, $exams);
        $this->seedAdvertisements($users);
        $this->seedSmsData($users);

        $this->command->info('Demo veri paketi hazır: kurslar, sınavlar, ilerlemeler, reklamlar ve SMS kayıtları yüklendi.');
    }

    private function seedUsers(): Collection
    {
        $users = collect([
            [
                'email' => 'admin@example.com',
                'name' => 'Sistem Yöneticisi',
                'role' => 'admin',
                'phone' => '05550000001',
                'is_sms_approved' => true,
                'membership_expires_at' => now()->addYear(),
            ],
            [
                'email' => 'student@example.com',
                'name' => 'Ayşe Demir',
                'role' => 'student',
                'phone' => '05551234567',
                'is_sms_approved' => true,
                'membership_expires_at' => now()->addDays(78),
            ],
            [
                'email' => 'mehmet.kaya@example.com',
                'name' => 'Mehmet Kaya',
                'role' => 'student',
                'phone' => '05551234568',
                'is_sms_approved' => true,
                'membership_expires_at' => now()->addDays(12),
            ],
            [
                'email' => 'zeynep.arslan@example.com',
                'name' => 'Zeynep Arslan',
                'role' => 'student',
                'phone' => '05551234569',
                'is_sms_approved' => true,
                'membership_expires_at' => now()->subDays(4),
            ],
            [
                'email' => 'can.yildiz@example.com',
                'name' => 'Can Yildiz',
                'role' => 'student',
                'phone' => '05551234570',
                'is_sms_approved' => false,
                'membership_expires_at' => now()->addDays(43),
            ],
            [
                'email' => 'selin.oz@example.com',
                'name' => 'Selin Oz',
                'role' => 'student',
                'phone' => '05551234571',
                'is_sms_approved' => true,
                'membership_expires_at' => now()->addDays(180),
            ],
            [
                'email' => 'emir.turan@example.com',
                'name' => 'Emir Turan',
                'role' => 'student',
                'phone' => '05551234572',
                'is_sms_approved' => true,
                'membership_expires_at' => now()->subDays(25),
            ],
        ])->map(function (array $userData) {
            return User::updateOrCreate(
                ['email' => $userData['email']],
                array_merge($userData, [
                    'password' => 'password',
                    'email_verified_at' => now(),
                ]),
            );
        })->keyBy('email');

        $this->command->info(sprintf('%d kullanıcı hazırlandı.', $users->count()));

        return $users;
    }

    /**
     * Two demo driving schools, each with a manager account (password: password) and some students.
     */
    private function seedSchools(Collection $users): void
    {
        $schools = [
            [
                'name' => 'Demo Sürücü Kursu',
                'city' => 'İstanbul',
                'phone' => '02120000001',
                'student_limit' => 100,
                'manager' => ['email' => 'kurs@example.com', 'name' => 'Demo Kurs Yöneticisi'],
                'students' => ['student@example.com', 'mehmet.kaya@example.com', 'zeynep.arslan@example.com'],
            ],
            [
                'name' => 'Yıldız Sürücü Kursu',
                'city' => 'Ankara',
                'phone' => '03120000002',
                'student_limit' => null,
                'manager' => ['email' => 'yildiz@example.com', 'name' => 'Yıldız Kurs Yöneticisi'],
                'students' => ['can.yildiz@example.com', 'selin.oz@example.com', 'emir.turan@example.com'],
            ],
        ];

        foreach ($schools as $data) {
            $school = School::updateOrCreate(
                ['name' => $data['name']],
                [
                    'city' => $data['city'],
                    'phone' => $data['phone'],
                    'is_active' => true,
                    'license_expires_at' => now()->addYear(),
                    'student_limit' => $data['student_limit'],
                ],
            );

            User::updateOrCreate(
                ['email' => $data['manager']['email']],
                [
                    'name' => $data['manager']['name'],
                    'role' => User::ROLE_SCHOOL_ADMIN,
                    'school_id' => $school->id,
                    'password' => 'password',
                    'email_verified_at' => now(),
                ],
            );

            User::whereIn('email', $data['students'])->update(['school_id' => $school->id]);
        }

        $users->each->refresh();

        $this->command->info(count($schools) . ' sürücü kursu hazırlandı.');
    }

    private function seedCourses(): Collection
    {
        $courseBlueprints = collect([
            [
                'name' => 'Trafik Kurallari',
                'description' => 'Levhalar, kavsak kurallari, hiz sinirlari ve guvenli yol kullanimi odakli temel egitim.',
                'icon' => '🚦',
                'order' => 1,
                'videos' => [
                    ['title' => 'Trafik Isaretleri Giris', 'description' => 'Uyari, yasaklama ve bilgi isaretlerini hizli ayirt etme teknigi.', 'duration' => '12:40', 'video_url' => 'https://example.com/videos/trafik-isaretleri-giris', 'order' => 1],
                    ['title' => 'Kavsaklarda Gecis Onceligi', 'description' => 'Kontrollu ve kontrolsuz kavsaklarda dogru karar verme.', 'duration' => '15:10', 'video_url' => 'https://example.com/videos/kavsaklarda-gecis-onceligi', 'order' => 2],
                    ['title' => 'Serit Degistirme Kurallari', 'description' => 'Ayna, sinyal ve takip mesafesi senaryolariyla serit guvenligi.', 'duration' => '11:35', 'video_url' => 'https://example.com/videos/serit-degistirme', 'order' => 3],
                    ['title' => 'Hiz Limitleri ve Radar Riskleri', 'description' => 'Sehir ici, bolunmus yol ve otoyol hiz kurallari.', 'duration' => '10:20', 'video_url' => 'https://example.com/videos/hiz-limitleri', 'order' => 4],
                    ['title' => 'Park Etme ve Duraklama', 'description' => 'Yasak alanlar ve guvenli park adimlari.', 'duration' => '09:45', 'video_url' => 'https://example.com/videos/park-etme', 'order' => 5],
                    ['title' => 'Gece Surusu Isik Kullanimi', 'description' => 'Uzun far, kisa far ve sis fari kullaniminin sahada uygulamasi.', 'duration' => '13:15', 'video_url' => 'https://example.com/videos/gece-surusu', 'order' => 6],
                ],
            ],
            [
                'name' => 'Arac Bilgisi',
                'description' => 'Motor, fren, lastik ve gunluk bakim kontrolleriyle araci tanima modulu.',
                'icon' => '🚗',
                'order' => 2,
                'videos' => [
                    ['title' => 'Kaput Alti Kontrol Rutini', 'description' => 'Surucek once 3 dakikada tamamlanacak temel kontroller.', 'duration' => '14:05', 'video_url' => 'https://example.com/videos/kaput-alti-kontrol', 'order' => 1],
                    ['title' => 'Motor Yagi ve Su Seviyesi', 'description' => 'Eksik seviyeleri dogru yorumlama ve tamamlama ipuclari.', 'duration' => '10:50', 'video_url' => 'https://example.com/videos/motor-yagi-su', 'order' => 2],
                    ['title' => 'Fren Sistemi Belirtileri', 'description' => 'Ses, titreme ve pedal davranislarindan ariza okuma.', 'duration' => '13:40', 'video_url' => 'https://example.com/videos/fren-sistemi', 'order' => 3],
                    ['title' => 'Lastik Basinci ve Dis Derinligi', 'description' => 'Mevsime gore lastik yonetimi ve guvenli asinma takibi.', 'duration' => '12:30', 'video_url' => 'https://example.com/videos/lastik-bilgisi', 'order' => 4],
                    ['title' => 'Aku ve Elektrik Sistemleri', 'description' => 'Aku zayiflama belirtileri ve pratik onlemler.', 'duration' => '11:20', 'video_url' => 'https://example.com/videos/aku-elektrik', 'order' => 5],
                    ['title' => 'Periyodik Bakim Takvimi', 'description' => 'Bakim araliklarini unutmayacak sekilde planlama.', 'duration' => '09:55', 'video_url' => 'https://example.com/videos/periyodik-bakim', 'order' => 6],
                ],
            ],
            [
                'name' => 'Ilk Yardim',
                'description' => 'Kaza aninda dogru ilk mudahale, 112 yonetimi ve temel hayat destegi egitimi.',
                'icon' => '🏥',
                'order' => 3,
                'videos' => [
                    ['title' => 'Kaza Yerinde Ilk 60 Saniye', 'description' => 'Panik yerine guvenlik cemberi kurma ve riskleri azaltma.', 'duration' => '16:15', 'video_url' => 'https://example.com/videos/ilk-60-saniye', 'order' => 1],
                    ['title' => 'Bilinc Kontrolu ve 112 Aramasi', 'description' => 'Dogru bilgi verme ve onceliklendirme pratigi.', 'duration' => '11:40', 'video_url' => 'https://example.com/videos/112-aramasi', 'order' => 2],
                    ['title' => 'Kanama Kontrolu', 'description' => 'Baski uygulama, elevasyon ve profesyonel yardima kadar surec.', 'duration' => '13:10', 'video_url' => 'https://example.com/videos/kanama-kontrolu', 'order' => 3],
                    ['title' => 'Kirik ve Cikiklara Yaklasim', 'description' => 'Yanlis mudahaleden kacinip sabitleme mantigini anlama.', 'duration' => '14:35', 'video_url' => 'https://example.com/videos/kirik-cikik', 'order' => 4],
                    ['title' => 'Temel Yasam Destegi', 'description' => 'Yetiskin CPR akisini sinav mantigina uygun ozetiyle ogrenme.', 'duration' => '18:25', 'video_url' => 'https://example.com/videos/temel-yasam-destegi', 'order' => 5],
                ],
            ],
            [
                'name' => 'Motor ve Trafik',
                'description' => 'Arac hakimiyeti, manevra, debriyaj-vites uyumu ve yol okuma becerileri.',
                'icon' => '⚙️',
                'order' => 4,
                'videos' => [
                    ['title' => 'Kalkis ve Debriyaj Dengesi', 'description' => 'Stop ettirmeden kontrollu kalkis aliskanligi.', 'duration' => '12:55', 'video_url' => 'https://example.com/videos/kalkis-debriyaj', 'order' => 1],
                    ['title' => 'Vites Gecis Zamanlamasi', 'description' => 'Devir, ses ve yol kosuluna gore dogru vites secimi.', 'duration' => '10:45', 'video_url' => 'https://example.com/videos/vites-gecis', 'order' => 2],
                    ['title' => 'Direksiyon Hakimiyeti', 'description' => 'Ellerin pozisyonu, akici donus ve toparlama pratigi.', 'duration' => '15:25', 'video_url' => 'https://example.com/videos/direksiyon-hakimiyeti', 'order' => 3],
                    ['title' => 'Geri Manevra ve Aynalar', 'description' => 'Geri gelirken sabit hiz ve ayna takibi disiplini.', 'duration' => '13:35', 'video_url' => 'https://example.com/videos/geri-manevra', 'order' => 4],
                    ['title' => 'Paralel Park Simulasyonu', 'description' => 'Sinavda sik gorulen iki hamlelik park teknigi.', 'duration' => '11:15', 'video_url' => 'https://example.com/videos/paralel-park', 'order' => 5],
                    ['title' => 'Otoyol ve Uzun Yol Disiplini', 'description' => 'Takip mesafesi, sollama ve serit terk etme kurallari.', 'duration' => '14:50', 'video_url' => 'https://example.com/videos/otoyol-surusu', 'order' => 6],
                ],
            ],
            [
                'name' => 'Ceza ve Para Cezalari',
                'description' => 'Guncel trafik ihlalleri, yaptirimlar ve surucu sorumluluklari.',
                'icon' => '⚖️',
                'order' => 5,
                'videos' => [
                    ['title' => 'Hiz ve Kirmizi Isik Ihlalleri', 'description' => 'En cok yapilan ihlaller ve olasi yaptirimlar.', 'duration' => '09:30', 'video_url' => 'https://example.com/videos/hiz-kirmizi-isik', 'order' => 1],
                    ['title' => 'Telefon ve Dikkat Daginikligi Cezalari', 'description' => 'Arac ici davranislarin hukuki sonucu.', 'duration' => '08:55', 'video_url' => 'https://example.com/videos/telefon-cezasi', 'order' => 2],
                    ['title' => 'Alkollu Arac Kullanma Sonuclari', 'description' => 'Para cezasi, puan ve belge etkileri.', 'duration' => '12:05', 'video_url' => 'https://example.com/videos/alkollu-arac', 'order' => 3],
                    ['title' => 'Belge ve Sigorta Zorunluluklari', 'description' => 'Ruhsat, ehliyet ve sigorta evrak kontrol listesi.', 'duration' => '10:10', 'video_url' => 'https://example.com/videos/belge-sigorta', 'order' => 4],
                ],
            ],
            [
                'name' => 'Guvenli Surus',
                'description' => 'Savunmaci surus, yorgunluk yonetimi ve yolcu guvenligi odakli ileri farkindalik modulu.',
                'icon' => '🛡️',
                'order' => 6,
                'videos' => [
                    ['title' => 'Savunmaci Suruse Giris', 'description' => 'Riskleri onceden okuyarak kaza olasiligini azaltma.', 'duration' => '13:45', 'video_url' => 'https://example.com/videos/savunmaci-surus', 'order' => 1],
                    ['title' => 'Kemer ve Cocuk Koltugu Disiplini', 'description' => 'Surucunun yolcu guvenligindeki sorumlulugu.', 'duration' => '09:40', 'video_url' => 'https://example.com/videos/kemer-cocuk-koltugu', 'order' => 2],
                    ['title' => 'Kor Nokta ve Ayna Ayari', 'description' => 'Kor nokta riskini minimuma indirecek ayna duzeni.', 'duration' => '10:50', 'video_url' => 'https://example.com/videos/kor-nokta', 'order' => 3],
                    ['title' => 'Yorgunluk ve Dikkat Kaybi', 'description' => 'Uzun yolda hata zincirini erken fark etme.', 'duration' => '11:55', 'video_url' => 'https://example.com/videos/yorgunluk-surus', 'order' => 4],
                    ['title' => 'Yagmur, Sis ve Kaygan Zemin', 'description' => 'Hava kosullarina gore hiz ve mesafe revizesi.', 'duration' => '12:25', 'video_url' => 'https://example.com/videos/kotu-hava', 'order' => 5],
                ],
            ],
        ]);

        $courses = $courseBlueprints->map(function (array $courseData) {
            $videos = collect($courseData['videos']);
            unset($courseData['videos']);

            $course = Course::updateOrCreate(
                ['name' => $courseData['name']],
                array_merge($courseData, ['is_active' => true]),
            );

            $videos->each(function (array $videoData) use ($course) {
                CourseVideo::updateOrCreate(
                    [
                        'course_id' => $course->id,
                        'title' => $videoData['title'],
                    ],
                    $videoData,
                );
            });

            return $course->fresh('videos');
        })->keyBy('name');

        $this->command->info(sprintf('%d kurs ve %d video hazirlandi.', $courses->count(), CourseVideo::count()));

        return $courses;
    }

    private function seedExams(): Collection
    {
        $examBlueprints = [
            [
                'title' => 'Genel Deneme Sinavi',
                'description' => 'Tum konu basliklarini kapsayan dengeli bir deneme sinavi.',
                'time_limit' => 35,
                'question_limit' => null,
                'passing_score' => 70,
                'questions' => [
                    ['question_text' => 'Yerlesim yeri icinde otomobiller icin genel hiz siniri kac km/saattir?', 'option_a' => '30', 'option_b' => '50', 'option_c' => '70', 'option_d' => '90', 'correct_answer' => 'b', 'topic' => 'Trafik Kurallari', 'order' => 1],
                    ['question_text' => 'Kavsakta gecis ustunlugu sag koldan gelen arac icin gecerlidir ifadesi hangi durumda esastir?', 'option_a' => 'Isikli kavsakta', 'option_b' => 'Polis yonetimindeki kavsakta', 'option_c' => 'Kontrolsuz kavsakta', 'option_d' => 'Otoyol cikisinda', 'correct_answer' => 'c', 'topic' => 'Trafik Kurallari', 'order' => 2],
                    ['question_text' => 'Motor yagi seviyesi ne zaman kontrol edilmelidir?', 'option_a' => 'Motor sicakken ve egimli zeminde', 'option_b' => 'Motor sogukken ve duz zeminde', 'option_c' => 'Arac hareket halindeyken', 'option_d' => 'Sadece bakimda', 'correct_answer' => 'b', 'topic' => 'Arac Bilgisi', 'order' => 3],
                    ['question_text' => 'Kazazedede ciddi kanama varsa ilk uygulanacak yontem hangisidir?', 'option_a' => 'Su icirmek', 'option_b' => 'Yuzunu yikamak', 'option_c' => 'Dogrudan baski uygulamak', 'option_d' => 'Yurutmeye calismak', 'correct_answer' => 'c', 'topic' => 'Ilk Yardim', 'order' => 4],
                    ['question_text' => 'ABS bulunan araclarda ani frenlemede surucu ne yapmalidir?', 'option_a' => 'Freni pompala', 'option_b' => 'Pedaldan ayagini cek', 'option_c' => 'Frene guclu basmaya devam et', 'option_d' => 'Vitesi bosa al', 'correct_answer' => 'c', 'topic' => 'Motor ve Trafik', 'order' => 5],
                    ['question_text' => 'Seyir halindeyken telefonla konusma davranisinin en dogru tanimi hangisidir?', 'option_a' => 'Sadece sehir disinda yasaktir', 'option_b' => 'Dikkat dagitici ve ceza gerektiren davranistir', 'option_c' => 'Kisa sureli ise serbesttir', 'option_d' => 'Kulaklikla tamamen serbesttir', 'correct_answer' => 'b', 'topic' => 'Ceza ve Para Cezalari', 'order' => 6],
                    ['question_text' => 'Yagmurlu havada takip mesafesi nasil ayarlanmalidir?', 'option_a' => 'Ayni kalmali', 'option_b' => 'Azaltilmali', 'option_c' => 'Artirilmalidir', 'option_d' => 'Onemli degildir', 'correct_answer' => 'c', 'topic' => 'Guvenli Surus', 'order' => 7],
                    ['question_text' => 'Kirmizi ucgen bicimindeki trafik levhalari genel olarak neyi bildirir?', 'option_a' => 'Yasaklama', 'option_b' => 'Tehlike ve uyari', 'option_c' => 'Bilgi', 'option_d' => 'Mecburi yon', 'correct_answer' => 'b', 'topic' => 'Trafik Kurallari', 'order' => 8],
                    ['question_text' => 'Lastik dis derinligi yetersizse en belirgin risk hangisidir?', 'option_a' => 'Yakıt tuketiminin azalmasi', 'option_b' => 'Fren mesafesinin kisalmasi', 'option_c' => 'Yol tutusun zayiflamasi', 'option_d' => 'Motorun daha sessiz calismasi', 'correct_answer' => 'c', 'topic' => 'Arac Bilgisi', 'order' => 9],
                    ['question_text' => 'Bilinci kapali ama solunumu olan kazazede hangi pozisyonda tutulmalidir?', 'option_a' => 'Yuzustu', 'option_b' => 'Sirtustu', 'option_c' => 'Koma pozisyonunda yan', 'option_d' => 'Ayakta', 'correct_answer' => 'c', 'topic' => 'Ilk Yardim', 'order' => 10],
                    ['question_text' => 'Paralel park sirasinda en kritik nokta hangisidir?', 'option_a' => 'Dortluyu hic yakmamak', 'option_b' => 'Yavas ve kontrollu manevra yapmak', 'option_c' => 'Aynalara bakmamak', 'option_d' => 'Hizi yuksek tutmak', 'correct_answer' => 'b', 'topic' => 'Motor ve Trafik', 'order' => 11],
                    ['question_text' => 'Emniyet kemeri ile ilgili en dogru ifade hangisidir?', 'option_a' => 'Sadece uzun yolda takilir', 'option_b' => 'Arka koltukta gerekmez', 'option_c' => 'Tum yolcular icin temel guvenlik ekipmanidir', 'option_d' => 'Dusuk hizda gerekli degildir', 'correct_answer' => 'c', 'topic' => 'Guvenli Surus', 'order' => 12],
                ],
            ],
            [
                'title' => 'Trafik ve Isaretler Hizi',
                'description' => 'Levha, kavsak ve serit disiplinine odaklanan hizli tekrar sinavi.',
                'time_limit' => 20,
                'question_limit' => 8,
                'passing_score' => 75,
                'questions' => [
                    ['question_text' => 'Kesik yol cizgisi hangi durumda kullaniciya imkan verir?', 'option_a' => 'Serit degistirmeye', 'option_b' => 'Durmaya', 'option_c' => 'Geri gitmeye', 'option_d' => 'Far kapatmaya', 'correct_answer' => 'a', 'topic' => 'Trafik Kurallari', 'order' => 1],
                    ['question_text' => 'Dur levhasi olan noktada surucu ne yapmalidir?', 'option_a' => 'Yavaslayip gecer', 'option_b' => 'Tam durup kontrol eder', 'option_c' => 'Kornaya basar', 'option_d' => 'Sadece gece durur', 'correct_answer' => 'b', 'topic' => 'Trafik Kurallari', 'order' => 2],
                    ['question_text' => 'Sollama hangi seritten yapilir?', 'option_a' => 'Sag seritten', 'option_b' => 'En sag banketten', 'option_c' => 'Sol seritten', 'option_d' => 'Acil durus seridinden', 'correct_answer' => 'c', 'topic' => 'Trafik Kurallari', 'order' => 3],
                    ['question_text' => 'Kavsaga yaklasirken sari isik yanarsa temel hedef nedir?', 'option_a' => 'Hizlanip gecmek', 'option_b' => 'Guvenliyse durmaya hazirlanmak', 'option_c' => 'Selektor yapmak', 'option_d' => 'Geri vitese takmak', 'correct_answer' => 'b', 'topic' => 'Trafik Kurallari', 'order' => 4],
                    ['question_text' => 'Okul gecidine yaklasirken hangisi dogrudur?', 'option_a' => 'Hizi artirmak', 'option_b' => 'Dikkati artirip hazir olmak', 'option_c' => 'Sadece klakson calmak', 'option_d' => 'Araci saga cekmek', 'correct_answer' => 'b', 'topic' => 'Trafik Kurallari', 'order' => 5],
                    ['question_text' => 'Daralan yol uyarisi neyi anlatir?', 'option_a' => 'Yol calismasi bittigini', 'option_b' => 'Ileride yol genisleyecegini', 'option_c' => 'Ileride yolun daralacagini', 'option_d' => 'Yalniz motosiklet girisini', 'correct_answer' => 'c', 'topic' => 'Trafik Kurallari', 'order' => 6],
                    ['question_text' => 'Donel kavsaga girerken temel kural nedir?', 'option_a' => 'Icerdekine yol verilmez', 'option_b' => 'Kavsak icindeki araca yol verilir', 'option_c' => 'Her zaman soldan girilir', 'option_d' => 'Dortluler yakilir', 'correct_answer' => 'b', 'topic' => 'Trafik Kurallari', 'order' => 7],
                    ['question_text' => 'Yaya gecidinde yol hakki kime aittir?', 'option_a' => 'Hizli araca', 'option_b' => 'Otobuse', 'option_c' => 'Yayaya', 'option_d' => 'Motosiklete', 'correct_answer' => 'c', 'topic' => 'Trafik Kurallari', 'order' => 8],
                ],
            ],
            [
                'title' => 'Ilk Yardim ve Guvenli Surus Karmasi',
                'description' => 'Kaza yonetimi ile savunmaci surus mantigini birlestiren karisik sinav.',
                'time_limit' => 25,
                'question_limit' => 10,
                'passing_score' => 70,
                'questions' => [
                    ['question_text' => 'Yolculuk oncesi yorgun hissediliyorsa en guvenli secenek hangisidir?', 'option_a' => 'Kahve icip devam etmek', 'option_b' => 'Yola cikisi ertelemek veya mola plani yapmak', 'option_c' => 'Muzik sesini acmak', 'option_d' => 'Cam acmak yeterlidir', 'correct_answer' => 'b', 'topic' => 'Guvenli Surus', 'order' => 1],
                    ['question_text' => 'Yanlis ilkyardim uygulamasi hangisidir?', 'option_a' => 'Kanamaya baski uygulamak', 'option_b' => 'Bilincsiz kisiye su icirmek', 'option_c' => '112yi aramak', 'option_d' => 'Cevre guvenligini saglamak', 'correct_answer' => 'b', 'topic' => 'Ilk Yardim', 'order' => 2],
                    ['question_text' => 'Kor nokta kontrolu nasil tamamlanir?', 'option_a' => 'Sadece dikiz aynasi ile', 'option_b' => 'Omuz kontrolu ile', 'option_c' => 'Korna ile', 'option_d' => 'Far acarak', 'correct_answer' => 'b', 'topic' => 'Guvenli Surus', 'order' => 3],
                    ['question_text' => 'Supheli omurga travmasinda ne yapilmalidir?', 'option_a' => 'Kazazedeyi oturtmak', 'option_b' => 'Boynunu gereksiz hareket ettirmemek', 'option_c' => 'Ayaga kaldirmak', 'option_d' => 'Yurumesini istemek', 'correct_answer' => 'b', 'topic' => 'Ilk Yardim', 'order' => 4],
                    ['question_text' => 'Kaygan zeminde frenleme nasil olmalidir?', 'option_a' => 'Ani ve sert', 'option_b' => 'Kontrollu ve erken', 'option_c' => 'Sadece el freniyle', 'option_d' => 'Vitesi bosa alip', 'correct_answer' => 'b', 'topic' => 'Guvenli Surus', 'order' => 5],
                    ['question_text' => 'Solunumu olmayan kazazedede temel hayat destegi hangi amaca yoneliktir?', 'option_a' => 'Susuzlugu gidermek', 'option_b' => 'Dolasim ve solunumu desteklemek', 'option_c' => 'Agrisini azaltmak', 'option_d' => 'Uyutmak', 'correct_answer' => 'b', 'topic' => 'Ilk Yardim', 'order' => 6],
                    ['question_text' => 'Arac ici cocuk guvenligi icin hangisi dogrudur?', 'option_a' => 'Yetiskin kemeri yeterlidir', 'option_b' => 'Yasa ve boya uygun cocuk koltugu kullanilmalidir', 'option_c' => 'Kucakta tasimak daha guvenlidir', 'option_d' => 'Arka koltukta sabitleme gerekmez', 'correct_answer' => 'b', 'topic' => 'Guvenli Surus', 'order' => 7],
                    ['question_text' => 'Yaniga ilk mudahalede ne yapilmalidir?', 'option_a' => 'Dis macunu surmek', 'option_b' => 'Temiz ve soguk su ile sogutmak', 'option_c' => 'Kopurtmek', 'option_d' => 'Pamuk kapatmak', 'correct_answer' => 'b', 'topic' => 'Ilk Yardim', 'order' => 8],
                    ['question_text' => 'Guvenli surus yaklasiminda en onemli davranis hangisidir?', 'option_a' => 'Digerlerinin hatasini hesaba katmamak', 'option_b' => 'Yolu ve riskleri onceden okumak', 'option_c' => 'Hep hizli gitmek', 'option_d' => 'Korna ile uyarmak', 'correct_answer' => 'b', 'topic' => 'Guvenli Surus', 'order' => 9],
                    ['question_text' => 'Kazadan sonra arac yangin riski varsa ilk is hangisidir?', 'option_a' => 'Aracin fotograflarini cekmek', 'option_b' => 'Cevre guvenligi ve insanlarin uzaklastirilmasi', 'option_c' => 'Muzigi kapatmak', 'option_d' => 'Cam silmek', 'correct_answer' => 'b', 'topic' => 'Ilk Yardim', 'order' => 10],
                ],
            ],
        ];

        $exams = collect($examBlueprints)->map(function (array $examData) {
            $questions = collect($examData['questions']);
            unset($examData['questions']);

            $exam = Exam::updateOrCreate(
                ['title' => $examData['title']],
                $examData,
            );

            $questions->each(function (array $questionData) use ($exam) {
                Question::updateOrCreate(
                    [
                        'exam_id' => $exam->id,
                        'order' => $questionData['order'],
                    ],
                    $questionData,
                );
            });

            return $exam->fresh('questions');
        })->keyBy('title');

        $this->command->info(sprintf('%d sinav ve %d soru hazirlandi.', $exams->count(), Question::count()));

        return $exams;
    }

    private function seedLessonProgress(Collection $users, Collection $courses): void
    {
        $progressMap = [
            'student@example.com' => [
                'Trafik Kurallari' => 4,
                'Arac Bilgisi' => 3,
                'Ilk Yardim' => 2,
            ],
            'mehmet.kaya@example.com' => [
                'Trafik Kurallari' => 6,
                'Motor ve Trafik' => 4,
                'Guvenli Surus' => 3,
            ],
            'zeynep.arslan@example.com' => [
                'Ceza ve Para Cezalari' => 2,
                'Ilk Yardim' => 1,
            ],
            'can.yildiz@example.com' => [
                'Arac Bilgisi' => 2,
            ],
            'selin.oz@example.com' => [
                'Trafik Kurallari' => 6,
                'Arac Bilgisi' => 6,
                'Ilk Yardim' => 5,
                'Motor ve Trafik' => 6,
                'Ceza ve Para Cezalari' => 4,
                'Guvenli Surus' => 5,
            ],
            'emir.turan@example.com' => [
                'Guvenli Surus' => 1,
                'Motor ve Trafik' => 2,
            ],
        ];

        foreach ($progressMap as $email => $courseCompletions) {
            $user = $users->get($email);

            if (!$user) {
                continue;
            }

            foreach ($courseCompletions as $courseName => $completedCount) {
                $course = $courses->get($courseName);

                if (!$course) {
                    continue;
                }

                $course->videos->take($completedCount)->values()->each(function (CourseVideo $video, int $index) use ($user) {
                    LessonProgress::updateOrCreate(
                        [
                            'user_id' => $user->id,
                            'course_video_id' => $video->id,
                        ],
                        [
                            'completed_at' => now()->subDays($index + 1),
                        ],
                    );
                });
            }
        }

        $this->command->info(sprintf('%d ders ilerleme kaydi guncellendi.', LessonProgress::count()));
    }

    private function seedExamResults(Collection $users, Collection $exams): void
    {
        $resultBlueprints = [
            ['email' => 'student@example.com', 'exam' => 'Genel Deneme Sinavi', 'score' => 83, 'correct' => 10, 'incorrect' => 2, 'total' => 12, 'time_spent_seconds' => 1280, 'completed_at' => now()->subDays(2)->setTime(20, 15)],
            ['email' => 'student@example.com', 'exam' => 'Trafik ve Isaretler Hizi', 'score' => 75, 'correct' => 6, 'incorrect' => 2, 'total' => 8, 'time_spent_seconds' => 812, 'completed_at' => now()->subDays(5)->setTime(19, 40)],
            ['email' => 'mehmet.kaya@example.com', 'exam' => 'Genel Deneme Sinavi', 'score' => 92, 'correct' => 11, 'incorrect' => 1, 'total' => 12, 'time_spent_seconds' => 1194, 'completed_at' => now()->subDay()->setTime(21, 5)],
            ['email' => 'mehmet.kaya@example.com', 'exam' => 'Ilk Yardim ve Guvenli Surus Karmasi', 'score' => 80, 'correct' => 8, 'incorrect' => 2, 'total' => 10, 'time_spent_seconds' => 940, 'completed_at' => now()->subDays(7)->setTime(18, 55)],
            ['email' => 'zeynep.arslan@example.com', 'exam' => 'Trafik ve Isaretler Hizi', 'score' => 50, 'correct' => 4, 'incorrect' => 4, 'total' => 8, 'time_spent_seconds' => 1060, 'completed_at' => now()->subDays(10)->setTime(17, 20)],
            ['email' => 'can.yildiz@example.com', 'exam' => 'Genel Deneme Sinavi', 'score' => 58, 'correct' => 7, 'incorrect' => 5, 'total' => 12, 'time_spent_seconds' => 1540, 'completed_at' => now()->subDays(4)->setTime(22, 0)],
            ['email' => 'selin.oz@example.com', 'exam' => 'Ilk Yardim ve Guvenli Surus Karmasi', 'score' => 100, 'correct' => 10, 'incorrect' => 0, 'total' => 10, 'time_spent_seconds' => 730, 'completed_at' => now()->subHours(18)],
            ['email' => 'emir.turan@example.com', 'exam' => 'Genel Deneme Sinavi', 'score' => 41, 'correct' => 5, 'incorrect' => 7, 'total' => 12, 'time_spent_seconds' => 1685, 'completed_at' => now()->subDays(14)->setTime(16, 45)],
        ];

        foreach ($resultBlueprints as $resultData) {
            $user = $users->get($resultData['email']);
            $exam = $exams->get($resultData['exam']);

            if (!$user || !$exam) {
                continue;
            }

            ExamResult::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'exam_id' => $exam->id,
                    'completed_at' => $resultData['completed_at'],
                ],
                [
                    'score' => $resultData['score'],
                    'correct_count' => $resultData['correct'],
                    'incorrect_count' => $resultData['incorrect'],
                    'total_questions' => $resultData['total'],
                    'time_spent_seconds' => $resultData['time_spent_seconds'],
                    'status' => $resultData['score'] >= $exam->passing_score ? 'passed' : 'failed',
                ],
            );
        }

        $this->command->info(sprintf('%d sinav sonucu kaydi hazirlandi.', ExamResult::count()));
    }

    private function seedAdvertisements(Collection $users): void
    {
        $ads = collect([
            [
                'title' => 'Yaz Donemi Hizlandirilmis Direksiyon Programi',
                'content' => '<p>Direksiyon derslerini hafta ici aksam veya hafta sonu yogun bloklarla tamamlama firsati.</p><ul><li>Sinav odakli park calismasi</li><li>Birebir egitmen takibi</li><li>Kontenjan sinirli</li></ul>',
                'link' => 'https://example.com/yaz-programi',
                'is_active' => true,
                'starts_at' => now()->subDays(3),
                'ends_at' => now()->addDays(21),
            ],
            [
                'title' => 'Ilk Yardim Tekrar Kampi',
                'content' => '<p>Sinavdan once 90 dakikalik tekrar oturumu ile zorlandigin konulari toparla.</p>',
                'link' => 'https://example.com/ilk-yardim-kampi',
                'is_active' => true,
                'starts_at' => now()->subDay(),
                'ends_at' => now()->addDays(14),
            ],
            [
                'title' => 'Arkadasini Getir Indirimi',
                'content' => '<p>Yeni kayit getiren ogrencilere ek direksiyon dersi hediyesi.</p>',
                'link' => 'https://example.com/arkadasini-getir',
                'is_active' => false,
                'starts_at' => now()->subDays(20),
                'ends_at' => now()->subDays(2),
            ],
        ])->map(fn (array $adData) => Advertisement::updateOrCreate(
            ['title' => $adData['title']],
            $adData,
        ));

        $visibleStudents = $users->filter(fn (User $user) => $user->role === 'student')->values();

        $ads->take(2)->each(function (Advertisement $advertisement, int $adIndex) use ($visibleStudents) {
            $visibleStudents->take(4 + $adIndex)->each(function (User $user, int $userIndex) use ($advertisement, $adIndex) {
                AdvertisementView::updateOrCreate(
                    [
                        'advertisement_id' => $advertisement->id,
                        'user_id' => $user->id,
                    ],
                    [
                        'viewed_at' => now()->subDays($adIndex)->subHours($userIndex + 2),
                    ],
                );
            });
        });

        $this->command->info(sprintf('%d reklam ve %d goruntulenme kaydi olusturuldu.', Advertisement::count(), AdvertisementView::count()));
    }

    private function seedSmsData(Collection $users): void
    {
        $groups = collect([
            [
                'title' => 'Sinav Haftasi Grubu',
                'members' => [
                    ['name' => 'Ayse Demir', 'phone' => '05551234567'],
                    ['name' => 'Mehmet Kaya', 'phone' => '05551234568'],
                    ['name' => 'Selin Oz', 'phone' => '05551234571'],
                ],
            ],
            [
                'title' => 'Uyelik Takip Grubu',
                'members' => [
                    ['name' => 'Zeynep Arslan', 'phone' => '05551234569'],
                    ['name' => 'Can Yildiz', 'phone' => '05551234570'],
                    ['name' => 'Emir Turan', 'phone' => '05551234572'],
                ],
            ],
        ])->map(function (array $groupData) {
            $members = collect($groupData['members']);
            unset($groupData['members']);

            $group = SmsGroup::updateOrCreate(
                ['title' => $groupData['title']],
                $groupData,
            );

            $members->each(function (array $memberData) use ($group) {
                SmsGroupMember::updateOrCreate(
                    [
                        'sms_group_id' => $group->id,
                        'phone' => $memberData['phone'],
                    ],
                    $memberData,
                );
            });

            return $group->fresh('members');
        })->keyBy('title');

        $campaigns = collect([
            [
                'title' => 'Cumartesi Sinav Hatirlatmasi',
                'message' => 'Cumartesi 10:00 deneme sinavi icin 15 dakika once salonda olun. Basarilar.',
                'target_audience' => 'all_students',
                'status' => 'completed',
                'total_count' => 6,
                'success_count' => 5,
                'failed_count' => 1,
                'sent_at' => now()->subDays(1)->setTime(18, 0),
            ],
            [
                'title' => 'Uyelik Yenileme Bilgilendirmesi',
                'message' => 'Uyeligi biten veya bitmek uzere olan ogrenciler icin yenileme gorusmeleri basladi.',
                'target_audience' => 'custom_list',
                'sms_group_id' => $groups->get('Uyelik Takip Grubu')?->id,
                'status' => 'completed',
                'total_count' => 3,
                'success_count' => 3,
                'failed_count' => 0,
                'sent_at' => now()->subDays(3)->setTime(14, 30),
            ],
            [
                'title' => 'Aksam Dersi Duyurusu',
                'message' => 'Bugun 19:30 direksiyon tekrar dersi icin ek kontenjan acildi.',
                'target_audience' => 'all_students',
                'status' => 'pending',
                'total_count' => 0,
                'success_count' => 0,
                'failed_count' => 0,
                'sent_at' => null,
            ],
        ])->map(fn (array $campaignData) => SmsCampaign::updateOrCreate(
            ['title' => $campaignData['title']],
            $campaignData,
        ))->keyBy('title');

        $logBlueprints = [
            ['campaign' => 'Cumartesi Sinav Hatirlatmasi', 'email' => 'student@example.com', 'phone' => '05551234567', 'status' => 'success', 'error' => null],
            ['campaign' => 'Cumartesi Sinav Hatirlatmasi', 'email' => 'mehmet.kaya@example.com', 'phone' => '05551234568', 'status' => 'success', 'error' => null],
            ['campaign' => 'Cumartesi Sinav Hatirlatmasi', 'email' => 'zeynep.arslan@example.com', 'phone' => '05551234569', 'status' => 'failed', 'error' => 'Operator zaman asimi'],
            ['campaign' => 'Cumartesi Sinav Hatirlatmasi', 'email' => 'can.yildiz@example.com', 'phone' => '05551234570', 'status' => 'success', 'error' => null],
            ['campaign' => 'Cumartesi Sinav Hatirlatmasi', 'email' => 'selin.oz@example.com', 'phone' => '05551234571', 'status' => 'success', 'error' => null],
            ['campaign' => 'Cumartesi Sinav Hatirlatmasi', 'email' => 'emir.turan@example.com', 'phone' => '05551234572', 'status' => 'success', 'error' => null],
            ['campaign' => 'Uyelik Yenileme Bilgilendirmesi', 'email' => 'zeynep.arslan@example.com', 'phone' => '05551234569', 'status' => 'success', 'error' => null],
            ['campaign' => 'Uyelik Yenileme Bilgilendirmesi', 'email' => 'can.yildiz@example.com', 'phone' => '05551234570', 'status' => 'success', 'error' => null],
            ['campaign' => 'Uyelik Yenileme Bilgilendirmesi', 'email' => 'emir.turan@example.com', 'phone' => '05551234572', 'status' => 'success', 'error' => null],
        ];

        foreach ($logBlueprints as $logData) {
            $campaign = $campaigns->get($logData['campaign']);
            $user = $users->get($logData['email']);

            if (!$campaign) {
                continue;
            }

            SmsLog::updateOrCreate(
                [
                    'campaign_id' => $campaign->id,
                    'phone_number' => $logData['phone'],
                ],
                [
                    'user_id' => $user?->id,
                    'status' => $logData['status'],
                    'error_message' => $logData['error'],
                ],
            );
        }

        $this->command->info(sprintf('%d SMS grubu, %d kampanya ve %d log kaydi hazirlandi.', SmsGroup::count(), SmsCampaign::count(), SmsLog::count()));
    }
}
