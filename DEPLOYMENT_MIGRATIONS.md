# Canlı Ortamda Migration ve Seeder Çalıştırma Rehberi

## 🚀 Otomatik Çalıştırma (Önerilen)

### Render.com / Heroku / Railway gibi Platformlarda

Migration'lar **build sırasında otomatik** çalışır. `RENDER_DEPLOYMENT.md` dosyasındaki build command'de `php artisan migrate --force` zaten var.

### İlk Deploy Sonrası

1. **Migration'lar otomatik çalışır** (build command'de var)
2. **Seeder'ları admin panelinden çalıştırın** (aşağıya bakın)

---

## 🎛️ Admin Panelinden Çalıştırma (Terminal Erişimi Yoksa)

### Adımlar:

1. **Admin paneline giriş yapın**: `/admin`
2. **Kullanıcılar** menüsüne gidin
3. Sağ üstte **"Veritabanı İşlemleri"** butonuna tıklayın
4. İki seçenek görünecek:
   - **Migration Çalıştır**: Tüm bekleyen migration'ları çalıştırır
   - **Frontend Verilerini Yükle**: Seeder'ı çalıştırır

### Güvenlik

- Sadece **admin kullanıcıları** bu işlemleri yapabilir
- Her işlem **onay modalı** ile korunur
- Hata durumunda **bildirim** gösterilir

---

## 📋 Manuel Kontrol (Opsiyonel)

Eğer terminal erişiminiz varsa:

```bash
# Migration durumunu kontrol et
php artisan migrate:status

# Migration çalıştır
php artisan migrate --force

# Seeder çalıştır
php artisan db:seed --class=FrontendDataSeeder --force
```

---

## ⚠️ Önemli Notlar

1. **İlk Deploy**: Build sırasında migration'lar otomatik çalışır
2. **Yeni Migration Ekleme**: 
   - Migration dosyasını commit edin
   - Deploy edin (build sırasında çalışır)
   - VEYA admin panelinden çalıştırın
3. **Seeder'lar**: Her zaman admin panelinden çalıştırılabilir
4. **Güvenlik**: Production'da `--force` flag'i kullanılır (onay gerektirmez)

---

## 🔄 Yeni Özellik Ekleme Senaryosu

### Senaryo: Yeni bir migration eklendi

1. **Local'de test edin**:
   ```bash
   php artisan migrate
   ```

2. **Commit ve push edin**:
   ```bash
   git add database/migrations/xxxx_create_something.php
   git commit -m "Add new migration"
   git push
   ```

3. **Render.com otomatik deploy eder**:
   - Build sırasında `php artisan migrate --force` çalışır
   - Migration otomatik uygulanır

4. **VEYA admin panelinden**:
   - `/admin` > Kullanıcılar > Veritabanı İşlemleri > Migration Çalıştır

---

## 🛠️ Sorun Giderme

### Migration çalışmıyor?

1. **Admin panelinden tekrar deneyin**
2. **Log'ları kontrol edin**: `storage/logs/laravel.log`
3. **Veritabanı bağlantısını kontrol edin**

### Seeder çalışmıyor?

1. **Migration'ların çalıştığından emin olun**
2. **Admin panelinden tekrar deneyin**
3. **Hata mesajını kontrol edin** (bildirimde gösterilir)

---

## ✅ Checklist

- [ ] İlk deploy sonrası migration'lar çalıştı mı?
- [ ] Admin panelinden seeder çalıştırıldı mı?
- [ ] Frontend verileri yüklendi mi?
- [ ] Tüm özellikler test edildi mi?
