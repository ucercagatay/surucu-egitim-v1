# Güzel Hosting (cPanel) Deploy Rehberi

Tek domain, tüm sürücü kursları aynı adresten kullanır:

| Adres | Kim kullanır |
|---|---|
| `https://alanadi.com/login` | Öğrenciler (ve kurs yöneticileri; girişte `/panel`'e yönlenir) |
| `https://alanadi.com/panel` | Kurs yöneticileri (öğrenci açma, sınav ayarları) |
| `https://alanadi.com/admin` | Ana admin (kurslar, videolar, sorular, SMS) |

---

## 0. Hosting gereksinimleri

cPanel'de kontrol edin:

- **PHP 8.2 veya üzeri** (8.3 önerilir): *Select PHP Version* veya *MultiPHP Manager*
- **PHP eklentileri**: `pdo_mysql`, `mbstring`, `intl`, `fileinfo`, `openssl`, `curl`, `zip`, `gd`, `bcmath`, `tokenizer`, `xml`, `ctype`
  (Filament için `intl` şarttır; çoğu pakette kapalı gelir, işaretleyin.)
- **SSH / Terminal erişimi** (cPanel → *Terminal*). Yoksa Güzel Hosting destekten açtırın; aşağıdaki komutlar için gerekli.
- **Composer**: Terminalde `composer -V`. Yoksa 2. adımdaki "Composer yoksa" notuna bakın.

## 1. MySQL veritabanı

cPanel → **MySQL Databases**:

1. Veritabanı oluşturun (ör. `kullanici_surucu`).
2. Kullanıcı oluşturun, güçlü bir şifre verin.
3. Kullanıcıyı veritabanına **ALL PRIVILEGES** ile ekleyin.

cPanel adlara hesap önekini ekler (`kullanici_`); `.env`'e tam adı yazın.

## 2. Kodu sunucuya alma

Proje `public_html`'in **dışında** durmalı; böylece `.env`, `storage` vs. web'den erişilemez.

```bash
cd ~
git clone https://github.com/ucercagatay/surucu-egitim-v1.git surucu-egitim
cd surucu-egitim
composer install --no-dev --optimize-autoloader
```

Repo private ise: cPanel → *Git Version Control* ile ya da GitHub'da bir *deploy key* / *fine-grained token* ile klonlayın.

**Composer yoksa:** bilgisayarınızda `composer install --no-dev --optimize-autoloader` çalıştırıp oluşan `vendor/` klasörünü zip'leyip *File Manager* ile yükleyin.

## 3. Ön yüz (React) derlemesi — bilgisayarınızda

Paylaşımlı hostingde genelde Node yoktur; derlemeyi yerelde yapın:

```bash
npm ci
npm run build
```

Oluşan **`public/build/`** klasörünü sunucuda `~/surucu-egitim/public/build/` içine yükleyin (git'e dahil değildir). Her ön yüz değişikliğinde tekrarlayın.

## 4. Domain'i `public` klasörüne yönlendirme

Sitenin kök dizini **`~/surucu-egitim/public`** olmalı. İki yol:

**A) Addon domain / subdomain ise (en temiz):** cPanel → *Domains* → domaini düzenle → *Document Root*: `surucu-egitim/public`.

**B) Ana domain ise (`public_html` değiştirilemiyorsa):** Terminalde `public_html`'i yedekleyip yerine sembolik link koyun:

```bash
mv ~/public_html ~/public_html_yedek
ln -s ~/surucu-egitim/public ~/public_html
```

Sonra cPanel → *SSL/TLS Status* → **AutoSSL** ile sertifikayı alın ve `https://` ile açıldığını kontrol edin.

## 5. `.env` dosyası

```bash
cd ~/surucu-egitim
cp .env.example .env
php artisan key:generate
nano .env
```

Doldurulacak değerler:

```dotenv
APP_NAME="Sürücü Eğitim"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://alanadi.com
APP_LOCALE=tr
APP_FALLBACK_LOCALE=tr
APP_FAKER_LOCALE=tr_TR

TRUSTED_PROXIES=          # paylaşımlı hostingde BOŞ kalmalı

LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=kullanici_surucu
DB_USERNAME=kullanici_surucu
DB_PASSWORD=********

SESSION_SECURE_COOKIE=true

# İlk admin — 7. adımdan sonra ADMIN_PASSWORD satırını silin
ADMIN_NAME="Sistem Yöneticisi"
ADMIN_EMAIL=yonetici@alanadi.com
ADMIN_PASSWORD=en-az-10-karakterli-guclu-sifre

VATANSMS_API_ID=...
VATANSMS_API_KEY=...
VATANSMS_SENDER=...

# "Şifremi unuttum" e-postaları için: cPanel'de bir e-posta hesabı açıp SMTP bilgilerini girin
MAIL_MAILER=smtp
MAIL_HOST=mail.alanadi.com
MAIL_PORT=465
MAIL_SCHEME=smtps
MAIL_USERNAME=noreply@alanadi.com
MAIL_PASSWORD=********
MAIL_FROM_ADDRESS=noreply@alanadi.com
```

Terminalde `php -v` 8.2 altını gösteriyorsa cPanel'in PHP sürümünü tam yol ile kullanın, ör. `/opt/cpanel/ea-php83/root/usr/bin/php artisan ...` (sürüm klasörü hostinge göre değişir).

## 6. Veritabanı tabloları ve dosya izinleri

```bash
php artisan migrate --force
php artisan storage:link
chmod -R 775 storage bootstrap/cache
```

`storage:link`, soru/kurs görsellerinin `/storage/...` adresinden görünmesi için gereklidir.

## 7. İlk admin hesabı

```bash
php artisan db:seed --class=AdminUserSeeder --force
```

- Bilgiler `.env`'deki `ADMIN_*` değerlerinden alınır; boşsa komut e-posta ve şifreyi sorar.
- Hesap zaten varsa şifreye dokunmaz, yalnızca admin rolünü verir (tekrar çalıştırmak güvenlidir).
- Bittikten sonra **`.env`'den `ADMIN_PASSWORD` satırını silin.**

> ⚠️ `FrontendDataSeeder`'ı canlıda çalıştırmayın: bilinen şifreli demo hesaplar açar.
> `APP_ENV=production` iken düz `php artisan db:seed` de yalnızca admin seeder'ını çalıştırır.

## 8. Önbellekler (performans)

`ADMIN_PASSWORD` silindikten **sonra**:

```bash
php artisan optimize
php artisan filament:optimize
```

`.env` her değiştiğinde `php artisan optimize` komutunu tekrar çalıştırın; önbellek açıkken `.env` değişiklikleri okunmaz.

## 9. SMS kuyruğu için Cron

SMS kampanyaları kuyrukta (veritabanı) bekler; işlemek için cPanel → **Cron Jobs** → *Her dakika* (`* * * * *`):

```bash
cd /home/KULLANICI/surucu-egitim && php artisan queue:work --stop-when-empty --max-time=55 --tries=3 >> /dev/null 2>&1
```

`KULLANICI` yerine cPanel kullanıcı adınızı yazın (Terminalde `pwd` ile görebilirsiniz). PHP sürümü sorunu varsa `php` yerine 5. adımdaki tam yolu kullanın.

## 10. Canlı kontrol listesi

- [ ] `https://alanadi.com` → giriş sayfasına yönleniyor, kilit simgesi (SSL) var
- [ ] `/admin` → admin hesabı ile giriş
- [ ] Admin → **Sürücü Kursları** → ilk kursu açın, *Kurs Yöneticileri* sekmesinden yönetici ekleyin
- [ ] Yönetici ile `/login` → `/panel`'e düşüyor, öğrenci ekleyebiliyor
- [ ] Öğrenci ile giriş → dersler ve sınavlar görünüyor
- [ ] Admin'de bir soruya görsel yükleyin → öğrenci tarafında görünüyor (storage link)
- [ ] Test SMS kampanyası → bir dakika içinde *gönderildi* durumuna geçiyor (cron)
- [ ] Yanlış adres (`/olmayan-sayfa`) hata detayı göstermiyor (`APP_DEBUG=false`)

---

## Güncelleme (sonraki deploylar)

```bash
cd ~/surucu-egitim
php artisan down
git pull origin main
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear
php artisan optimize
php artisan filament:optimize
php artisan queue:restart
php artisan up
```

Ön yüz değiştiyse önce yerelde `npm run build` yapıp `public/build/` klasörünü yeniden yükleyin.

## Sorun giderme

| Belirti | Çözüm |
|---|---|
| 500 hatası, boş sayfa | `storage/logs/laravel.log` dosyasına bakın; `chmod -R 775 storage bootstrap/cache` |
| `Vite manifest not found` | `public/build/` yüklenmemiş (3. adım) |
| Sayfa stilsiz / JS çalışmıyor | `APP_URL` yanlış (http/https veya www farkı) |
| Görseller 404 | `php artisan storage:link` çalıştırılmamış |
| Filament'te `intl` hatası | PHP eklentilerinden `intl`'i açın |
| `.env` değişikliği etkisiz | `php artisan optimize` (yeniden önbellekle) |
| SMS'ler *beklemede* kalıyor | Cron komutu / PHP yolu; `php artisan queue:work --once` ile elle deneyin |
| Giriş sonrası tekrar girişe atıyor | `SESSION_SECURE_COOKIE=true` iken site http açılıyor; https kullanın |
