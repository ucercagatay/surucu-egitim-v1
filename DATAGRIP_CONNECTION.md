# DataGrip Bağlantı Bilgileri

## SQLite Veritabanı Bağlantısı

### Bağlantı Ayarları:

1. **DataGrip'i açın**
2. **File > New > Data Source > SQLite** seçin
3. **Database path** alanına şu yolu girin:
   ```
   /Users/orfetek/Downloads/surucu-egitim/final-project/database/database.sqlite
   ```
   veya göreceli yol:
   ```
   database/database.sqlite
   ```

### Alternatif: Absolute Path ile

Eğer proje dizinindeyken bağlanmak isterseniz:
```
/Users/orfetek/Downloads/surucu-egitim/final-project/database/database.sqlite
```

### Test Bağlantısı

1. **Test Connection** butonuna tıklayın
2. Bağlantı başarılı olursa "Connection successful" mesajı görünür
3. **OK** butonuna tıklayarak bağlantıyı kaydedin

### Tablolar

Bağlantı başarılı olduktan sonra şu tabloları görebilirsiniz:
- `users`
- `courses`
- `course_videos`
- `exams`
- `questions`
- `lesson_progress`
- `exam_results`
- `sms_campaigns`
- `sms_logs`
- `sms_groups`
- `sms_group_members`

## Notlar

- SQLite veritabanı dosyası: `database/database.sqlite`
- Veritabanı dosyası proje dizininde `database/` klasöründe bulunur
- DataGrip SQLite desteği için JDBC driver'ı otomatik olarak yükler
