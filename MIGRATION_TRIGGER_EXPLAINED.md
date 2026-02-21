# Migration Tetikleme Yöntemleri

## 🔄 Migration Nasıl Tetikleniyor?

Migration'lar **3 farklı yöntemle** tetiklenebilir:

---

## 1️⃣ **Admin Panelinden (Manuel Tetikleme)**

### Nasıl Çalışır?

1. **Kullanıcı admin paneline girer**: `/admin`
2. **Kullanıcılar sayfasına gider**
3. **"Veritabanı İşlemleri" butonuna tıklar**
4. **"Migration Çalıştır" seçeneğini seçer**
5. **Onay verir**

### Kod Akışı:

```php
// app/Filament/Resources/UserResource/Pages/ListUsers.php

Actions\Action::make('runMigrations')
    ->action(function () {
        // Laravel Artisan komutunu çağırır
        Artisan::call('migrate', ['--force' => true]);
    })
```

### Ne Olur?

- `Artisan::call('migrate')` → Laravel'in migration komutunu çalıştırır
- `--force` → Production'da onay istemeden çalışır
- Laravel `database/migrations/` klasöründeki **çalışmamış migration'ları** bulur
- Her migration'ı sırayla çalıştırır
- `migrations` tablosuna kaydeder (hangi migration'ların çalıştığını tutar)

---

## 2️⃣ **Build Sırasında (Otomatik - Render.com)**

### Nasıl Çalışır?

1. **Kod GitHub'a push edilir**
2. **Render.com otomatik deploy başlatır**
3. **Build Command çalışır**:
   ```bash
   composer install --no-dev --optimize-autoloader && \
   npm ci && \
   npm run build && \
   touch database/database.sqlite && \
   chmod 664 database/database.sqlite && \
   chmod 775 database && \
   php artisan migrate --force
   ```
4. **Migration'lar otomatik çalışır**

### Ne Olur?

- Her deploy'da build command çalışır
- `php artisan migrate --force` otomatik çalışır
- Yeni migration'lar varsa uygulanır
- Eski migration'lar atlanır (zaten `migrations` tablosunda kayıtlı)

---

## 3️⃣ **Manuel Terminal'den (Geliştirme)**

### Nasıl Çalışır?

```bash
# Local'de veya terminal erişimi varsa
php artisan migrate

# Production'da
php artisan migrate --force
```

---

## 📊 Migration Durumu Nasıl Takip Edilir?

Laravel `migrations` tablosunu kullanır:

```sql
-- migrations tablosu
id | migration | batch
1  | 2026_01_31_144317_create_courses_table | 1
2  | 2026_01_31_144317_create_course_videos_table | 1
3  | 2026_02_21_114029_add_membership_expires_at_to_users_table | 2
```

- **migration**: Migration dosya adı
- **batch**: Hangi deploy'da çalıştığı (1, 2, 3...)

### Migration Durumunu Kontrol:

```bash
php artisan migrate:status
```

Çıktı:
```
+------+----------------------------------------------------+-------+
| Ran? | Migration                                          | Batch |
+------+----------------------------------------------------+-------+
| Yes  | 2026_01_31_144317_create_courses_table            | 1     |
| Yes  | 2026_01_31_144317_create_course_videos_table      | 1     |
| No   | 2026_02_21_114547_create_advertisements_table     |       |
+------+----------------------------------------------------+-------+
```

---

## 🔍 Migration Nasıl Bulunur?

Laravel şu sırayla migration'ları arar:

1. `database/migrations/` klasörüne bakar
2. Dosya adına göre sıralar (tarih + saat)
3. `migrations` tablosuna bakar (hangi migration'lar çalışmış)
4. **Çalışmamış** migration'ları bulur
5. Sırayla çalıştırır

### Örnek Migration Dosyası:

```php
// database/migrations/2026_02_21_114547_create_advertisements_table.php

public function up(): void
{
    Schema::create('advertisements', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        // ...
    });
}
```

---

## ⚡ Hangi Yöntem Ne Zaman Kullanılır?

| Yöntem | Ne Zaman | Avantaj | Dezavantaj |
|--------|----------|---------|------------|
| **Admin Panel** | Yeni migration eklendi, deploy edildi ama çalışmadı | Kolay, güvenli, onay gerektirir | Manuel işlem |
| **Build Command** | Her deploy'da | Otomatik, hatasız | Build süresi uzar |
| **Terminal** | Local geliştirme | Hızlı, detaylı log | Terminal erişimi gerekir |

---

## 🎯 Önerilen Kullanım

### İlk Deploy:
1. ✅ Build command'de `php artisan migrate --force` var → **Otomatik çalışır**
2. ✅ Admin panelinden seeder çalıştırın

### Yeni Migration Eklendi:
1. ✅ Migration dosyasını commit edin
2. ✅ Deploy edin → **Build sırasında otomatik çalışır**
3. ⚠️ Eğer çalışmadıysa → Admin panelinden manuel çalıştırın

### Sorun Giderme:
1. ✅ Admin panelinden "Migration Çalıştır" butonuna tıklayın
2. ✅ Hata mesajını kontrol edin
3. ✅ Log'ları kontrol edin: `storage/logs/laravel.log`

---

## 🔐 Güvenlik

- **Admin Panel**: Sadece admin kullanıcıları erişebilir
- **Build Command**: Render.com'da güvenli ortamda çalışır
- **--force Flag**: Production'da onay istemeden çalışır (güvenli)

---

## 📝 Özet

**Migration tetikleme sırası:**

1. **Deploy olur** → Build command çalışır → Migration otomatik çalışır ✅
2. **VEYA** Admin panelinden manuel çalıştırılır ✅
3. **VEYA** Terminal'den çalıştırılır (erişim varsa) ✅

**En pratik yöntem:** Build command'de otomatik çalışması + Admin panelinden yedek seçenek
