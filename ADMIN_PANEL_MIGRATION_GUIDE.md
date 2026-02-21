# Admin Panelden Migration Çalıştırma Rehberi

## 📋 Adım Adım Görsel Rehber

### 1️⃣ Admin Paneline Giriş

1. Tarayıcınızda şu adrese gidin:
   ```
   https://your-domain.com/admin
   ```
   veya local'de:
   ```
   http://localhost:8000/admin
   ```

2. **Admin kullanıcısı ile giriş yapın**
   - Email: `admin@example.com`
   - Şifre: `password` (veya kendi şifreniz)

---

### 2️⃣ Kullanıcılar Sayfasına Git

1. Sol menüden **"Kullanıcılar"** (Users) menüsüne tıklayın
   - İkon: 👥 (users icon)
   - Veya direkt URL: `/admin/users`

---

### 3️⃣ Veritabanı İşlemleri Butonunu Bul

1. Sayfanın **sağ üst köşesine** bakın
2. **"Veritabanı İşlemleri"** (Database Operations) butonunu göreceksiniz
   - İkon: ⚙️ (cog/gear icon)
   - Buton rengi: Mavi/Gri

---

### 4️⃣ Migration Çalıştır Seçeneğini Seç

1. **"Veritabanı İşlemleri"** butonuna tıklayın
2. Açılan menüde iki seçenek görünecek:
   - 🔄 **"Migration Çalıştır"** (Run Migrations)
   - 📥 **"Frontend Verilerini Yükle"** (Load Frontend Data)

3. **"Migration Çalıştır"** seçeneğine tıklayın

---

### 5️⃣ Onay Modalı

1. Bir **onay penceresi** açılacak:
   - **Başlık**: "Migration Çalıştır"
   - **Açıklama**: "Tüm bekleyen migration'lar çalıştırılacaktır. Bu işlem veritabanı yapısını güncelleyecektir. Devam etmek istiyor musunuz?"
   - **Butonlar**:
     - ❌ İptal (Cancel)
     - ✅ Evet, Çalıştır (Yes, Run)

2. **"Evet, Çalıştır"** butonuna tıklayın

---

### 6️⃣ Sonuç Bildirimi

1. Migration çalıştırıldıktan sonra **bildirim** gösterilir:

   **✅ Başarılı:**
   - Yeşil bildirim
   - "Başarılı!" başlığı
   - "Migration'lar başarıyla çalıştırıldı." mesajı

   **❌ Hata:**
   - Kırmızı bildirim
   - "Hata!" başlığı
   - Hata mesajı detayları

---

## 🎯 Hızlı Erişim Yolu

```
/admin → Kullanıcılar → Sağ Üst Köşe → "Veritabanı İşlemleri" → "Migration Çalıştır" → Onay
```

---

## 📸 Ekran Görüntüsü Açıklaması

```
┌─────────────────────────────────────────────────────────┐
│  [Logo]  Sürücü Kursu Paneli          [Kullanıcı] [⚙️] │
├─────────────────────────────────────────────────────────┤
│                                                         │
│  Sol Menü:                    │  Kullanıcılar Sayfası  │
│  ├─ 📊 Dashboard              │                        │
│  ├─ 👥 Kullanıcılar  ← BURASI │  [Veritabanı İşlemleri]│
│  ├─ 📚 Kurslar                │  [Yeni Kullanıcı]      │
│  ├─ 📝 Sınavlar               │                        │
│  └─ ...                       │  ┌─────────────────┐  │
│                                │  │ Migration Çalıştır│ │
│                                │  │ Frontend Verileri │ │
│                                │  └─────────────────┘  │
└─────────────────────────────────────────────────────────┘
```

---

## ⚠️ Önemli Notlar

1. **Sadece Admin Kullanıcıları** bu butonu görebilir
2. **Onay gerektirir** - yanlışlıkla tıklamayı önler
3. **Hata durumunda** bildirimde detaylı mesaj gösterilir
4. **Migration'lar sırayla çalışır** - önceki migration'lar atlanır

---

## 🔍 Sorun Giderme

### Buton Görünmüyor?
- ✅ Admin kullanıcısı ile giriş yaptığınızdan emin olun
- ✅ `/admin/users` sayfasında olduğunuzu kontrol edin
- ✅ Sayfayı yenileyin (F5)

### Migration Çalışmıyor?
- ✅ Hata mesajını okuyun (bildirimde gösterilir)
- ✅ Log dosyasını kontrol edin: `storage/logs/laravel.log`
- ✅ Veritabanı bağlantısını kontrol edin

### Hangi Migration'lar Çalışacak?
- ✅ Sadece **çalışmamış** migration'lar çalışır
- ✅ `migrations` tablosunda kayıtlı olanlar atlanır
- ✅ Yeni eklenen migration dosyaları otomatik bulunur

---

## 💡 İpuçları

1. **İlk Deploy Sonrası**: Build sırasında otomatik çalışır, genelde manuel çalıştırmaya gerek yok
2. **Yeni Migration Eklendi**: Deploy sonrası admin panelden kontrol edin
3. **Güvenlik**: Her işlem onay gerektirir, güvenli

---

## 🎬 Video Senaryosu (Adım Adım)

```
1. Tarayıcı aç → /admin
2. Giriş yap (admin@example.com)
3. Sol menüden "Kullanıcılar" tıkla
4. Sağ üstte "Veritabanı İşlemleri" butonunu gör
5. Butona tıkla → Menü açılır
6. "Migration Çalıştır" seçeneğini gör
7. Tıkla → Onay penceresi açılır
8. "Evet, Çalıştır" butonuna tıkla
9. Bekle → Bildirim gösterilir
10. ✅ Başarılı mesajını gör
```

---

## 📞 Yardım

Eğer sorun yaşıyorsanız:
1. Hata mesajını not edin
2. `storage/logs/laravel.log` dosyasını kontrol edin
3. Veritabanı bağlantısını test edin
