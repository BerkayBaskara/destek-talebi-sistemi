<<<<<<< HEAD
# Test Raporu (Aşama 2 ve Aşama 3)

Bu rapor, test görevindeki sekiz aşamanın sonucudur. Başlangıçtan "Aşama 3" bölümüne kadar olan kısım Aşama 2 kodunun (JSON depolama, 24.11.2026) sonucunu anlatır; MySQL/MariaDB'ye geçişten sonraki güncel sonuçlar belgenin sonundaki "Aşama 3" bölümündedir. Ayrıntılar üç belgede:
=======
# Test Raporu (Aşama 2)

Bu rapor, ekibin test görevindeki sekiz aşamanın Aşama 2 kodu (JSON depolama) üzerindeki sonucudur. Ayrıntılar üç belgede:
>>>>>>> origin/main

- `docs/test-senaryolari.md`: ekibin 344 test senaryosunun her biri hangi teste bağlı, durumu ne.
- `docs/test-sonuclari.md`: çalışan her test için beklenen sonuç, gerçek sonuç ve PASS/FAIL (JUnit çıktısından).
- `docs/izlenebilirlik.md`: SRS'teki her gereksinim hangi testlerle doğrulandı.

Bütün testler geliştirme bilgisayarında çalıştırıldı; üretim ortamı ve gerçek kullanıcı verisi kullanılmadı.

## 1. Proje analizi

<<<<<<< HEAD
**Kod:** `src/` altında 135 PHP dosyası: 15 denetleyici, 31 servis (5'i gözlemci), 40 depo (arayüz + uygulama), 25 model, 16 çekirdek sınıf, 5 istisna, örnek veri ve yönlendirme. Katmanlar: Controller → Service → Repository arayüzü → JSON deposu (`JsonStore`, dosya kilidi ve geçici dosya + yeniden adlandırma ile yazma). Durum geçişleri State, olaylar Observer deseniyle.

**SRS eşleşmesi (`docs/srs.md`):**

| | Test ile | Elle | Kısmen | Uygulanmadı | Aşama 3 | Toplam |
=======
**Kod:** `src/` altında 135 PHP dosyası: 15 denetleyici, 31 servis (5'i gözlemci), 40 depo (arayüz + JSON), 25 model, 16 çekirdek sınıf, 5 istisna, örnek veri ve yönlendirme. Katmanlar: Controller → Service → Repository arayüzü → JSON deposu (`JsonStore`, dosya kilidi ve geçici dosya + yeniden adlandırma ile yazma). Durum geçişleri State, olaylar Observer deseniyle.

**SRS eşleşmesi (`docs/srs.md`):**

| | ✅ test | 👁 elle | ◐ kısmen | ✖ uygulanmadı | ⏭ Aşama 3 | Toplam |
>>>>>>> origin/main
|---|---|---|---|---|---|---|
| İşlevsel (FR) | 89 | – | 2 | 2 | 3 | 96 |
| İşlevsel olmayan (NFR) | 28 | 1 | 5 | 1 | 5 | 40 |

**Dosya eşleşmesi:** test planındaki 131 farklı dosya adının 33'ü projede aynı adla var (ör. `AuthService.php`, `SlaCalculatorService.php`, `TicketState.php`). Kalan 98 dosya adı ayrı sınıf olarak yok; davranışları daha az sayıda sınıfta toplanmıştır. İki ad yazım hatalıdır (`cketReplyPermissionService.php`, `otificationReadService.php`). Eşleşme:

| Planlanan dosyalar | Davranışın bulunduğu yer |
|---|---|
<<<<<<< HEAD
| CreateAdminCommand, RateLimiter, SecurityAnswerHasher, UserIdGenerator, SecurityQuestionService, SecurityQuestionController | `bin/create-admin.php`, `AuthService` (+ `MysqlAttemptRepository`), `SettingsService` / `SettingsController` |
| UserService, UserController, UserStatusService, StaffActivityService, StaffDeactivationService | `StaffService`, `StaffController`, `CustomerController` |
| AuthorizationService, SessionSecurity, ExceptionHandler, HtmlSanitizer | `Kernel` (`requireRole`, oturum süresi, hata sayfası), `TicketService::findVisible`, `NativeSession`, `e()` yardımcısı |
| Scheduler, SlaMonitoringJob, StaffInactivityJob, TicketAutoCloseJob, CustomerResponseTimeoutJob, JobLockService | `SlaMonitorService::runIfDue` (her istekte en çok dakikada bir), `bin/sla-monitor.php`, `MysqlRuntimeStateRepository::claim` |
=======
| CreateAdminCommand, RateLimiter, SecurityAnswerHasher, UserIdGenerator, SecurityQuestionService, SecurityQuestionController | `bin/create-admin.php`, `AuthService` (+ `JsonAttemptRepository`), `SettingsService` / `SettingsController` |
| UserService, UserController, UserStatusService, StaffActivityService, StaffDeactivationService | `StaffService`, `StaffController`, `CustomerController` |
| AuthorizationService, SessionSecurity, ExceptionHandler, HtmlSanitizer | `Kernel` (`requireRole`, oturum süresi, hata sayfası), `TicketService::findVisible`, `NativeSession`, `e()` yardımcısı |
| Scheduler, SlaMonitoringJob, StaffInactivityJob, TicketAutoCloseJob, CustomerResponseTimeoutJob, JobLockService | `SlaMonitorService::runIfDue` (her istekte en çok dakikada bir), `bin/sla-monitor.php`, `JsonRuntimeStateRepository::claim` |
>>>>>>> origin/main
| TicketDetailService, TicketHistoryController, TicketPermissionService, TicketReplyPermissionService, TicketCodeGenerator, TicketResolutionService, CustomerResolutionService, ResolutionFeedbackController, TicketClosureService | `TicketService`, `TicketController`, `Ticket` |
| CategoryService, CategoryController, PriorityController | `CatalogService`, `CatalogController`, `PriorityService` |
| FormBuilderService, FormBuilderController, FormFieldService, FormFieldType, CategoryFormService, DynamicFormController, DynamicFormValidator, FormResponseService | `CatalogService` (ek alanlar, `FIELD_TYPES`), `TicketService` (ek alan doğrulama), `CatalogController` |
| AssignmentOverrideService, ManualAssignmentService, EscalationAssignmentService, ManualEscalationService, ResolutionEscalationService, SameStaffContinuationService, UnresolvableTicketService, UnresolvableReasonValidator | `EscalationService` (`assignManually`, `escalateManually`, `escalate`, `decide`, `onRejected`, `closeUnresolvable`) |
<<<<<<< HEAD
| StaffHierarchyService, StaffHierarchyController, StaffSkillService, StaffCategoryService, StaffCapacityService, StaffWorkloadService, StaffAvailabilityService | `HierarchyService`, `HierarchyController`, `StaffService`, `LeaveService`, `AssignmentService`, `MysqlTicketRepository::countActiveByAgent` |
| SlaService, SlaConfigurationService, SlaConfigurationController, SlaHistoryService, AdditionalSlaService, AutoCloseConfigurationService, AutoCloseConfigurationController | `TicketService`, `CatalogService`, `ExtraSlaPolicy`, `QuestionPolicy`, `SettingsService`, `CatalogController`; ilk SLA `Ticket::originalDeadline`, ek SLA kayıtları işlem geçmişinde |
| NotificationReadService, AssignmentNotificationListener, EscalationNotificationListener, SlaNotificationListener, ResolutionNotificationListener, EscalationNotificationService, AdminNotificationService | `NotificationService`, `NotificationObserver`, `MysqlNotificationRepository`, `NotificationController`, `SlaMonitorService` |
=======
| StaffHierarchyService, StaffHierarchyController, StaffSkillService, StaffCategoryService, StaffCapacityService, StaffWorkloadService, StaffAvailabilityService | `HierarchyService`, `HierarchyController`, `StaffService`, `LeaveService`, `AssignmentService`, `JsonTicketRepository::countActiveByAgent` |
| SlaService, SlaConfigurationService, SlaConfigurationController, SlaHistoryService, AdditionalSlaService, AutoCloseConfigurationService, AutoCloseConfigurationController | `TicketService`, `CatalogService`, `ExtraSlaPolicy`, `QuestionPolicy`, `SettingsService`, `CatalogController`; ilk SLA `Ticket::originalDeadline`, ek SLA kayıtları işlem geçmişinde |
| NotificationReadService, AssignmentNotificationListener, EscalationNotificationListener, SlaNotificationListener, ResolutionNotificationListener, EscalationNotificationService, AdminNotificationService | `NotificationService`, `NotificationObserver`, `JsonNotificationRepository`, `NotificationController`, `SlaMonitorService` |
>>>>>>> origin/main
| TicketReportService, StaffPerformanceReportService, SlaReportService, EscalationReportService, ReportFilterService, CsvExportService, CsvSecuritySanitizer | `DetailedReportService`, `ReportService`, `ReportController` |
| SystemSettingsService, SystemConfigurationValidator, UploadLimitService, UploadConfigurationController, SiteBrandingService, HomepageContentService, AdminAuditService, AuditLogService | `SettingsService`, `SettingsController`, `BrandingService`, `AuditLogger` |
| AttachmentPermissionService, FileExtensionValidator, MimeTypeValidator, FileContentValidator | `AttachmentController`, `AttachmentService` |
| RestoreService | `BackupService::restore` |
| QuestionSimilarityMatcher, FormVersionService, ReportStreamController, SseConnectionService | Yok (FR-29, FR-42, FR-83; gerekçeler `docs/izlenebilirlik.md`) |
<<<<<<< HEAD
| Database, DatabaseConnection, MigrationRunner, JsonMigrationService | Aşama 3: `Database`, `PdoStore`, `Installer`, `bin/kur.php`, `bin/json-tasi.php` |

**Eksik ya da kısmen karşılanan gereksinimler:** FR-29 (%90 soru benzerliği), FR-42 (form sürüm numarası), FR-83 ve NFR-35 (SSE), FR-13.2 (yıllık takvim görünümü), kullanıcı rolü değiştirme (US-27), NFR-38 (otomatik kod standardı aracı projede yok), NFR-33 (denetim kaydı, talep geçmişi ve eskalasyon tablosu sayfalanmıyor), NFR-42 (Firefox ve Safari denenmedi). Bu maddeler bu teslimde karşılanmamıştır.
=======
| Database, DatabaseConnection, MigrationRunner, JsonMigrationService | Aşama 3 (MySQL) |

**Eksik ya da kısmen karşılanan gereksinimler:** FR-29 (%90 soru benzerliği), FR-42 (form sürüm numarası), FR-83 ve NFR-35 (SSE), FR-13.2 (yıllık takvim görünümü), kullanıcı rolü değiştirme (US-27), NFR-38 (otomatik kod standardı aracı projede yok), NFR-33 (denetim kaydı, talep geçmişi ve eskalasyon tablosu sayfalanmıyor), NFR-42 (Firefox ve Safari denenmedi). Bunlar ekip kararı gerektirir.
>>>>>>> origin/main

**Mimari ve güvenlik riskleri:**

| Risk | Etki | Durum |
|---|---|---|
<<<<<<< HEAD
| JSON dosya depolama tek sunucuya bağlı; dosya kilidi yalnız aynı makinedeki süreçleri korur | Birden çok sunucuda çift atama | Aşama 3'te MySQL işlem kilitleriyle giderildi |
| PHP'nin yerleşik sunucusu istekleri sırayla işler | Eşzamanlı yükte bekleme | Eşzamanlı yük ölçümü için Apache (WAMP) önerilir; yerleşik sunucu yalnız geliştirme içindir |
=======
| JSON dosya depolama tek sunucuya bağlı; dosya kilidi yalnız aynı makinedeki süreçleri korur | Birden çok sunucuda çift atama | Aşama 3'te MySQL ile kalkar |
| PHP'nin yerleşik sunucusu istekleri sırayla işler | Eşzamanlı yükte bekleme | Sunumda ve yük testinde Apache (WAMP) kullanılmalı |
>>>>>>> origin/main
| Zamanlanmış işler cron yerine isteklerle tetikleniyor | Hiç istek gelmezse izleme çalışmaz | `bin/sla-monitor.php` ile elle ya da cron ile çalıştırılabilir |
| Giriş deneme sınırı hesap bazlı; deneme kayıtları budanmıyor | İstemci bazlı kısıt yok, tablo büyür | Kayıtta küçük bulgu |
| Yedekten geri yüklemede diğer kullanıcıların oturumu kapanmıyor | Eski oturum yeni tablodaki aynı kimliğe bağlanabilir | Kayıtta karar; yöneticinin hesabı değiştiyse onun oturumu kapanır |

## 2. Test planı

Her test metodu, içeriğine bakılarak türlere ayrıldı: birim (tek sınıf), entegrasyon (JSON deposu ya da birden çok sınıf), işlevsel (HTTP isteğinden yanıta), negatif (red, 4xx, `assertFalse`), sınır değer (tam %80, 50 kayıt, yıl değişimi, artık yıl, sınırın bir altı ve üstü), güvenlik (401/403, CSRF, kaçış, yol geçişi), istisna (`expectException`), performans (süre ölçümü). Bir test birden çok türe girebilir. Regresyon: bütün takım her değişiklikten sonra baştan çalıştırıldı; bulunan her hata için önce hatayı gösteren test yazıldı.

| Modül | Test | Birim | Entegrasyon | İşlevsel | Negatif | Sınır değer | Güvenlik | İstisna | Performans |
|---|---|---|---|---|---|---|---|---|---|
| Kimlik doğrulama | 44 | 16 | 28 | 28 | 20 | 9 | 26 | 1 | – |
| Talep yönetimi | 98 | 54 | 46 | 44 | 45 | 5 | 21 | 12 | – |
| Dinamik formlar | 5 | – | 5 | 5 | 5 | 2 | – | – | – |
| Atama ve hiyerarşi | 22 | 15 | 7 | 7 | 10 | 5 | 2 | 1 | – |
| SLA hesabı | 54 | 44 | 21 | 10 | 21 | 14 | 5 | 4 | 1 |
| Eskalasyon | 14 | – | 14 | 14 | 7 | 4 | 1 | – | – |
| Çözüm ve otomatik kapanış | 12 | – | 12 | 12 | 11 | – | 3 | – | – |
| Ek dosyalar | 29 | 23 | 6 | 6 | 16 | 6 | 5 | 10 | 3 |
| Bildirimler | 5 | – | 5 | 5 | 3 | 1 | 2 | – | – |
| Raporlama | 8 | 3 | 6 | 5 | 2 | 3 | 2 | – | – |
<<<<<<< HEAD
| Veri katmanı (Aşama 2: JSON) | 26 | 26 | 17 | – | 13 | 1 | – | 1 | – |
=======
| Veri katmanı (JSON) | 26 | 26 | 17 | – | 13 | 1 | – | 1 | – |
>>>>>>> origin/main
| Yedek ve geri yükleme | 5 | – | 5 | 5 | 3 | – | 4 | – | – |
| Yönetim ve ayarlar | 41 | 15 | 26 | 26 | 22 | 12 | 5 | 1 | – |
| Çekirdek (yönlendirme, hata, saat) | 14 | 6 | 8 | 8 | 8 | 5 | 6 | – | – |
| Senaryo ve performans testleri | 36 | – | 36 | 36 | 19 | 11 | 6 | – | 7 |
| **Toplam** | **413** | **202** | **242** | **211** | **205** | **78** | **88** | **30** | **11** |

<<<<<<< HEAD
413 test metodu, veri sağlayıcılı vakalarla birlikte 449 test çalışır. Ayrı birim testi olmayan sınıflar (modeller, State sınıfları, depoların çoğu, `EscalationService`, `BackupService`, `SlaMonitorService`, gözlemciler) uçtan uca testlerle sınanır.
=======
413 test metodu, veri sağlayıcılı vakalarla birlikte 449 test çalışır. Ayrı birim testi olmayan sınıflar (modeller, State sınıfları, JSON depolarının çoğu, `EscalationService`, `BackupService`, `SlaMonitorService`, gözlemciler) uçtan uca testlerle sınanır.
>>>>>>> origin/main

## 3. Test otomasyonu

- **Altyapı:** PHPUnit 11, PHPStan 2 (seviye 6). `phpunit.xml` iki takım tanımlar: `Unit` ve `Feature`.
- **Bağımsızlık:** her test kendi geçici klasöründe boş veriyle başlar ve bitince klasörü siler. Saat sabittir (`FixedClock`, 9 Kasım 2026 Pazartesi 10:00), oturum bellektedir (`ArraySession`). Testler sırası değişse de aynı sonucu verir.
- **Test verisi:** `FeatureTestCase` yardımcıları örnek katalog (`seedCatalog`), müşteri kaydı (`registerCustomer`) ve giriş (`loginAs`) hazırlar; personel `createStaff` ile oluşturulur. Örnek takvim `storage/config` altından kopyalanır.
- **Mock ve stub:** saat ve oturum için sahte nesneler; `TicketServiceTest`'te eski kopya döndüren bir depo sarmalayıcısı (bayat veriyle yazma denemesi); `BrandingService` için dosya taşıma işlevi dışarıdan verilir. Depolar sahte değil, gerçek JSON dosyasıyla sınanır; böylece kilit ve dosya yazma da test edilir.
- **Gerçek eşzamanlılık:** `ConcurrencyTest` ayrı PHP süreçlerini ortak bir başlama anında çalıştırır (`tests/Concurrency/take_worker.php`).
- **Yük testi:** `tests/Load/k6-yuk-testi.js` (k6), çalışan bir sunucuya karşı çalıştırılır.

## 4. Testlerin çalıştırılması

<<<<<<< HEAD
Aşama 2 (24.11.2026): `php vendor/bin/phpunit` → **449 test, 2718 doğrulama, 449 PASS, 0 FAIL** (yaklaşık 3 dakika). `php vendor/bin/phpstan analyse` → hata yok. Test başına sonuç ve kanıt: `docs/test-sonuclari.md`.

**Testin gerçekten hata yakaladığının kanıtı:** Aşama 2'de `JsonStore`'daki dosya kilidi geçici olarak kapatılıp `ConcurrencyTest` üç kez çalıştırıldı. Sonuçlar:
=======
`php vendor/bin/phpunit` → **449 test, 2718 doğrulama, 449 PASS, 0 FAIL** (yaklaşık 3 dakika). `php vendor/bin/phpstan analyse` → hata yok. Test başına sonuç ve kanıt: `docs/test-sonuclari.md`.

**Testin gerçekten hata yakaladığının kanıtı:** `JsonStore`'daki dosya kilidi geçici olarak kapatılıp `ConcurrencyTest` üç kez çalıştırıldı. Sonuçlar:
>>>>>>> origin/main

| Çalıştırma | Aynı talebi "alan" personel (beklenen 1) | Kapasitesi 3 olan personelde başarılı alma (beklenen tam 3) |
|---|---|---|
| 1 | 7 (FAIL) | 3 (PASS) |
| 2 | 3 (FAIL) | 2 (FAIL: yazmalar birbirini ezdi) |
| 3 | 2 (FAIL) | 6 (FAIL: kapasite aşıldı) |

Kilit geri açılınca iki test de geçti.

## 5. Güvenlik

| Saldırı | Sonuç | Kanıt |
|---|---|---|
<<<<<<< HEAD
| SQL Injection | Aşama 2'de uygulanamadı (SQL yoktu). Aşama 3'te tüm sorgular PDO hazır ifadeleriyle çalışır (`docs/guvenlik.md`) | Aşama 3'te sağlandı |
=======
| SQL Injection | Test edilemez: Aşama 2'de SQL yok, veri JSON dosyalarında | Aşama 3 (MySQL, parametreli sorgu) |
>>>>>>> origin/main
| XSS | PASS: talep, yanıt, ana sayfa metni ve form değerleri kaçışlı | `TicketDetailTest::test_reply_is_escaped`, `ScenarioCoverageTest::test_script_and_event_attributes_are_shown_harmless`, `TicketCreateTest::test_invalid_form_keeps_values_422` |
| CSRF | PASS: anahtarsız ya da yanlış anahtarlı istek 403 (50 ms altında); girişte anahtar yenilenir | `KernelTest::test_post_without_csrf_returns_403`, `CsrfTest`, `KanbanApiTest::test_missing_csrf_header_403`, `PerformanceScenarioTest::test_invalid_csrf_is_rejected_quickly` |
| IDOR | PASS: başka müşterinin talebi, eki, bildirimi ve onay işlemi 403 | `TicketDetailTest::test_other_customer_gets_403_and_no_content`, `AttachmentAccessTest::test_other_customers_attachment_403`, `NotificationTest::test_opening_notification_marks_read_and_others_cannot_open_it`, `ScenarioCoverageTest::test_other_customer_cannot_approve_and_double_approval_is_refused` |
| Session Fixation | PASS: girişte oturum kimliği yenilenir; 30 dakika hareketsizlikte oturum kapanır | `AuthFlowTest::test_session_id_regenerated_on_login`, `test_idle_30_minutes_logs_out`, `NativeSessionTest` |
| Brute Force | PASS: giriş ve şifre sıfırlamada deneme sınırı ve engel süresi (yönetici ayarı) | `ConfigCompletionTest::test_login_is_blocked_after_configured_failed_attempts`, `SecurityAndLimitsTest::test_reset_is_blocked_after_five_wrong_answers_for_configured_minutes` |
| Path Traversal | PASS: yedek zip'inde `../` adlı dosya reddedilir; ekler rastgele adla web kökü dışında saklanır | `ScoreAndRestoreTest::test_invalid_backup_is_rejected_and_data_untouched`, `AttachmentServiceTest::test_stored_name_is_random_and_has_correct_extension` |
| File Upload Attack | PASS: tür içerikten belirlenir; görsel kılığında PHP, EXE, çift uzantı, bozuk görsel ve sahte MP4 reddedilir | `AttachmentServiceTest` (`test_rejects_php_disguised_as_jpg`, `test_rejects_exe`, `test_double_extension_is_stored_safely_or_rejected`, `test_corrupt_image_is_rejected`, `test_fake_mp4_is_rejected`) |
| Privilege Escalation | PASS: personel ve müşteri yönetici işlemlerinde 403; müşteri havuza ve eskalasyona erişemez | `ScenarioCoverageTest::test_non_admin_cannot_post_admin_actions`, `SystemConfigTest::test_non_admin_gets_403_on_every_config_page`, `PoolTest::test_customer_cannot_see_pool_or_take` |
| Race Condition | PASS: 10 eşzamanlı süreçte çift atama ve kapasite aşımı yok | `ConcurrencyTest` (yukarıdaki kilit deneyi) |
| Zip bombası, bozuk yedek | PASS: açılmış hâli 50 MB'ı aşan ya da aktif yöneticisi olmayan yedek reddedilir | `ReviewFixesTest::test_restore_rejects_oversized_uncompressed_content`, `test_restore_rejects_users_table_without_active_admin` |

OWASP ZAP ve Burp Suite ile otomatik tarama yapılmadı.

## 6. İş kuralları

| Modül | Derinlemesine sınanan kurallar |
|---|---|
| Kimlik doğrulama | Kayıt, giriş, M/P/Y numaraları, gizli soruyla sıfırlama (Türkçe harf duyarsız), deneme sınırı, pasif hesap, oturum süresi |
| Talep yönetimi | State geçişleri (izinli 6, izinsiz 8), iptal, arama ve filtreleme, talep kodu, öncelik anahtar kelimesi |
| Dinamik formlar | Zorunlu alan, sayı, tarih, seçim, e-posta, en çok uzunluk, aynı adlı alan, silinen alanın eski talepteki değeri |
| Atama ve hiyerarşi | En az iş yükü, eşitlikte en küçük kimlik, kapasite, izin (bugün, yarın, bitmiş), hiyerarşi seviyesi, eşzamanlı alma |
| SLA hesabı | 12 vakalık tablo (öğle arası, gün devri, hafta sonu, tatil), yıl değişimi, artık yıl, saat dilimi, bozuk takvim, 5 yıllık tatil, özel gün, soru duraklaması |
| Eskalasyon | Aşımda müşteriye sorma, 1 iş günü bekleme, ek SLA, üst seviye, uygun personel yoksa yönetici, aynı aşımın bir kez işlenmesi, manuel eskalasyon |
| Çözüm ve otomatik kapanış | İşe yaradı, aynı personelle devam, başka personel, 3. retten sonra eskalasyon, 3 iş günü sonra otomatik tamamlama, itirazda durma, çift çalışmada tek kapanış |
| Ek dosyalar | Biçim, boyut, sayı, 1920×1080 küçültme, yetkili indirme |
| Bildirimler | Atama, yanıt, çözüm, %80 uyarı (bir kez), eskalasyon, yönetici müdahalesi, okundu/okunmadı, kapatılan bildirim türü |
| Raporlama | Durum ve öncelik dağılımı, SLA uyumu (ilk bitişe göre, duraklama düşülür), puan, filtreler, CSV (Türkçe karakter, formül koruması), eskalasyon kayıtları, sayfalama |
<<<<<<< HEAD
| Veri katmanı | Ekleme, güncelleme, silme, bozuk dosya, karşılaştır-yaz, kilitli işlem (MySQL için Aşama 3 bölümüne bakınız) |
=======
| Veri katmanı | Ekleme, güncelleme, silme, bozuk dosya, karşılaştır-yaz, kilitli işlem (MySQL Aşama 3) |
>>>>>>> origin/main
| Yedek ve geri yükleme | Zip indirme, geri yükleme, otomatik ön yedek, bozuk, eksik ya da tehlikeli yedeğin reddi |

## 7. Performans

| Ölçüm | Sınır | Sonuç | Kanıt |
|---|---|---|---|
| 5 yıllık tatille SLA hesabı | 500 ms | PASS | `SlaCalculatorServiceTest::test_five_years_of_holidays_is_fast` |
| 100 aktif talepte Kanban | 1 sn | PASS | `KanbanPerformanceTest` |
| Kanban taşıma | 200 ms | PASS | `PerformanceScenarioTest::test_kanban_move_is_fast` |
| Yetkili dosya indirme | 1 sn | PASS | `AttachmentAccessTest::test_authorized_download_is_under_one_second` |
| İkinci alma isteğinin reddi | 100 ms | PASS | `PerformanceScenarioTest::test_second_take_is_rejected_quickly` |
| Geçersiz CSRF reddi | 50 ms | PASS | `PerformanceScenarioTest::test_invalid_csrf_is_rejected_quickly` |
| Bozuk takvimde varsayılana geçiş | 100 ms | PASS | `PerformanceScenarioTest::test_corrupt_calendar_falls_back_quickly` |
| Görsel küçültme | 2 sn | PASS | `AttachmentServiceTest::test_downscale_finishes_within_two_seconds` |
| 50 MB video | 1600 ms | PASS | `AttachmentServiceTest::test_large_video_is_stored_quickly` |
| 10.000 talepte rapor | ölçülür | PASS (5 sn altında) | `PerformanceScenarioTest::test_report_with_ten_thousand_tickets` |

### Eşzamanlı kullanıcı yükü (k6)

**Ortam:** k6 2.4.0, WAMP Apache (Windows, 150 iş parçacığı), PHP 8.3.28, geliştirme bilgisayarı. Sunucu ve k6 aynı makinede çalıştı; sonuçlar üretim donanımını değil bu bilgisayarı gösterir. Veri: örnek veri (`php bin/seed.php`).

**Senaryo** (`tests/Load/k6-yuk-testi.js`): her sanal kullanıcı giriş sayfasını açar, örnek müşteri hesaplarından biriyle giriş yapar, Taleplerim ve bildirimler sayfalarını açar, çıkış yapar ve 1 saniye bekler. Kullanıcılar 20 saniyede gelir, 40 saniye yük sabit kalır, 10 saniyede biter. Komut: `k6 run -e BASE=http://destek-talebi -e VUS=<sayı> tests/Load/k6-yuk-testi.js`.

| Eşzamanlı kullanıcı | İstek | Hatalı istek | Kontrol | İstek/sn | Ortalama | Medyan | p95 | En uzun |
|---|---|---|---|---|---|---|---|---|
| 100 | 35.464 | %0 | 17.732 / 17.732 | 503 | 31 ms | 19 ms | 110 ms | 0,69 sn |
| 500 | 36.032 | %0 | 18.016 / 18.016 | 508 | 661 ms | 337 ms | 2,63 sn | 6,67 sn |
| 1000 | 35.968 | %0 | 17.986 / 17.986 | 486 | 1,52 sn | 899 ms | 5,62 sn | 11,46 sn |

**Sonuç:** üç yükte de hiçbir istek hata vermedi, bütün kontroller geçti (PERF-013, PERF-014, PERF-015). İşlem hızı yaklaşık 500 istek/sn'de sabitlendi: 100 kullanıcıda sunucu yetişiyor, 500 ve 1000 kullanıcıda istekler kuyrukta bekliyor ve yanıt süresi uzuyor.

**Darboğaz** (500 kullanıcıda sayfa bazında ölçüm):

| Adım | Ortalama | p95 |
|---|---|---|
| Giriş isteği | 1,07 sn | 2,91 sn |
| Bildirimler | 801 ms | 1,52 sn |
| Taleplerim | 769 ms | 1,55 sn |
| Giriş sayfası | 233 ms | 954 ms |
| Çıkış | 165 ms | 547 ms |

<<<<<<< HEAD
En pahalı adım giriştir: şifre `password_hash` ile doğrulanır (bilerek yavaş bir algoritma) ve kullanıcı tablosuna son giriş zamanı yazılır. Aşama 2'de liste sayfalarında her istek ilgili JSON tablosunun tamamını okuyordu; yazmalar tablo kilidiyle sıraya girer. Aşama 3'te MySQL'e geçişle (dizinli sorgu, satır kilidi) liste sayfalarının bu yükte hızlanması beklenir; şifre doğrulamasının maliyeti güvenlik gereğidir.
=======
En pahalı adım giriştir: şifre `password_hash` ile doğrulanır (bilerek yavaş bir algoritma) ve kullanıcı tablosuna son giriş zamanı yazılır. Liste sayfalarında her istek ilgili JSON tablosunun tamamını okur; yazmalar tablo kilidiyle sıraya girer. Aşama 3'te MySQL'e geçişle (dizinli sorgu, satır kilidi) liste sayfalarının bu yükte hızlanması beklenir; şifre doğrulamasının maliyeti güvenlik gereğidir.
>>>>>>> origin/main

## 8. Bulunan hatalar

Bu aşamada bulunan ve düzeltilen hatalar; her biri için önce hatayı gösteren test yazıldı, sonra bütün takım yeniden çalıştırıldı:

| Hata | Bulan | Test |
|---|---|---|
| UTC ile verilen başlangıçta SLA bitişi 2 saat kayıyordu | SLA-010 | `SlaEdgeCasesTest::test_utc_input_gives_same_moment_as_local_input` |
| Personel SLA'sı dolmuş talebe yanıt yazabiliyordu (FR-60) | SLA-036 | `TicketServiceTest::test_agent_cannot_reply_to_breached_or_resolved` |
| Çözüm işe yaramadığında başka personel istenemiyordu (FR-63/64) | RES-011 | `ResolutionTest::test_asking_for_another_agent_escalates_to_next_level` |
| Müşteri hesapları pasif yapılamıyordu (FR-33) | SRS karşılaştırması | `CustomerAccountsTest` |
| Rapor 200, bildirimler sınırsız satır gösteriyordu (NFR-33) | SRS karşılaştırması | `PaginationTest` |
| Soru beklerken çözülen ya da aktarılan talepte SLA duraklaması kapanmıyordu | Kod incelemesi | `ReviewFixesTest::test_escalation_ends_question_pause`, `test_closed_ticket_is_not_touched_when_question_time_ends` |
| Yanıtsız soruda SLA, izlemenin çalıştığı andan devam ediyordu | Kod incelemesi | `ReviewFixesTest::test_unanswered_question_resumes_from_reply_due_time` |
| SLA uyumunda soru nedeniyle duran süre personelin aleyhine sayılıyordu | Kod incelemesi | `ReviewFixesTest::test_paused_time_does_not_count_against_sla_compliance` |
| Yeniden aktif yapılan personel bir dakika içinde yine pasif oluyordu | Kod incelemesi | `ReviewFixesTest::test_reactivated_staff_is_not_deactivated_again` |
| Devralan personelin puanı öncekinin retleriyle düşüyordu | Kod incelemesi | `ReviewFixesTest::test_score_of_receiving_agent_ignores_previous_rejections` |
| Geri yükleme kilitsizdi ve yöneticisiz ya da çok büyük yedeği kabul ediyordu | Kod incelemesi | `ReviewFixesTest::test_restore_rejects_*` |
<<<<<<< HEAD
| İzleme ve giriş, aradaki başka değişikliği eski veriyle ezebiliyordu | Kod incelemesi | `MysqlUserRepositoryTest::test_record_login_writes_only_last_login` |
=======
| İzleme ve giriş, aradaki başka değişikliği eski veriyle ezebiliyordu | Kod incelemesi | `JsonUserRepositoryTest::test_record_login_writes_only_last_login` |
>>>>>>> origin/main

Açık kalan küçük bulgular: giriş kilidinin istemci bazlı olmaması ve deneme kayıtlarının budanmaması; takvim dosyasında yalnız ilk molanın alınması; personel güncellemesinde kapasite hatası olsa da ad değişikliğinin kaydedilmesi; yöneticinin pasif müşteri adına talep açabilmesi.

## 9. Test edilemeyenler

<<<<<<< HEAD
- SQL Injection, veritabanı bağlantısı, migration ve JSON'dan MySQL'e aktarım: Aşama 2 sonunda kapsam dışıydı; Aşama 3'te yapıldı (aşağıdaki Aşama 3 bölümü ve `docs/guvenlik.md`).
- OWASP ZAP ve Burp Suite taraması: yapılmadı.
- Firefox ve Safari: denenmedi; Chromium tabanlı tarayıcıda 375, 768 ve 1920 piksel genişlikte 20 ekran denetlendi, yatay taşma yok.
- 5 kullanıcılı kullanılabilirlik denemesi (NFR-36): yapılmamıştır.

---

## Aşama 3 — MySQL/MariaDB test sonuçları

**Ortam:** PHP 8.3.6, MariaDB 10.11, PHPUnit 11.5. Testler canlı veritabanından ayrı olan `destek_talebi_test` veritabanında çalışır; her testten önce tablolar boşaltılır (`tests/Support/TestDatabase.php`).

| Çalıştırma | Sonuç |
|---|---|
| `php vendor/bin/phpunit` (Unit + Feature) | **447 test, 2723 doğrulama: 446 geçti, 1 atlandı, 0 hata, 0 başarısız** (yaklaşık 2 dk 33 sn) |
| `php vendor/bin/phpstan analyse` | Hata yok |
| Uçtan uca elle deneme: veritabanı silinip `php bin/kur.php` ile sıfırdan kurulum, ardından `php -S` ile çalıştırma | Yönetici (`/yonetici`, `/yonetici/rapor`, `/yonetici/ozet`, `/kanban`), personel (`/personel/talepler`, `/havuz`, `/kanban`) ve müşteri (`/talepler`, `/talepler/yeni`) girişleri 302 ile yönlendirdi; dokuz sayfanın hepsi 200 döndü |

**Eşzamanlılık (yarış durumu) denemeleri:** `ConcurrencyTest`, ayrı PHP süreçlerini aynı anda başlatarak gerçek MySQL üzerinde çalışır.
- On personel aynı talebi aynı anda alır: yalnız biri başarılı olur, diğerleri `ConflictException` alır (NFR-04).
- Kapasitesi 3 olan personel on talebi aynı anda almaya çalışır: tam 3 talep atanır, 7 talep havuzda kalır (NFR-26).
- `MysqlTicketRepositoryTest`: `assignIfUnassigned` ikinci çağrıda başarısız olur; kapasite aşımı engellenir.
- PERF-012: 10.000 talepli veritabanında rapor filtreleme ve personel istatistiği 5 saniye sınırı içinde tamamlanır.

**Çapraz testte bulunan hatalar ve düzeltmeleri**
1. Yedek indirme ve geri yükleme denetim kaydı `entity_id` alanını boş yazıyordu; şemada `NOT NULL` olduğundan veritabanı hata verirdi → `admin_audit_logs.entity_id` boş değer kabul eder yapıldı.
2. Molasız bir çalışma günü içeren takvim dosyasının içe aktarılması 500 hatası veriyordu (`work_hours.break_start` boş) → mola ve mesai saati alanları boş değer kabul eder yapıldı.
3. `tickets.code`, `tickets.original_deadline` ve `ticket_logs.old_status` alanları bazı kayıtlarda boş geliyordu → şemada boş değer kabul eder yapıldı (`code` için `UNIQUE` kısıtı korunur).
4. `TicketServiceTest` içinde aynı müşteri numarası (`Y000001`) iki kez oluşturuluyordu; JSON deposu bunu fark etmiyordu, `UNIQUE` kısıtı yakaladı → test düzeltildi.
5. Yabancı anahtar kısıtı, gerçekte var olmayan kimliklerle talep ve eskalasyon kaydı yazan dört özellik testini ortaya çıkardı → testler gerçek kullanıcılarla çalışacak biçimde düzeltildi.
6. Aşama 2'den kalan tutarsızlıklar: son kod değişikliğinde (30.11.2026) ek dosya türlerinden PDF çıkarılmıştı; iki test ve bazı arayüz etiketleri hâlâ PDF'ten söz ediyordu → testler ve etiketler koda (SRS FR-02) uyarlandı. PHPStan'ın bildirdiği bir eksik tür bildirimi (`PriorityService::build`) giderildi.

**Bilinen eksikler**
- `SubcategoryAndFieldTypesTest::test_subcategory_is_created_under_parent_and_listed_with_path` **atlanmıştır**: alt kategori oluşturma özelliği yönetici ekranından kaldırılmıştır (son kod değişikliği). Özellik geri açılırsa test yeniden etkinleştirilmelidir.
- Depo birim testlerinde (`tests/Unit`) yabancı anahtar denetimi kapalıdır, çünkü bu testler sahte kimlikli kayıt yazar. Yabancı anahtarlar özellik testlerinde (`tests/Feature`, denetim açık), şema kurulumunda ve uçtan uca denemede çalışır.
- Testler MariaDB 10.11 üzerinde çalıştırılmıştır; MySQL 8 üzerinde ayrıca denenmemiştir.
- Ağ üzerinden eşzamanlı kullanıcı yükü (k6/JMeter) ve OWASP ZAP gibi güvenlik tarayıcıları Aşama 3'te çalıştırılmamıştır.
- Firefox ve Safari'de arayüz denemesi yapılmamıştır (yukarıdaki Aşama 2 bölümüyle aynı).
=======
- SQL Injection, veritabanı bağlantısı, migration ve JSON'dan MySQL'e aktarım: Aşama 3.
- OWASP ZAP ve Burp Suite taraması: yapılmadı.
- Firefox ve Safari: denenmedi; Chromium tabanlı tarayıcıda 375, 768 ve 1920 piksel genişlikte 20 ekran denetlendi, yatay taşma yok.
- 5 kullanıcılı kullanılabilirlik denemesi (NFR-36): sunumda yapılabilir.
>>>>>>> origin/main
