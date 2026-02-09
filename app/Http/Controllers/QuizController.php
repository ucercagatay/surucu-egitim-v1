<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class QuizController extends Controller
{
    public function index(): Response
    {
        // Mock quiz questions - later will be replaced with database queries
        $questions = [
            [
                'id' => 'q1',
                'question' => 'Kırmızı ışıkta kavşağa girmek ne kadar para cezası gerektirir?',
                'options' => ['235 TL', '401 TL', '625 TL', '1.010 TL'],
                'correctAnswer' => 1,
                'category' => 'Trafik Kuralları',
            ],
            [
                'id' => 'q2',
                'question' => 'Yerleşim yeri içinde azami hız limiti kaç km/saat\'tir?',
                'options' => ['50 km/s', '60 km/s', '70 km/s', '80 km/s'],
                'correctAnswer' => 0,
                'category' => 'Trafik Kuralları',
            ],
            [
                'id' => 'q3',
                'question' => 'Emniyet kemeri takmamak kaç para cezası gerektirir?',
                'options' => ['108 TL', '235 TL', '401 TL', '625 TL'],
                'correctAnswer' => 1,
                'category' => 'Güvenli Sürüş',
            ],
            [
                'id' => 'q4',
                'question' => 'Aracın motor yağı ne sıklıkla kontrol edilmelidir?',
                'options' => ['Her 5.000 km\'de', 'Her 10.000 km\'de', 'Her 15.000 km\'de', 'Her 20.000 km\'de'],
                'correctAnswer' => 1,
                'category' => 'Araç Bilgisi',
            ],
            [
                'id' => 'q5',
                'question' => 'Trafik kazasında ilk önce ne yapılmalıdır?',
                'options' => ['Aracı hareket ettirmek', 'Fotoğraf çekmek', 'Yaralılara müdahale etmek', 'Polis çağırmak'],
                'correctAnswer' => 2,
                'category' => 'İlk Yardım',
            ],
            [
                'id' => 'q6',
                'question' => 'Kırmızı üçgen trafik işareti ne anlama gelir?',
                'options' => ['Dur', 'Yol ver', 'Tehlike uyarısı', 'Park yapma'],
                'correctAnswer' => 2,
                'category' => 'Trafik Kuralları',
            ],
            [
                'id' => 'q7',
                'question' => 'Otoyolda en soldaki şerit ne için kullanılır?',
                'options' => ['Yavaş araçlar için', 'Ağır araçlar için', 'Sollama için', 'Acil durum için'],
                'correctAnswer' => 2,
                'category' => 'Motor ve Trafik',
            ],
            [
                'id' => 'q8',
                'question' => 'Alkollü araç kullanmak kaç para cezası gerektirir?',
                'options' => ['1.257 TL', '2.514 TL', '3.771 TL', '5.028 TL'],
                'correctAnswer' => 3,
                'category' => 'Ceza ve Para Cezaları',
            ],
            [
                'id' => 'q9',
                'question' => 'Araç lastiklerinin dış sırtlardaki derinlik en az kaç mm olmalıdır?',
                'options' => ['1,6 mm', '2,0 mm', '2,5 mm', '3,0 mm'],
                'correctAnswer' => 0,
                'category' => 'Araç Bilgisi',
            ],
            [
                'id' => 'q10',
                'question' => 'Kör noktayı kontrol etmek için ne yapmalıyız?',
                'options' => ['Sadece aynaya bakmak', 'Omuz kontrolü yapmak', 'Klakson çalmak', 'Işık yakmak'],
                'correctAnswer' => 1,
                'category' => 'Güvenli Sürüş',
            ],
            [
                'id' => 'q11',
                'question' => 'Acil fren yapıldığında ne yapılmalıdır?',
                'options' => ['Direksiyonu sağa kırmak', 'Direksiyonu sola kırmak', 'ABS varsa pedala basmaya devam', 'Fren pedalını bırakmak'],
                'correctAnswer' => 2,
                'category' => 'Motor ve Trafik',
            ],
            [
                'id' => 'q12',
                'question' => 'Bilinç kaybı olan kazazedeye ne yapılmalıdır?',
                'options' => ['Su içirmek', 'Yan yatırmak', 'Oturtmak', 'Ayağa kaldırmak'],
                'correctAnswer' => 1,
                'category' => 'İlk Yardım',
            ],
            [
                'id' => 'q13',
                'question' => 'Kavşaklarda hangi araç geçiş önceliğine sahiptir?',
                'options' => ['Soldaki', 'Sağdaki', 'Hızlı olan', 'Büyük olan'],
                'correctAnswer' => 1,
                'category' => 'Trafik Kuralları',
            ],
            [
                'id' => 'q14',
                'question' => 'Telefon kullanarak araç kullanmak ne kadar ceza gerektirir?',
                'options' => ['235 TL', '401 TL', '625 TL', '1.010 TL'],
                'correctAnswer' => 1,
                'category' => 'Ceza ve Para Cezaları',
            ],
            [
                'id' => 'q15',
                'question' => 'Motor soğutma sıvısı hangi renktedir?',
                'options' => ['Sarı veya yeşil', 'Mavi veya kırmızı', 'Şeffaf', 'Kahverengi'],
                'correctAnswer' => 0,
                'category' => 'Araç Bilgisi',
            ],
            [
                'id' => 'q16',
                'question' => 'Hava yastığı (airbag) ne zaman açılır?',
                'options' => ['Her çarpışmada', 'Güçlü çarpışmalarda', 'Düşük hızda', 'Park ederken'],
                'correctAnswer' => 1,
                'category' => 'Güvenli Sürüş',
            ],
            [
                'id' => 'q17',
                'question' => 'Yağmurlu havada takip mesafesi ne kadar olmalıdır?',
                'options' => ['Normal mesafe', '2 kat fazla', '3 kat fazla', 'Değişmez'],
                'correctAnswer' => 1,
                'category' => 'Motor ve Trafik',
            ],
            [
                'id' => 'q18',
                'question' => 'Yanık durumunda ilk yapılması gereken nedir?',
                'options' => ['Buz koymak', 'Soğuk su tutmak', 'Yara pomadı sürmek', 'Hiçbir şey yapmamak'],
                'correctAnswer' => 1,
                'category' => 'İlk Yardım',
            ],
            [
                'id' => 'q19',
                'question' => 'Beyaz kesik çizgi ne anlama gelir?',
                'options' => ['Geçilmez', 'Geçilebilir', 'Dur', 'Park et'],
                'correctAnswer' => 1,
                'category' => 'Trafik Kuralları',
            ],
            [
                'id' => 'q20',
                'question' => 'Ehliyet belgesi kaç yıl geçerlidir?',
                'options' => ['5 yıl', '10 yıl', '15 yıl', 'Süresiz'],
                'correctAnswer' => 1,
                'category' => 'Ceza ve Para Cezaları',
            ],
        ];

        return Inertia::render('Course/Quiz', [
            'questions' => $questions,
        ]);
    }
}
