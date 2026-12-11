# Render.com Deployment Rehberi

Bu doküman, Laravel + Inertia.js + React projesini Render.com'da deploy etmek için adım adım rehberdir.

## 📋 İçindekiler

1. [Gereksinimler](#gereksinimler)
2. [Render.com Servisleri](#rendercom-servisleri)
3. [Adım Adım Kurulum](#adım-adım-kurulum)
4. [Environment Variables](#environment-variables)
5. [PostgreSQL Veritabanı](#postgresql-veritabanı)
6. [Queue Worker](#queue-worker)
7. [Troubleshooting](#troubleshooting)

---

## 🎯 Gereksinimler

- Render.com hesabı
- GitHub/GitLab/Bitbucket repository
- VatanSMS API bilgileri (API ID, API Key, Sender)

---

## 🚀 Render.com Servisleri

Bu proje için **2 adet servis** oluşturmanız gerekiyor:

1. **Web Service** (Ana Laravel uygulaması)
2. **Background Worker** (Queue işlemleri için)

**Not:** Bu proje **SQLite** veritabanı kullanmaktadır. PostgreSQL servisine gerek yoktur.

---

## 📝 Adım Adım Kurulum

### 1. Web Service Oluşturma

1. Render.com dashboard'da **"New +"** → **"Web Service"** seçin
2. Repository'nizi bağlayın (GitHub/GitLab/Bitbucket)
3. Ayarlar:

   **Basic:**
   - **Name:** `surucu-egitim-web`
   - **Region:** Veritabanıyla aynı bölge
   - **Branch:** `main` (veya `master`)
   - **Root Directory:** `final-project` (eğer repo root'unda değilse)

   **Build & Deploy:**
   - **Environment:** `PHP`
   - **Build Command:**
     ```bash
     composer install --no-dev --optimize-autoloader && npm ci && npm run build && php artisan migrate --force
     ```
   - **Start Command:**
     ```bash
     php artisan serve --host=0.0.0.0 --port=$PORT
     ```

   **Advanced:**
   - **Auto-Deploy:** `Yes` (otomatik deploy için)

---

### 2. Background Worker (Queue) Oluşturma

1. Render.com dashboard'da **"New +"** → **"Background Worker"** seçin
2. Aynı repository'yi seçin
3. Ayarlar:

   **Basic:**
   - **Name:** `surucu-egitim-worker`
   - **Region:** Web service ile aynı bölge
   - **Branch:** `main` (veya `master`)
   - **Root Directory:** `final-project`

   **Build & Deploy:**
   - **Environment:** `PHP`
   - **Build Command:**
     ```bash
     composer install --no-dev --optimize-autoloader
     ```
   - **Start Command:**
     ```bash
     php artisan queue:work --sleep=3 --tries=3 --max-time=3600
     ```

   **Advanced:**
   - **Auto-Deploy:** `Yes`

---

## 🔐 Environment Variables

Her iki servis için (Web Service ve Background Worker) aşağıdaki environment variable'ları ekleyin:

### Render.com Dashboard'dan Ekleme:

1. Servis sayfasına gidin
2. **"Environment"** sekmesine tıklayın
3. Aşağıdaki değişkenleri tek tek ekleyin:

```env
# App Configuration
APP_NAME="Sürücü Eğitim"
APP_ENV=production
APP_KEY=base64:YOUR_APP_KEY_HERE
APP_DEBUG=false
APP_TIMEZONE=Europe/Istanbul
APP_URL=https://your-app-name.onrender.com
# Render sits behind a load balancer, so forwarded headers must be trusted
TRUSTED_PROXIES=*

# Database (SQLite)
DB_CONNECTION=sqlite
DB_DATABASE=/opt/render/project/src/database/database.sqlite

# Queue Configuration
QUEUE_CONNECTION=database
BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
SESSION_DRIVER=database
SESSION_LIFETIME=120

# Mail Configuration (Opsiyonel - SMTP ayarlarınızı ekleyin)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@example.com"
MAIL_FROM_NAME="${APP_NAME}"

# VatanSMS API
VATANSMS_API_ID=your-api-id
VATANSMS_API_KEY=your-api-key
VATANSMS_SENDER=S.SENYURT

# Filament Admin Panel
FILAMENT_DOMAIN=your-app-name.onrender.com

# Logging
LOG_CHANNEL=stack
LOG_STACK=single
LOG_LEVEL=error
```

### Önemli Notlar:

- **APP_KEY:** İlk deploy'dan önce local'de `php artisan key:generate` çalıştırıp key'i kopyalayın veya Render'da otomatik oluşturun
- **DB_DATABASE:** SQLite dosya yolu Render.com'da `/opt/render/project/src/database/database.sqlite` olmalı (root directory'ye göre ayarlayın)
- **APP_URL:** Web service'inizin Render.com URL'i (örn: `https://surucu-egitim-web.onrender.com`)

---

## 🗄️ SQLite Veritabanı Ayarları

### SQLite Dosyası Oluşturma

SQLite dosyası build sırasında otomatik oluşturulacak, ancak manuel oluşturmak isterseniz:

1. Web Service'in **"Shell"** sekmesine gidin
2. Şu komutları çalıştırın:
   ```bash
   touch database/database.sqlite
   php artisan migrate --force
   ```

### Seeder Çalıştırma (İlk Admin Kullanıcısı)

```bash
php artisan db:seed --force
```

**Not:** SQLite dosyası Render.com'da persistent storage'da saklanır. Free tier'da dosya silinebilir, production için paid plan önerilir.

---

## ⚙️ Ek Yapılandırmalar

### 1. Storage Link (Public Storage)

Render.com'da storage link'i oluşturmak için:

1. Web Service'in **"Shell"** sekmesine gidin
2. Çalıştırın:
   ```bash
   php artisan storage:link
   ```

### 2. Cache Temizleme

İlk deploy'dan sonra cache'leri temizleyin:

```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

### 3. Optimize Komutları (Production)

Performans için:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

**Not:** Bu komutları build command'e eklemeyin, çünkü environment variable'lar henüz yüklenmemiş olabilir.

---

## 🔄 Build Command Detayları

### Web Service Build Command:

```bash
composer install --no-dev --optimize-autoloader && \
npm ci && \
npm run build && \
touch database/database.sqlite && \
chmod 664 database/database.sqlite && \
chmod 775 database && \
php artisan migrate --force
```

**Not:** Migration'lar build sırasında otomatik çalışacak. Ayrıca admin panelinden de migration/seeder çalıştırabilirsiniz (Kullanıcılar sayfası > Veritabanı İşlemleri).

**Açıklama:**
- `composer install --no-dev`: Sadece production dependency'leri yükler
- `--optimize-autoloader`: Autoloader'ı optimize eder
- `npm ci`: Package-lock.json'a göre temiz kurulum
- `npm run build`: Vite ile frontend build
- `touch database/database.sqlite`: SQLite dosyasını oluşturur (yoksa)
- `php artisan migrate --force`: Migration'ları çalıştırır

### Background Worker Build Command:

```bash
composer install --no-dev --optimize-autoloader
```

**Açıklama:**
- Worker için sadece PHP dependency'leri yeterli

---

## 🐛 Troubleshooting

### 1. "APP_KEY is not set" Hatası

**Çözüm:**
```bash
# Render Shell'den:
php artisan key:generate --force
```

### 2. Database Connection Hatası

**Kontrol:**
- `DB_CONNECTION=sqlite` olduğundan emin olun
- `DB_DATABASE` yolunun doğru olduğunu kontrol edin (`/opt/render/project/src/database/database.sqlite` veya root directory'ye göre ayarlayın)
- SQLite dosyasının oluşturulduğunu kontrol edin:
  ```bash
  ls -la database/database.sqlite
  ```
- Dosya izinlerini kontrol edin:
  ```bash
  chmod 664 database/database.sqlite
  chmod 775 database
  ```

### 3. Queue Worker Çalışmıyor

**Kontrol:**
- `QUEUE_CONNECTION=database` olduğundan emin olun
- Worker servisinin environment variable'larının Web Service ile aynı olduğunu kontrol edin
- Logs sekmesinden hata mesajlarını kontrol edin

### 4. Frontend Assets Yüklenmiyor

**Çözüm:**
- Build command'de `npm run build` çalıştığından emin olun
- `APP_URL` environment variable'ının doğru olduğunu kontrol edin
- Vite config'de `publicDir` ayarını kontrol edin

### 5. Storage Dosyaları Görünmüyor

**Çözüm:**
```bash
php artisan storage:link
```

### 6. Migration Hataları

**Çözüm:**
- SQLite dosyasının var olduğundan emin olun:
  ```bash
  touch database/database.sqlite
  ```
- Dosya izinlerini kontrol edin:
  ```bash
  chmod 664 database/database.sqlite
  chmod 775 database
  ```
- Render Shell'den manuel migration çalıştırın:
  ```bash
  php artisan migrate:status
  php artisan migrate --force
  ```

### 7. Filament Admin Panel Erişilemiyor

**Kontrol:**
- `FILAMENT_DOMAIN` environment variable'ının doğru olduğundan emin olun
- Admin kullanıcısının oluşturulduğunu kontrol edin:
  ```bash
  php artisan db:seed --class=DatabaseSeeder
  ```

---

## 📊 Monitoring ve Logs

### Logları Görüntüleme

1. Render.com dashboard'dan servise gidin
2. **"Logs"** sekmesine tıklayın
3. Real-time logları görüntüleyin

### Laravel Logları

Laravel logları `storage/logs/laravel.log` dosyasında tutulur. Render Shell'den erişebilirsiniz:

```bash
tail -f storage/logs/laravel.log
```

---

## 🔒 Güvenlik Önerileri

1. **APP_DEBUG=false** production'da mutlaka `false` olmalı
2. **APP_KEY** güvenli tutulmalı, asla commit edilmemeli
3. **Database Password** güçlü olmalı
4. **VATANSMS_API_KEY** güvenli tutulmalı
5. Filament admin paneli için güçlü şifreler kullanın

---

## 🚀 İlk Deploy Sonrası Checklist

- [ ] Web Service deploy edildi
- [ ] Background Worker deploy edildi
- [ ] Environment variable'lar eklendi
- [ ] SQLite dosyası oluşturuldu
- [ ] Migration'lar çalıştırıldı
- [ ] Seeder çalıştırıldı (Admin kullanıcısı)
- [ ] Storage link oluşturuldu
- [ ] Cache'ler temizlendi
- [ ] Filament admin paneli erişilebilir
- [ ] Queue worker çalışıyor
- [ ] SMS gönderimi test edildi

---

## 📞 Destek

Sorun yaşarsanız:
1. Render.com Logs sekmesini kontrol edin
2. Laravel loglarını inceleyin
3. Environment variable'ları doğrulayın
4. Database bağlantısını test edin

---

## 📝 Notlar

- Render.com free tier'da servisler **15 dakika inactivity** sonrası sleep moduna geçer
- Production için **Paid Plan** önerilir
- **SQLite dosyası** Render.com'da persistent storage'da saklanır, ancak free tier'da dosya silinebilir
- Production için SQLite yerine **PostgreSQL** kullanılması önerilir (daha güvenilir)
- SSL sertifikaları otomatik sağlanır

---

**Son Güncelleme:** 2026-01-31
