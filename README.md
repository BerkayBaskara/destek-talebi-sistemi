# Destek Talebi ve Dinamik SLA Yönetim Sistemi

Bu proje, Core PHP (OOP, PDO) kullanılarak dış bir framework'e (Laravel, Symfony vb.) bağlı kalmadan katmanlı MVC mimarisiyle geliştirilmiş gelişmiş bir IT Hizmet Yönetimi ve Destek Talebi yazılımıdır. 

Proje, dinamik SLA (Hizmet Seviyesi Sözleşmesi) hesaplamaları, puanlama tabanlı personel metrikleri ve katı durum geçiş yönetimi sunar.

> Aşağıdaki özellik listesi projenin tamamını (Aşama 3 dahil) anlatır; veriler MySQL / MariaDB veritabanında tutulur. Özelliklerin durumu "Özellik durumu" tablosundadır.

## Temel Özellikler

- **Dinamik SLA Hesaplama:** Yönetici ekranından yönetilen mesai saatleri ve tatil takvimine göre çalışma dışı saatleri atlayarak dakika hassasiyetinde SLA bitiş tarihi hesaplar.
- **Puanlama:** Personel talepleri tek seferde çözdüğünde tam puan, 2. ve 3. denemelerde azalan puanlar alır. Eskalasyon devirlerinde asıl personel puan kaybederken, devralan personel %20 bonus zorluk puanı kazanır.
- **State ve Observer Desenleri:** Biletlerin durum geçişleri (Bekleniyor -> İşlemde -> Çözüldü -> Kapalı) State deseni ile korunur. SLA süre bitimleri veya yönetici izin girişleri Observer deseni ile dinlenerek anında otomatik eskalasyon tetikler.
- **Havuz ve İzin Yönetimi (Smart Dispatch):** Uygun personel bulunamayan biletler Görev Havuzu'na düşer ve personelde yer açılınca otomatik atanır. İzni olan personeller havuza dahil edilmez. Aynı bileti iki personelin almasını engellemek için veritabanında satır kilidi kullanılır.
- **Sorgulama Hakkı ve Oto-Kapanış:** Personelin çözüme ulaşmak için SLA süresi durdurularak müşteriye en fazla 2 soru sorma hakkı vardır. Çözülen talepler 3 iş günü içinde müşteri yanıtı almazsa otomatik olarak kapanır.
- **Üst Düzey Güvenlik:** Tüm formlarda CSRF Token, PDO ile SQL Injection koruması, XSS çıktı kaçışları (escaping) ve Chromium tabanlı tarayıcılarda doğrulanmış arayüz uyumluluğu bulunur. Müşteriler şifrelerini "Gizli Soru" mantığıyla sıfırlayabilir.

## Kullanılan Teknolojiler ve Mimari

- **Dil:** PHP 8.2+ (Strict Types, ES6+ JS, HTML5, CSS3)
- **Veritabanı:** MySQL / MariaDB (3NF Normalizasyon)
- **Mimari:** Model-View-Controller (MVC) Katmanlı Mimari
- **Tasarım Desenleri:** Repository, State, Observer
- **Standartlar:** PSR-4 (Autoloading), PSR-12 (Coding Style)
- **Test ve Analiz:** PHPUnit (Birim Testleri), PHPStan (Statik Kod Analizi)

## Klasör Yapısı

```text
destek-talebi-sistemi/
├── bin/               # Komut satırı betikleri (örnek veri, yönetici hesabı)
├── database/          # Veritabanı dosyaları (Migration ve Seed betikleri)
├── docs/              # Dokümantasyon klasörü
│   ├── asama-2/       # Aşama 2 tasarım belgesi ve uygulama planı
│   ├── images/        # Proje içi kullanılan görseller
│   ├── wireframes/    # Arayüz taslakları (Wireframe çizimleri)
│   ├── ai-gunlugu.md  # Yapay zeka kullanım günlüğü
│   ├── izlenebilirlik.md # Gereksinim → test tablosu
│   ├── srs.md         # Yazılım Gereksinim Şartnamesi
│   ├── surec-raporu.md # Aşama 2 ve Aşama 3 süreç raporu
│   └── tasarim.md     # Tasarım ve mimari belgesi
├── public/            # Dışa açık klasör (index.php, CSS, JS, görseller)
├── src/               # Uygulama kaynak kodları
│   ├── Controller/    # Gelen HTTP isteklerini karşılayan kontrolcüler
│   ├── Model/         # Veritabanı tablolarını temsil eden varlık sınıfları
│   ├── Repository/    # Veri erişim arayüzleri ve sınıfları (MySQL)
│   └── Service/       # İş mantığı, SLA, oyunlaştırma ve eskalasyon kuralları
├── config/            # database.php (MySQL ayarı: root / şifresiz)
├── storage/           # Takvim yapılandırması, yüklenen bilet ekleri, yedekler
├── tests/             # PHPUnit birim ve uçtan uca (feature) testleri
├── vendor/            # Composer bağımlılıkları ve otomatik yükleyici
├── views/             # Arayüz şablonları (HTML, formlar, Kanban vb.)
├── .gitignore         # Git tarafından takip edilmeyecek kural listesi
├── composer.json      # Proje bağımlılıkları ve PSR-4 ayarları
├── composer.lock      # Kurulan bağımlılıkların versiyon kilit dosyası
└── README.md          # Kurulum talimatları ve proje özeti
```

## Özellik durumu

Aşama 2'de veriler `storage/data/*.json` dosyalarındaydı. **Aşama 3'te** bu depo MySQL/MariaDB'ye taşındı: `src/Repository/Mysql/*` sınıfları `StoreInterface` → `PdoStore` (PDO, hazır ifadeler, işlem + `SELECT … FOR UPDATE` kilidi) üzerinden çalışır; servisler ve arayüz değişmedi.

| Gereksinim | Durum |
|---|---|
| FR-01 talep formu, FR-02 ek dosya, FR-03 akıllı öncelik, FR-04 otomatik atama, FR-05 SLA hesabı, FR-06 State, FR-07 %80/%100 uyarı, FR-09 AJAX Kanban, FR-19 durum geçmişi | Tamamlandı |
| Kayıt / giriş / gizli soruyla şifre sıfırlama, 3 rol, arama + filtre, özet rapor | Tamamlandı |
| Sistem Yapılandırması: site ayarları ve logo, kategoriler, öncelik seviyeleri ve anahtar kelimeler, SLA tablosu (FR-10), çalışma takvimi ve tatiller (FR-11, FR-13), personel hesapları, aktif/pasif durum ve kapasite, denetim kaydı | Tamamlandı |
| Görev Havuzu: uygun personel yoksa talep bekler, yer açılınca otomatik atanır; "Üzerime Al" kapasiteye uyar | Tamamlandı |
| Kategori bazlı personel hiyerarşisi ve personel izinleri; hiyerarşiye göre atama | Tamamlandı |
| SLA aşımı kuralı: müşteriye sorulur ("aynı personelle devam" / "sorun çözüldü"), bekleme süresi, ek SLA, üst seviyeye eskalasyon (FR-08, FR-14) | Tamamlandı |
| Çözüm onayı ("İşe yaradı" / "İşe yaramadı, aynı personelle devam" / "İşe yaramadı, başka personel istiyorum"), 3. retten sonra eskalasyon, yanıtsız çözümün otomatik tamamlanması, manuel eskalasyon, yöneticinin elle ataması, "çözülemedi" kapanışı | Tamamlandı |
| Personelin müşteriye soru sorması (SLA durur, sınır ayarlı), SLA süresi dolan talebe personel yanıtının engellenmesi (FR-22, FR-60) | Tamamlandı |
| Uygulama içi bildirimler (çan), 6 karakterli talep kodu, işlem geçmişi (Günlük) | Tamamlandı |
| Ayrıntılı rapor, eskalasyon kayıtları ve CSV, kategoriye özel ek alanlar (metin, sayı, tarih, seçim, e-posta), dosya sınırları, güvenlik soruları, giriş ve şifre sıfırlama deneme sınırı, veri yedeği indirme ve geri yükleme | Tamamlandı |
| Personel puanı (FR-15), yöneticinin talep açması (FR-16), müşteri hesaplarının aktif/pasif yapılması (FR-33), özel günler ve takvim dosyası yükleme (FR-13) | Tamamlandı |
| MySQL şeması, hazır veri, JSON'dan aktarım (`bin/json-tasi.php`), yedek/geri yükleme (DB üzerinde) | Tamamlandı (Aşama 3) |

Ayrıntılar: `docs/asama-2/tasarim-belgesi.md` (tasarım), `docs/asama-2/uygulama-plani.md` (uygulama planı), `docs/izlenebilirlik.md` (gereksinim → test), `docs/test-senaryolari.md` (test senaryosu → test), `docs/test-raporu.md` (test raporu), `docs/test-sonuclari.md` (test başına sonuç).

## Kurulum (MySQL / MariaDB)

**Gereksinimler**

| Gereken | Sürüm / not |
|---|---|
| PHP | 8.2 veya üstü; eklentiler: `pdo_mysql`, `mbstring`, `gd`, `fileinfo`, `zip` (XAMPP/WAMP'ta hepsi hazır gelir) |
| MySQL veya MariaDB | MySQL 8.0+ / MariaDB 10.4+ (InnoDB, JSON sütunu ve CHECK kısıtı kullanılır) |
| Composer | **Gerekmez**: `vendor/` klasörü pakete dahildir. (Sıfırdan kurmak isterseniz `composer install`.) |

**Veritabanı ayarı:** `config/database.php` — varsayılan **kullanıcı `root`, şifre YOK**, sunucu `127.0.0.1:3306`, veritabanı adı `destek_talebi`
(XAMPP/WAMP varsayılanı; ayrıca bir şey yapmanız gerekmez). Başka bir sunucu için ortam değişkenleri kullanılır, dosyaya şifre yazılmaz:

```bash
DB_HOST=127.0.0.1 DB_PORT=3306 DB_NAME=destek_talebi DB_USER=kullanici DB_PASS=sifre php bin/kur.php   # ayar örneği
```

### Windows'ta tek tıkla (WAMP / XAMPP)

WAMP'ı başlatın (simge yeşil olmalı), ardından proje klasöründeki **`baslat.bat`** dosyasına çift tıklayın. Dosya:

1. PHP'yi bulur (`C:\wamp64\bin\php\php8*`, `C:\xampp\php` ya da sistem yolu; PHP 8.2+ denetlenir),
2. veritabanı sunucusunu sırayla 3306, 3307 ve 3308 portlarında arar (WAMP'ta MySQL ile MariaDB farklı portlarda olabilir),
3. veritabanı boşsa `bin/kur.php` ile şemayı ve hazır veriyi kurar (kuruluysa veriye dokunmaz; sıfırdan kurmak için `baslat.bat sifirla`),
4. uygulamayı başlatır ve tarayıcıda `http://localhost:8000` adresini açar.

**`veritabani-ac.bat`** veritabanını görmek için WAMP ana sayfasını açar ve phpMyAdmin girişinde seçilecek sunucuyu ve portu yazar (kullanıcı `root`, parola boş).

### Hızlı kurulum (3 adım)

1. XAMPP/WAMP'ta **MySQL'i başlatın** (Start).
2. Proje klasöründe terminal açıp çalıştırın — veritabanını oluşturur, tabloları kurar, **hazır örnek veriyi yükler** (tekrar çalıştırılabilir: her seferinde sıfırdan kurar):

```bash
php bin/kur.php
```

3. Uygulamayı başlatın ve tarayıcıda `http://localhost:8000` adresini açın:

```bash
php -d upload_max_filesize=50M -d post_max_size=160M -S localhost:8000 -t public public/index.php
```

> Adım 2 atlanırsa, veritabanı yoksa ya da boşsa uygulama ilk istekte şemayı ve hazır veriyi kendisi kurar; MySQL kapalıysa açıklayıcı bir hata sayfası gösterilir.

### Veritabanı dosyaları ve çalıştırma sırası (`database/`)

| Sıra | Dosya | Görevi |
|---|---|---|
| 1 | `database/schema.sql` | Veritabanını ve 21 tabloyu (anahtarlar, yabancı anahtarlar, CHECK/UNIQUE kısıtları) oluşturur. |
| 2 | `database/seed.sql` | Hazır örnek veri: 9 kullanıcı (yönetici, personel, müşteri), 4 kategori, 28 talep (tüm durumlarda), 42 yanıt, 82 bildirim, işlem geçmişi, eskalasyon, izin, tatil vb. (toplam 353 satır) |
| — | `database/migrations/` | Aşama 2 → 3 geçiş notları (`001-json-den-mysql-e.md`); veri taşıma betiği `bin/json-tasi.php` |
| — | `database/eski-json/` | Aşama 2'de kullanılan JSON verisi (`bin/json-tasi.php` için taşıma kaynağı; uygulama bu klasörü kullanmaz) |

Elle kurmak isterseniz (phpMyAdmin / mysql istemcisi): `mysql -u root < database/schema.sql` ardından `mysql -u root destek_talebi < database/seed.sql`.

| Betik | Ne yapar |
|---|---|
| `php bin/kur.php [--bos]` | Şema + hazır veri kurar (`--bos`: yalnız boş tablolar) |
| `php bin/baglanti-bul.php` | Veritabanı sunucusunu 3306/3307/3308 portlarında arar (`baslat.bat` kullanır) |
| `php bin/seed.php [--sql]` | Örnek veriyi DemoSeeder ile sıfırdan üretir (tarihler "şimdi"ye göre; `--sql` ile `seed.sql` de yenilenir) |
| `php bin/seed-uret.php` | Veritabanındaki mevcut veriyi `database/seed.sql` dosyasına yazar |
| `php bin/json-tasi.php [klasör]` | Aşama 2 JSON verisini MySQL'e taşır (JSON → DB geçişi) |
| `php bin/create-admin.php <ad> <soyad> <şifre>` | Yeni yönetici hesabı (web'den açılamaz) |
| `php bin/sla-monitor.php` | Zamana bağlı SLA kurallarını elle çalıştırır (uygulama açıkken kendiliğinden de çalışır) |

**SLA denetimi:** zamana bağlı kurallar (aşım sorusu, bekleme sonunda eskalasyon, çözüm onayının otomatik tamamlanması) uygulama açıkken her istekte en fazla dakikada bir çalışır; cron gerekmez.

**Şifre kuralı:** en az 8 karakter; en az bir harf, bir rakam ve bir noktalama işareti.

**WAMP/XAMPP (Apache):** bir sanal host oluşturup `DocumentRoot`'u projenin `public/` klasörü yapın (`public/.htaccess` istekleri `index.php`'ye yönlendirir; `mod_rewrite` ve `AllowOverride All` gerekir). Yerleşik `php -S` sunucusu bunsuz çalışır.

### Örnek giriş hesapları (şifre hepsi için: `Destek2026!`)

| Rol | Numara | Ad |
|---|---|---|
| Yönetici | Y000001 | Selin Arslan |
| Personel | P000001, P000002, P000003 | Zeynep Kaya, Murat Demir, Elif Şahin |
| Müşteri | M100001 – M100005 | Ahmet Yılmaz, Ayşe Çelik, Mehmet Öztürk, Fatma Aydın, Can Koç |

Gizli sorunun cevabı (şifre sıfırlama denemesi için): `pamuk`. Rapor ekranı: yönetici olarak giriş → **Ayrıntılı Rapor** (`/yonetici/rapor`) ve **Özet** (`/yonetici/ozet`).

### Testler

Testler ayrı bir test veritabanında (`destek_talebi_test`) çalışır; canlı veriye dokunmaz (MySQL açık olmalı, kullanıcı root/şifresiz):

```bash
php vendor/bin/phpunit
php vendor/bin/phpstan analyse
```

Yük testi (k6; sunucu ve hazır veri açıkken, yazma testi veritabanına talep ekler, sonra `php bin/kur.php` ile sıfırlayın):

```bash
k6 run -e BASE=http://localhost:8000 -e VUS=100 tests/Load/k6-yuk-testi.js     # okuma: giriş, liste, bildirim
k6 run -e BASE=http://localhost:8000 -e VUS=50 tests/Load/k6-yazma-testi.js    # yazma: eşzamanlı talep açma
```

Ayrıntılı sonuçlar (birim/özellik testleri, k6 yük testi, OWASP ZAP güvenlik taraması) ve bilinen eksikler: `docs/test-raporu.md`.

### Sistem Yapılandırması (yönetici paneli)

Yönetici menüsündeki **Sistem Yapılandırması** ekranından:

- **Site Ayarları:** site başlığı, logo (PNG/JPG, en fazla 1 MB), herkese açık ana sayfanın başlığı, metni ve görseli, gönderilecek bildirim türleri, personelin varsayılan kapasitesi.
- **Kategoriler** ve **Öncelikler:** ekleme, ad değiştirme, aktif/askıya alma (silme yok; eski talepler bozulmaz). Önceliklerin sırası, varsayılan SLA süresi ve anahtar kelimeleri buradan düzenlenir.
- **SLA Süreleri:** kategori × öncelik tablosu (iş saati). Boş hücrede önceliğin varsayılan süresi kullanılır.
- **Çalışma Takvimi:** çalışma günleri, mesai ve öğle arası saatleri, resmi tatiller, özel günler (yarım gün ya da hafta sonu çalışma günü gibi o güne özel mesai saatleri; kapalı gün tatil olarak eklenir), aylık görünüm, JSON takvim dosyası yükleme; değişikliğin açık taleplere uygulanıp uygulanmayacağı seçilir.
- **Güvenlik ve Oturum:** hatalı giriş deneme sınırı, engel süresi, hareketsizlikte oturum kapanma süresi, uzun süre giriş yapmayan personelin pasif yapılması.
- **Personel:** personel hesabı açma, ad soyad düzeltme, aktif/askıya alma ve kapasite.
- **Müşteriler:** müşteri arama, aktif/askıya alma (pasif müşteri giriş yapamaz).
- **Personel Hiyerarşisi** ve **Personel İzinleri:** her kategoride personelin seviyesi (1 ilk basamak); izinli personel yeni talep almaz.
- **SLA Süreleri** sayfasındaki kurallar: müşteri kararı için bekleme (varsayılan 1 iş günü; 0 = hemen eskalasyon), ek SLA oranı (varsayılan %33), çözüm onayı için otomatik tamamlama süresi (varsayılan 3 iş günü), personelin soru sınırı (varsayılan 2) ve müşterinin soruya yanıt süresi.
- **Site Ayarları** sayfasındaki dosya sınırları ve güvenlik soruları; **Veri Yedeği** (zip indirme ve geri yükleme; geri yüklemeden önce otomatik yedek alınır).
- **Kategoriler** sayfasında kategoriye özel ek talep alanları. Yönetici menüsünde **Ayrıntılı Rapor** (filtre + CSV).
- **Denetim Kaydı:** yöneticilerin yaptığı son 100 değişiklik (eski ve yeni değerleriyle).

Yapılan değişiklikler yeni taleplere uygulanır. Takvim değişikliğinin açık taleplerin SLA bitişine de uygulanması Çalışma Takvimi ekranından seçilir.

### Yapılandırma dosyaları (`storage/config/`)

- `calendar.json`: örnek verinin ilk takvimi (mesai, öğle arası, 2026–2027 resmi tatilleri). `php bin/seed.php` bu dosyayı takvim tablolarına aktarır; sonrasında takvim yönetici ekranından düzenlenir. Takvim verisi okunamazsa sistem varsayılan mesaiye (Pzt–Cum 09:00–18:00, öğle 12:00–13:00) döner.
- Ek dosya sınırları artık yönetici ayarındadır (Site Ayarları → Dosya sınırları).

## Veritabanı notları

- ER diyagramına eklenen alanlar: `tickets.title`, `tickets.customer_priority`, `tickets.resolved_at`, `users.surname`. Talep açıklaması `replies` tablosuna ilk mesaj olarak yazılır.
- Aşama 2 sürecinde eklenen tablolar: `category_staff` (hiyerarşi), `staff_leaves`, `escalations`, `notifications`, `ticket_activities` (işlem geçmişi), `category_fields`, `attempts`, `runtime_state`. Bilete eklenen alanlar: `code`, `original_deadline`, `previous_agent_id`, `hold_until`, `closure_reason`, `breach_handled_at`, `awaiting_admin`, `extra_fields`.
- Yapılandırma için eklenen tablolar: `system_settings` (anahtar/değer), `admin_audit_logs` (yalnız ekleme), `priorities` (ad, sıra, varsayılan SLA, aktiflik, anahtar kelimeler), `work_hours` (7 gün), `holidays`. Eklenen alanlar: `users.active`, `users.capacity`, `categories.active`. `tickets.priority` ve `tickets.customer_priority`, `priorities.rank` ile eşleşir; öncelikler yönetici tarafından değiştirilebildiği için bu bağ uygulama katmanında denetlenir.
- Eşzamanlılık: `TicketRepositoryInterface::assignIfUnassigned` ve `saveIfStatus` koşullu güncellemedir; uygulanan sorgular `UPDATE ... WHERE agent_id IS NULL AND status = 'pending'` ve `WHERE status = ?` biçimindedir; işlem içinde `SELECT ... FOR UPDATE` kilidi kullanılır.
- Observer: `TicketService` olayları (`ticket_created`, `status_changed`, `customer_replied` ...) yayınlar; `TicketLogObserver`, `TicketActivityObserver`, `NotificationObserver` ve `EscalationObserver` `src/Kernel.php` içinde `attachObserver` ile eklenir.