# Aşama 2 Tasarımı — Veritabanısız (JSON) Geliştirme

**Tarih:** 2026-11-09 · **Sorumlu:** Yusuf Taha Aydın · **Teslim:** 11 Kasım 2026
<<<<<<< HEAD
**Dayanak:** `docs/srs.md`, `docs/tasarim.md`, `docs/images/*`, `docs/wireframes/*`, ödev yönergesi ("Öğrenci Kılavuzu" ve "Proje Konuları ve Beklentiler" belgeleri).

## 1. Amaç ve neden

Ödev takviminde Aşama 2, veritabanı kullanılmadan (JSON ile) geliştirme aşamasıdır: sistem, veriler JSON dosyalarında tutularak uçtan uca çalışır hale gelir. Aşama 3'te yalnız repository sınıfları PDO + MySQL ile değiştirilecek, testler aynı kalacaktır. Bu yüzden Aşama 2'nin asıl hedefi iki şeydir:

1. **Çekirdek problemin çözülmüş ve test edilmiş olması:** mesai saatine, öğle arasına ve resmi tatillere duyarlı SLA hesabı (ödev yönergesindeki örnek: Cuma 17:30'da açılan 4 saatlik talebin son zamanı Pazartesi öğleden sonra).
2. **Aşama 3'e temiz devir:** katmanlar ve repository arayüzleri öyle kurulur ki Aşama 3'te yalnız `Mysql*Repository` sınıfları yazılır ve Aşama 3 özelliklerini (eskalasyon, raporlar vb.) hazır olay noktalarına takar.

=======
**Dayanak:** `docs/srs.md`, `docs/tasarim.md`, `docs/images/*`, `docs/wireframes/*`, hocanın "Öğrenci Kılavuzu" ve "Proje Konuları ve Beklentiler" belgeleri (proje 15).

## 1. Amaç ve neden

Hocanın takviminde Aşama 2 "veritabanısız geliştirme"dir: sistem, veriler JSON dosyalarında tutularak uçtan uca çalışır hale gelir. Aşama 3'te yalnız repository sınıfları PDO + MySQL ile değiştirilecek, testler aynı kalacaktır. Bu yüzden Aşama 2'nin asıl hedefi iki şeydir:

1. **Çekirdek problemin çözülmüş ve test edilmiş olması:** mesai saatine, öğle arasına ve resmi tatillere duyarlı SLA hesabı (hocanın örneği: Cuma 17:30'da açılan 4 saatlik talebin son zamanı Pazartesi öğleden sonra).
2. **Aşama 3'e temiz devir:** katmanlar ve repository arayüzleri öyle kurulur ki Boran yalnız `MySql*Repository` sınıflarını yazar ve Aşama 3 özelliklerini (eskalasyon, raporlar vb.) hazır olay noktalarına takar.

İş bölümü: Aşama 2'nin tamamı Yusuf'ta, Aşama 3 etiketli işler BoranKoc'ta.
>>>>>>> origin/main

## 2. Hedefler

**Aşama 2 issue'ları (milestone "Sunum 2"):**

| Issue | Gereksinim | Kısa tanım |
|---|---|---|
| #45 | FR-01 | Kategori, öncelik, başlık, mesaj alanlı talep formu |
| #24 | FR-02 | Ek dosya: JPG, PNG, PDF, MP4, WebM; MIME ve boyut kontrolü |
| #25 | FR-03 | Anahtar kelimeyle akıllı (gölge) öncelik |
| #26 | FR-04 | Ortak havuz ve en az iş yüklü personele otomatik atama |
| #27 | FR-05 | Mesai, öğle arası ve tatile duyarlı SLA bitiş zamanı |
| #28 | FR-06 | State deseniyle durum geçişlerinin kısıtlanması |
| #29 | FR-07 | SLA'nın %80'inde sarı, %100'ünde kırmızı uyarı |
| #31 | FR-09 | AJAX, sürükle-bırak personel Kanban panosu |
| #41 | FR-19 | Talep detayında kronolojik durum geçmişi |

<<<<<<< HEAD
**Issue'da olmayan ama gerekli olanlar (ödev yönergesindeki ortak şartlar):**
=======
**Issue'da olmayan ama gerekli olanlar (hocanın ortak şartları):**
>>>>>>> origin/main

- Kayıt, giriş, çıkış, gizli soruyla şifre sıfırlama; 3 rol; her işlemde yetki kontrolü.
- Router, controller, service, repository, view katmanları; tek giriş noktası.
- Güvenlik: `password_hash`, çıktı kaçışı, CSRF jetonu, `session_regenerate_id`, güvenli dosya yükleme.
- Müşteri ile personel arasında yanıtlaşma (US-04, US-10).
- Arama ve filtre (Taleplerim ekranı).
<<<<<<< HEAD
- **Aşama 2 özet ekranı** (ödev yönergesindeki şart; genel rapor FR-12 Aşama 3'tedir).
=======
- **Aşama 2 özet ekranı** (hocanın "en az bir rapor ekranı" şartı; genel/final rapor FR-12 Boran'da).
>>>>>>> origin/main
- Seed betiğiyle yüklenen yeterli örnek veri.
- 375 px'te yatay kaydırmasız arayüz, anlaşılır başarı/hata mesajları, hatalı formda girilen değerlerin korunması.
- Çekirdek için en az 10 PHPUnit testi, PHPStan 0 hata, gereksinim-test izlenebilirlik tablosu, kurulum talimatlı README.

<<<<<<< HEAD
## 3. Hedef dışı (Aşama 3)
=======
## 3. Hedef dışı (Aşama 3, Boran)
>>>>>>> origin/main

MySQL/PDO repository'leri, migration ve seed SQL; FR-08 otomatik eskalasyon; FR-10 SLA kural yönetimi ekranı; FR-11 tatil takvimi ekranı; FR-12 genel SLA raporu; FR-13 mesai saatlerinin yönetici ekranından düzenlenmesi; FR-14 ek süre; FR-15 puan sistemi; FR-16 yöneticinin talep açması; FR-17 3 iş günü oto-kapanış; FR-18 bildirimler; FR-20 izinli personeli atamadan çıkarma; FR-21 ret sayacı ve 3 hak kuralı; FR-22 personel soru hakkı.

Bu özellikler için Aşama 2'de yalnız **takılma noktaları** bırakılır: alanlar (`attempt_count`, `agent_question_count`, `earned_points`, `is_question`), Observer olayları ve repository arayüzleri.

## 4. Anti-hedefler (çalışsa bile başarısızlık sayılacaklar)

<<<<<<< HEAD
- İş mantığının controller'a veya görünüme sızması.
=======
- İş mantığının controller'a veya görünüme sızması (hoca bunu yapay zekânın sık hatası olarak sayıyor).
>>>>>>> origin/main
- Aşama 3'e geçişte servislerin veya testlerin değişmesini gerektiren bir repository tasarımı.
- Sunumda açıklanamayacak karmaşıklıkta kod. Kod sade, yorumları yerinde Türkçe olmalı.
- Herhangi bir framework veya framework'e özgü kod (Laravel, Symfony vb.).
- Tarayıcıdan gelen tarih, süre veya durum bilgisine güvenmek.

## 5. Kısıtlar

- PHP 8.2+ (geliştirme ortamı WAMP PHP 8.3.28), Composer PSR-4 (`App\` → `src/`), PSR-12, namespace.
- Framework yok. Harici çalışma zamanı kütüphanesi yok; yalnız geliştirme bağımlılıkları PHPUnit 11 ve PHPStan 2.
<<<<<<< HEAD
- Klasör yapısı ödev yönergesindeki şablondur: `public/`, `src/{Controller,Service,Repository,Model}`, `views/`, `database/`, `tests/`, `docs/`, ek olarak mevcut `storage/`.
- Tarayıcıdan yalnız `public/` erişilebilir.
- Saat dilimi sabit `Europe/Istanbul` (SRS risk listesi).
- Durum akışı SRS'teki gibi; ödev yönergesindeki adlara yalnız eşleme yapılır.
=======
- Klasör yapısı hocanın şablonu: `public/`, `src/{Controller,Service,Repository,Model}`, `views/`, `database/`, `tests/`, `docs/`, ek olarak mevcut `storage/`.
- Tarayıcıdan yalnız `public/` erişilebilir.
- Saat dilimi sabit `Europe/Istanbul` (SRS risk listesi).
- Durum akışı SRS'teki gibi; hocanın adlarına yalnız eşleme yapılır.
>>>>>>> origin/main
- İzinli ek türleri: JPG, PNG, PDF, MP4, WebM.
- Kayıt: ad, soyad, şifre, gizli soru ve cevabı; e-posta/SMS yok.

## 6. Yaklaşımlar

<<<<<<< HEAD
Ödev şartlarına uymak kaydıyla değerlendirilen seçenekler ve seçilenler:
=======
Hocanın şartlarına uymak kaydıyla değerlendirilen seçenekler ve seçilenler:
>>>>>>> origin/main

### 6.1 Arayüz

| Seçenek | Artı | Eksi |
|---|---|---|
<<<<<<< HEAD
| **A. Sunucuda üretilen PHP görünümleri + yalnız gereken yerde küçük JavaScript (seçildi)** | Ödevdeki "view katmanı" şartına birebir uyar; PRG ve form değerlerinin korunması kolay; az JavaScript, açıklaması kolay | Kanban dışındaki sayfalar tam sayfa yenilenir |
| B. JSON API + tek sayfalık JavaScript uygulaması | Akıcı arayüz | View katmanı boşalır; JavaScript yükü ve JavaScript yükü ve zaman planı açısından riskli; CSRF/oturum işleri karmaşıklaşır |

AJAX yalnız ödev yönergesinin ve SRS'in istediği yerde kullanılır: Kanban sürükle-bırak (FR-09) ve SLA geri sayımının yenilenmesi.
=======
| **A. Sunucuda üretilen PHP görünümleri + yalnız gereken yerde küçük JavaScript (seçildi)** | Hocanın "view katmanı" şartına birebir uyar; PRG ve form değerlerinin korunması kolay; az JavaScript, açıklaması kolay | Kanban dışındaki sayfalar tam sayfa yenilenir |
| B. JSON API + tek sayfalık JavaScript uygulaması | Akıcı arayüz | View katmanı boşalır; JavaScript yükü ve süre riski 11 Kasım için fazla; CSRF/oturum işleri karmaşıklaşır |

AJAX yalnız hocanın ve SRS'in istediği yerde kullanılır: Kanban sürükle-bırak (FR-09) ve SLA geri sayımının yenilenmesi.
>>>>>>> origin/main

### 6.2 JSON depolama

| Seçenek | Artı | Eksi |
|---|---|---|
| **A. Her tablo için ayrı JSON dosyası, ortak `JsonStore` sınıfı (seçildi)** | ER diyagramındaki tablolarla birebir; Aşama 3'te tablo tablo geçiş kolay; kilit dosya başına | Birden çok dosyaya dokunan işlemler tek kilitle korunmaz |
| B. Tek `db.json` dosyası | Tek kilitle tüm işlemler atomik | Her işlemde tüm veri okunup yazılır; tablolara karşılık gelmez |

Birden çok dosyaya dokunan işlemler (ör. talebi personele atama + log yazma) için `JsonStore::transaction()` birden fazla dosyayı sabit sırayla kilitler; böylece ölü kilit (deadlock) olmaz.

### 6.3 Kanban sürükle-bırak

Tarayıcının yerleşik HTML5 sürükle-bırak API'si + `fetch` (seçildi). Harici kütüphane (ör. SortableJS) gerekmez; mobilde sürükle-bırak yerine her kartta durum seçme menüsü yedek olarak bulunur (375 px şartı).

## 7. Mimari

```
public/index.php  →  Router  →  Controller  →  Service  →  Repository (arayüz)  →  JsonStore → storage/data/*.json
                                    ↓                ↓
                                  View          Observer olayları
```

- **`public/index.php`:** tek giriş noktası. Oturumu başlatır ve isteği `src/Kernel.php`'ye verir. Kernel nesneleri bağlar (elle yazılmış basit bağımlılık kurulumu, DI kütüphanesi yok), Router'ı çalıştırır ve hataları yakalar.
- **`App\Core\Router`:** HTTP yöntemi + yol kalıbı (`/talepler/{id}`) → `Controller::metod`. İş kuralı içermez.
- **`App\Core\Request` / `Response`, `Session`, `Csrf`, `View`:** küçük yardımcılar. `View::render('tickets/show', [...])` çıktıyı `htmlspecialchars` ile kaçıran `e()` yardımcısını kullanır.
- **Controller'lar** (`src/Controller`): `HomeController`, `AuthController`, `TicketController`, `AttachmentController`, `AgentController` (ortak havuz ve personel listesi), `KanbanController` (JSON döner), `AdminController` (yönetici listesi ve özet rapor).
- **Servisler** (`src/Service`): `AuthService`, `TicketService`, `SlaCalculatorService`, `SlaStatusService` (yüzde/renk/kalan süre), `AssignmentService`, `PriorityDetector`, `AttachmentService`, `ReportService`.
<<<<<<< HEAD
- **Repository arayüzleri** (`src/Repository`): `UserRepositoryInterface`, `TicketRepositoryInterface`, `CategoryRepositoryInterface`, `SlaPolicyRepositoryInterface`, `ReplyRepositoryInterface`, `AttachmentRepositoryInterface`, `TicketLogRepositoryInterface`, `CalendarRepositoryInterface`. JSON uygulamaları `src/Repository/Json/` altında. (`escalations` ve `agent_leaves` arayüzleri Aşama 3'te eklenir.)
=======
- **Repository arayüzleri** (`src/Repository`): `UserRepositoryInterface`, `TicketRepositoryInterface`, `CategoryRepositoryInterface`, `SlaPolicyRepositoryInterface`, `ReplyRepositoryInterface`, `AttachmentRepositoryInterface`, `TicketLogRepositoryInterface`, `CalendarRepositoryInterface`. JSON uygulamaları `src/Repository/Json/` altında. (`escalations` ve `agent_leaves` arayüzleri Aşama 3'te Boran'a ait.)
>>>>>>> origin/main
- **Modeller** (`src/Model`): `User`, `Ticket`, `Category`, `SlaPolicy`, `Reply`, `Attachment`, `TicketLog`, `CalendarConfig`; enum'lar `Role`, `TicketStatus`, `Priority`.
- **Zaman:** `App\Core\Clock\ClockInterface` (`SystemClock`, testlerde `FixedClock`). Hiçbir servis doğrudan `new DateTime()` çağırmaz; böylece SLA ve uyarı testleri tekrarlanabilir.

Sınıf diyagramındaki adlar korunur (`TicketService`, `SlaCalculatorService::calculateWithJson`, `JsonCalendarRepository`, `TicketObserver`, `PendingState`, `TakenState`...). Diyagramda olmayan sınıflar eklenir; diyagramdaki hiçbir sınıf kaldırılmaz.

## 8. Veri (JSON) düzeni

`storage/data/` altında ER diyagramındaki tablo adlarıyla dosyalar: `users.json`, `tickets.json`, `categories.json`, `sla_policies.json`, `replies.json`, `attachments.json`, `ticket_logs.json` ve sayaçlar için `_sequences.json`. Alan adları ER diyagramıyla aynıdır (snake_case), böylece Aşama 3'te sütunlara birebir karşılık gelir. Tarihler ISO 8601 (`2026-11-13T17:30:00+03:00`). Öncelik ER'deki gibi tam sayı: 1 Düşük, 2 Normal, 3 Yüksek, 4 Acil.

<<<<<<< HEAD
**ER diyagramına eklenen alanlar (Aşama 3 migration dosyalarında da yer almalıdır):**
=======
**ER diyagramına eklenen alanlar (Boran'ın Aşama 3 migration'ında da eklemesi gerekir):**
>>>>>>> origin/main

| Tablo | Alan | Neden |
|---|---|---|
| `tickets` | `title` VARCHAR(150) | Talep formunda başlık var (FR-01, wireframe), ER'de yok |
| `tickets` | `customer_priority` INT | Müşterinin seçtiği öncelik; `priority` sistemin etkin önceliği (FR-03) |
| `tickets` | `resolved_at` DATETIME NULL | Son çözüm zamanı; SLA'ya uyum ve ortalama çözüm süresi için |
| `users` | `surname` VARCHAR(100) | Kayıtta ad ve soyad ayrı alınıyor (US-06) |

Talebin açıklaması ayrı bir sütunda tutulmaz: müşterinin ilk mesajı olarak `replies` tablosuna yazılır (ER ile uyumlu).

- `JsonStore`: `all()`, `find(id)`, `insert(row)`, `update(id, row)`, `transaction([dosyalar], callable)`. Okuma paylaşımlı kilit (`LOCK_SH`), yazma özel kilit (`LOCK_EX`); yazma önce geçici dosyaya, sonra `rename` ile (yarım yazılmış dosya kalmaz).
- **Eşzamanlılık (NFR-04):** havuzdaki bir talebi iki personel aynı anda almaya çalışırsa, `TicketService::take()` kilit içinde talebin hâlâ `Talep Bekleniyor` ve sahipsiz olduğunu yeniden kontrol eder; ikinci istek "Bu talep az önce başka bir personel tarafından alındı" hatasıyla reddedilir. Aşama 3'teki karşılığı `SELECT ... FOR UPDATE`.
- `storage/` web kökü dışında; `.gitignore`'a `storage/data/*.json` ve `storage/uploads/*` eklenir (örnek veri seed betiğinden üretilir).

### 8.1 Takvim JSON'u (`storage/config/calendar.json`)

```json
{
  "timezone": "Europe/Istanbul",
  "work_days": {
    "1": {"start": "09:00", "end": "18:00", "breaks": [{"start": "12:00", "end": "13:00"}]},
    "2": {"...": "..."},
    "5": {"start": "09:00", "end": "18:00", "breaks": [{"start": "12:00", "end": "13:00"}]}
  },
  "holidays": ["2026-01-01", "2026-04-23", "2026-05-01", "..."]
}
```

- Anahtarlar ISO gün numarası (1 = Pazartesi … 7 = Pazar). Listede olmayan gün tatildir.
- `holidays`: tam gün resmi tatiller (2026 ve 2027 Türkiye resmi tatilleri seed ile yazılır). Yarım gün arifeler bir sonraki sürümün işi; Aşama 2'de tam gün tatil olarak girilebilir.
- **NFR-07:** dosya yoksa, JSON bozuksa ya da şemaya uymuyorsa `JsonCalendarRepository` kod içindeki varsayılana döner (Pzt–Cum 09:00–18:00, öğle 12:00–13:00, tatil yok) ve durumu hata günlüğüne yazar; sistem çökmez.

## 9. Çekirdek: SLA hesabı (FR-05)

`SlaCalculatorService::calculateWithJson(DateTimeImmutable $start, int $durationMinutes): DateTimeImmutable`

1. Başlangıç mesai dışındaysa (akşam, hafta sonu, tatil, öğle arası) bir sonraki mesai anına ilerlenir.
2. Kalan süre, o günün çalışma aralıklarından (mola çıkarılmış parçalar) sırayla düşülür.
3. Gün biterse sonraki iş gününe geçilir; tatil ve çalışılmayan günler atlanır.
4. Süre tam bir aralığın sonunda biterse bitiş zamanı o anın kendisidir (ör. 18:00).

Karmaşıklık: aşılan gün sayısıyla doğrusal; yüzlerce yıllık tatil verisinde bile milisaniyeler (NFR-01). Tatiller `isset` ile sabit zamanda bakılan bir küme olarak tutulur. Sonsuz döngüye karşı en fazla 3 yıl ileri bakılır, aşılırsa istisna atılır (takvimde hiç iş günü yoksa).

<<<<<<< HEAD
**SLA saati ne zaman başlar ve durur:** SLA, talebin açıldığı anda başlar (FR-05; havuzda beklemek de süreye sayılır). Bitiş zamanı (`deadline`) açılışta bir kez hesaplanır ve Aşama 2'de değişmez (ek süre FR-14, Aşama 3). Talep `resolved` olunca sayaç durur ve `resolved_at` yazılır. "SLA'ya uyuldu mu" sorusu `resolved_at <= deadline` ile cevaplanır. Müşteri çözümü reddederse talep `in_review`'a döner ve sayaç aynı `deadline`'a göre devam eder (çözümde geçen süre için ayrıca duraklatma yapılmaz). `closed` ve `cancelled` taleplerde sayaç gösterilmez.
=======
**SLA saati ne zaman başlar ve durur:** SLA, talebin açıldığı anda başlar (FR-05; havuzda beklemek de süreye sayılır). Bitiş zamanı (`deadline`) açılışta bir kez hesaplanır ve Aşama 2'de değişmez (ek süre FR-14 Boran). Talep `resolved` olunca sayaç durur ve `resolved_at` yazılır. "SLA'ya uyuldu mu" sorusu `resolved_at <= deadline` ile cevaplanır. Müşteri çözümü reddederse talep `in_review`'a döner ve sayaç aynı `deadline`'a göre devam eder (çözümde geçen süre için ayrıca duraklatma yapılmaz). `closed` ve `cancelled` taleplerde sayaç gösterilmez.
>>>>>>> origin/main

**SLA süresi:** `sla_policies` dosyasından `(category_id, priority)` çiftine göre saat cinsinden; bulunamazsa önceliğin varsayılan süresi (Acil 4 sa, Yüksek 8 sa, Normal 16 sa, Düşük 24 sa — iş saati).

**Ortak yardımcı:** `businessMinutesBetween($a, $b)` aynı takvim mantığıyla iki an arasındaki iş dakikasını sayar; `SlaStatusService` bunu kullanır.

**Vaka tablosu (testlerin çekirdeği, en az 10):**

| # | Açılış | Süre | Beklenen bitiş | Neyi gösterir |
|---|---|---|---|---|
| 1 | Pzt 10:00 | 2 sa | Pzt 12:00 | Basit, mola öncesi |
| 2 | Pzt 11:00 | 2 sa | Pzt 14:00 | Öğle arası atlanır |
| 3 | Pzt 12:30 (molada) | 1 sa | Pzt 14:00 | Molada açılan talep moladan sonra başlar |
| 4 | Pzt 17:00 | 2 sa | Sal 10:00 | Gün sonu devri |
<<<<<<< HEAD
| 5 | **Cum 17:30** | **4 sa** | **Pzt 13:30** | Ödev yönergesindeki örnek: hafta sonu atlanır (Cuma 30 dk + Pzt 09:00–12:00 3 sa + 13:00–13:30) |
=======
| 5 | **Cum 17:30** | **4 sa** | **Pzt 13:30** | Hocanın örneği: hafta sonu atlanır (Cuma 30 dk + Pzt 09:00–12:00 3 sa + 13:00–13:30) |
>>>>>>> origin/main
| 6 | Cmt 10:00 | 1 sa | Pzt 10:00 | Hafta sonunda açılan talep |
| 7 | Pzt 20:00 | 1 sa | Sal 10:00 | Mesai sonrası açılan talep |
| 8 | Tatil öncesi gün 17:00 | 2 sa | Tatil sonrası ilk iş günü 10:00 | Resmi tatil atlanır |
| 9 | Tatilde açılan talep | 1 sa | Sonraki iş günü 10:00 | Tatil günü başlangıç |
| 10 | Pzt 09:00 | 8 sa | Pzt 18:00 | Tam gün, bitiş tam mesai sonunda |
| 11 | Cum 16:00 | 24 sa | Çar 16:00 | Çok günlü süre (Cum 2 + Pzt 8 + Sal 8 + Çar 6 sa) |
| 12 | Bozuk takvim JSON'u | 2 sa | Varsayılan takvimle sonuç | NFR-07 |

Tarihler testlerde sabit (ör. Kasım 2026 haftaları ve 29 Ekim gibi gerçek tatiller) seçilir.

## 10. Durumlar ve State deseni (FR-06)

`TicketStatus` (backed enum, değerleri ER'deki ENUM ile aynı):

<<<<<<< HEAD
| Değer | Ekranda | Yönergedeki ad | State sınıfı |
=======
| Değer | Ekranda | Hocanın adı | State sınıfı |
>>>>>>> origin/main
|---|---|---|---|
| `pending` | Beklemede | Açık | `PendingState` |
| `taken` | Atandı | İşlemde | `TakenState` |
| `in_review` | İnceleniyor | İşlemde | `InReviewState` |
| `resolved` | Çözüldü | Çözüldü | `ResolvedState` |
| `closed` | Tamamlandı | Kapalı | `ClosedState` |
| `cancelled` | İptal Edildi | (Kapalı, iptal) | `CancelledState` |

`TicketState` arayüzü sınıf diyagramındaki `cancel`, `take`, `resolve` metotlarına ek olarak `startReview`, `reject`, `close` metotlarını içerir. İzin verilmeyen geçiş `InvalidTransitionException` fırlatır ve kullanıcıya nedeni gösterilir.

İzinli geçişler:

- `pending → taken` (personel havuzdan alır veya otomatik atama), `pending → cancelled` (yalnız talebin sahibi müşteri — US-07)
- `taken → in_review` (personel incelemeye başlar)
- `in_review → resolved` (personel çözüm gönderir)
- `resolved → closed` (müşteri çözümü onaylar)
<<<<<<< HEAD
- `resolved → in_review` (müşteri çözümü reddeder; `attempt_count` bir artar. 3 hak sınırı ve eskalasyon FR-21/FR-08, Aşama 3)
=======
- `resolved → in_review` (müşteri çözümü reddeder; `attempt_count` bir artar. 3 hak sınırı ve eskalasyon FR-21/FR-08, Boran)
>>>>>>> origin/main
- `closed` ve `cancelled` son durumlardır; hiçbir geçişe izin vermez ("kapatılmış bilet yeniden İşlemde'ye alınamaz").

Her geçiş `TicketService` üzerinden yapılır, `ticket_logs`'a kayıt düşer (FR-19) ve `status_changed` olayı yayınlanır.

## 11. Observer altyapısı

`TicketObserver::update(Ticket $ticket, string $eventType): void` (sınıf diyagramı). `TicketService` gözlemcileri tutar ve olayları yayar: `ticket_created`, `ticket_assigned`, `status_changed`, `customer_replied`, `agent_replied`.

- Aşama 2'de çalışan gözlemci: `TicketLogObserver` (durum geçmişini yazar, FR-19). Böylece desen sunumda gerçekten çalışırken gösterilebilir.
<<<<<<< HEAD
- Aşama 3'te eklenecek: `EscalationObserver`, `SlaExtensionObserver` (sınıf diyagramındaki adlar). `src/Kernel.php`'de `attachObserver` ile tek satırla eklenirler.
=======
- Aşama 3'te Boran'ın ekleyeceği: `EscalationObserver`, `SlaExtensionObserver` (sınıf diyagramındaki adlar). `src/Kernel.php`'de `attachObserver` ile tek satırla eklenirler.
>>>>>>> origin/main

## 12. Özellik ayrıntıları

- **Kayıt / giriş (US-06):** kayıt formu ad, soyad, şifre (en az 8 karakter), gizli soru (hazır listeden seçim) ve cevap. Cevap `password_hash` ile saklanır, karşılaştırma büyük/küçük harf ve baştaki/sondaki boşluk duyarsız. Kayıt sonunda sistem `M` + 6 haneli benzersiz **müşteri numarası** üretir ve bir kez gösterir ("bu numarayla giriş yapacaksınız"). Giriş: müşteri numarası + şifre. Personel (`P…`) ve yönetici (`Y…`) hesapları seed ile oluşturulur; personel ekleme ekranı (US-15) Aşama 2 kapsamında değil. Şifremi unuttum: müşteri numarası → gizli soru → doğru cevap → yeni şifre. Başarılı girişte `session_regenerate_id(true)`. 30 dakika hareketsizlikte oturum sonlanır (NFR-10).
- **Yetki:** her controller metodu rol kontrolü yapar; müşteri yalnız kendi taleplerini, personel yalnız kendisine atanmış talepleri ve havuzu, yönetici her şeyi görür. Yetkisiz erişim 403.
- **CSRF (NFR-06):** her POST formunda gizli alan, AJAX'ta `X-CSRF-Token` başlığı; eksik/yanlışsa 403.
- **Talep açma (FR-01, FR-03, FR-04, FR-05):** form alanları kategori, öncelik (Düşük, Normal, Yüksek, Acil), başlık, açıklama, en fazla 3 ek dosya. `PriorityDetector` başlık + açıklamada anahtar kelime arar (`storage/config/priority_keywords.json`, ör. "acil, çöktü, erişilemiyor, çalışmıyor, kritik" → Acil); sonuç müşterinin seçtiğinden yüksekse **etkin öncelik** odur, müşterinin seçimi ayrıca saklanır ve ekranda "Sistem önceliği yükseltti" notu görünür. SLA etkin önceliğe göre hesaplanır. Talep önce sıralama diyagramındaki gibi `pending` olarak kaydedilir. Aynı istekte `AssignmentService` aktif iş yükü (durumu `taken` veya `in_review` olan talep sayısı) en az olan personeli seçer; eşitlikte en küçük kullanıcı numaralı personel seçilir (öngörülebilir, test edilebilir). Talep o personele atanır ve `taken` olur. Hiç personel yoksa talep havuzda `pending` kalır. Başarıda PRG ile "Talebiniz alındı" mesajı.
- **Ortak havuz:** sahipsiz `pending` talepler; personel "Üzerime al" ile alır (kilitli kontrol, bkz. 8).
<<<<<<< HEAD
- **Ek dosya (FR-02, NFR-03, NFR-08):** izinli MIME türleri `finfo` ile gerçek içerikten kontrol edilir: `image/jpeg`, `image/png`, `application/pdf`, `video/mp4`, `video/webm`. Uzantıya güvenilmez. Boyut sınırı `storage/config/settings.json`'da (görsel 5 MB, video 50 MB; yönetici ekranı Aşama 3). Dosyalar `storage/uploads/` altında rastgele adla (`bin2hex(random_bytes(16))`) saklanır, yalnız yetkili kullanıcıya `AttachmentController` üzerinden verilir. JPG/PNG en fazla 1920×1080'e GD ile küçültülür; PDF ve video olduğu gibi saklanır.
- **Yanıtlaşma (US-04, US-10):** talep detay sayfasında kronolojik mesajlar; müşteri ve atanan personel yanıt yazabilir. `is_question` alanı her zaman `false` yazılır (soru hakkı FR-22, Aşama 3).
- **Çözüm onayı:** `resolved` talebin detayında müşteri "Çözümü onayla" (→ `closed`) veya "Reddet" (→ `in_review`, `attempt_count` +1) düğmelerini görür. Personel detay sayfasından da durum ilerletebilir (`taken → in_review → resolved`), Kanban'a mecbur değildir.
- **SLA görünümü (FR-07, US-11):** `SlaStatusService` geçen iş dakikası / toplam iş dakikası oranını hesaplar: %80 altı normal, %80–99 sarı, %100 ve üstü kırmızı ("Süre aşıldı"). Kalan süre iş saatine göre "3 sa 20 dk" biçiminde. Kanban ve listelerde rozet olarak; sayfa açıkken `GET /api/sla` her 60 saniyede bir yenilenir. `closed`, `cancelled`, `resolved` taleplerde sayaç durur. (Eskalasyon tetiklemesi FR-08, Aşama 3.)
- **Kanban (FR-09):** personelin kendi talepleri üç sütunda: Talep Alındı, Talep İnceleniyor, Talep Çözüldü. Kart sürüklenince `POST /api/talepler/{id}/durum` (JSON); sunucu State ile doğrular, geçersizse kart eski yerine döner ve neden gösterilir. Geçerli hedefler: `taken → in_review`, `in_review → resolved`. Mobilde her kartta durum menüsü.
- **Durum geçmişi (FR-19):** talep detayında `ticket_logs` kronolojik listesi: tarih, kim, eski → yeni durum.
- **Taleplerim + arama/filtre:** müşteri listesi; durum filtresi ve başlık/numara araması; sayfa başına 10, sayfalama.
- **Aşama 2 özet ekranı (yönetici):** durumlara göre talep sayıları, etkin önceliğe göre dağılım, şu an sarı ve kırmızı durumdaki talepler (liste), personel başına aktif iş yükü, çözülmüş talepler için ortalama çözüm süresi (iş saati). Personel bazında ihlal oranı yok (FR-12, Aşama 3).
=======
- **Ek dosya (FR-02, NFR-03, NFR-08):** izinli MIME türleri `finfo` ile gerçek içerikten kontrol edilir: `image/jpeg`, `image/png`, `application/pdf`, `video/mp4`, `video/webm`. Uzantıya güvenilmez. Boyut sınırı `storage/config/settings.json`'da (görsel/PDF 5 MB, video 50 MB; yönetici ekranı Aşama 3). Dosyalar `storage/uploads/` altında rastgele adla (`bin2hex(random_bytes(16))`) saklanır, yalnız yetkili kullanıcıya `AttachmentController` üzerinden verilir. JPG/PNG en fazla 1920×1080'e GD ile küçültülür; PDF ve video olduğu gibi saklanır.
- **Yanıtlaşma (US-04, US-10):** talep detay sayfasında kronolojik mesajlar; müşteri ve atanan personel yanıt yazabilir. `is_question` alanı her zaman `false` yazılır (soru hakkı FR-22 Boran).
- **Çözüm onayı:** `resolved` talebin detayında müşteri "Çözümü onayla" (→ `closed`) veya "Reddet" (→ `in_review`, `attempt_count` +1) düğmelerini görür. Personel detay sayfasından da durum ilerletebilir (`taken → in_review → resolved`), Kanban'a mecbur değildir.
- **SLA görünümü (FR-07, US-11):** `SlaStatusService` geçen iş dakikası / toplam iş dakikası oranını hesaplar: %80 altı normal, %80–99 sarı, %100 ve üstü kırmızı ("Süre aşıldı"). Kalan süre iş saatine göre "3 sa 20 dk" biçiminde. Kanban ve listelerde rozet olarak; sayfa açıkken `GET /api/sla` her 60 saniyede bir yenilenir. `closed`, `cancelled`, `resolved` taleplerde sayaç durur. (Eskalasyon tetiklemesi FR-08 Boran.)
- **Kanban (FR-09):** personelin kendi talepleri üç sütunda: Talep Alındı, Talep İnceleniyor, Talep Çözüldü. Kart sürüklenince `POST /api/talepler/{id}/durum` (JSON); sunucu State ile doğrular, geçersizse kart eski yerine döner ve neden gösterilir. Geçerli hedefler: `taken → in_review`, `in_review → resolved`. Mobilde her kartta durum menüsü.
- **Durum geçmişi (FR-19):** talep detayında `ticket_logs` kronolojik listesi: tarih, kim, eski → yeni durum.
- **Taleplerim + arama/filtre:** müşteri listesi; durum filtresi ve başlık/numara araması; sayfa başına 10, sayfalama.
- **Aşama 2 özet ekranı (yönetici):** durumlara göre talep sayıları, etkin önceliğe göre dağılım, şu an sarı ve kırmızı durumdaki talepler (liste), personel başına aktif iş yükü, çözülmüş talepler için ortalama çözüm süresi (iş saati). Personel bazında ihlal oranı yok (FR-12, Boran).
>>>>>>> origin/main
- **Sayfalar:** sayfa haritasındaki Aşama 2'ye düşen sayfalar: Giriş, Kayıt, Şifremi Unuttum; Müşteri ana paneli, Yeni Talep, Taleplerim, Talep Detayı; Personel ana paneli, Ortak Havuz, Kanban, Talep Yönetimi (detay); Yönetici ana paneli, Özet raporu, tüm talepler listesi. Wireframe'ler görsel referanstır.
- **Arayüz:** sade, kendi yazdığımız tek CSS dosyası; 375–1920 px arası yatay kaydırma yok (NFR-05). Hatalı form gönderiminde değerler korunur.

## 13. Örnek veri (seed)

`php bin/seed.php` `storage/data/` ve `storage/config/` dosyalarını sıfırdan üretir: 1 yönetici, 3 personel, 5 müşteri (giriş bilgileri README'de), 4 kategori (Donanım, Yazılım, Ağ/Erişim, Hesap), kategori × öncelik SLA kuralları, 2026–2027 resmi tatilleri, her durumdan toplam 25–30 talep (bir kısmı sarı, bir kısmı kırmızı durumda olacak şekilde zamanlanmış), yanıtlar ve loglar. Sunumda boş veriyle demo yapılmaz.

## 14. Test ve kalite

- PHPUnit (`phpunit.xml`, `tests/Unit`): SLA vaka tablosu (≥12), State geçişleri (izinli/izinsiz), atama (en az iş yükü, eşitlik, personel yok), öncelik algılama, SLA yüzdesi/renk eşikleri, takvim yedeğe dönme (NFR-07), MIME/uzantı reddi, `JsonStore` kilit altında "ikinci alan reddedilir" senaryosu.
- PHPStan seviye 6, 0 hata (`phpstan.neon`).
- PSR-12'ye uygun yazım (otomatik biçimlendirici kurulmaz; elle uyum).
- `docs/izlenebilirlik.md`: gereksinim (FR/NFR) → test sınıfı/metodu tablosu.

## 15. Süreç

<<<<<<< HEAD
- Her parça kendi dalında, ekibin `tür/konu` adlandırmasıyla (`ozellik/tasarim-belgesi`, `ozellik/altyapi`, `ozellik/sla-hesaplama`, `ozellik/durum-gecisleri` …). Her dal anlamlı commit'ler içerir ve bir pull request olur; PR açıklamasında ilgili issue `Closes #27` biçiminde bağlanır. Parçalar birbirine dayandığı için her dal bir öncekinin ucundan açılır ve PR'lar sırayla birleştirilir (ödev yönergesi pull request ile çalışmayı şart koşar).
=======
- Her parça kendi dalında, ekibin `tür/konu` adlandırmasıyla (`ozellik/tasarim-belgesi`, `ozellik/altyapi`, `ozellik/sla-hesaplama`, `ozellik/durum-gecisleri` …). Her dal anlamlı commit'ler içerir ve bir pull request olur; PR açıklamasında ilgili issue `Closes #27` biçiminde bağlanır. Parçalar birbirine dayandığı için her dal bir öncekinin ucundan açılır ve PR'lar sırayla birleştirilir (hoca PR ile çalışma istiyor).
>>>>>>> origin/main
- Yerel çalıştırma: `composer install`, `php bin/seed.php`, `php -S localhost:8000 -t public`. WAMP ile de çalışır (sanal host `public/`'i göstermeli). README'ye yazılır.
- Yapay zekâ kullanımı `docs/ai-gunlugu.md`'ye işlenir.

## 16. Uygulama sırasında belirlenecekler

Sınıf içi ayrıntılar, CSS görünümü, hata mesajlarının tam metni, seed verisindeki örnek isim ve başlıklar, rota adlarının tam biçimi (yukarıdakilerle çelişmemek kaydıyla).

## 17. Alınan kararlar

1. Giriş müşteri numarasıyla; numarayı sistem üretir (`M`, `P`, `Y` önekleri).
2. Öncelik değerleri: Düşük, Normal, Yüksek, Acil; varsayılan SLA süreleri 24/16/8/4 iş saati.
3. Akıllı öncelik yalnız yükseltir, hiçbir zaman düşürmez.
4. Eşit iş yükünde en küçük numaralı personel seçilir.
5. Müşterinin çözümü reddetmesi Aşama 2'de çalışır (sayaç artar), ama 3 hak kuralı ve eskalasyon Aşama 3'te.
6. Kanban'da yalnız ileri geçişler (Alındı → İnceleniyor → Çözüldü).
<<<<<<< HEAD
7. Dosya sınırları: görsel 5 MB, video 50 MB, talep başına en fazla 3 dosya.
=======
7. Dosya sınırları: görsel/PDF 5 MB, video 50 MB, talep başına en fazla 3 dosya.
>>>>>>> origin/main
8. Personel ve yönetici hesapları yalnız seed ile; kullanıcı yönetimi ekranı yok.
9. Yeni talep, açıldığı anda en az iş yüklü personele otomatik atanır; havuzda yalnız personel bulunamayan talepler kalır.
10. SLA havuzda beklerken de işler; çözümde durur; ret sonrası aynı bitiş zamanıyla devam eder.
11. ER'ye 4 alan eklendi (`tickets.title`, `tickets.customer_priority`, `tickets.resolved_at`, `users.surname`); açıklama ilk mesaj olarak `replies`'e yazılır.

## 18. Yapılandırma güncellemesi

<<<<<<< HEAD
Gözden geçirmeden sonra Aşama 2 aşağıdaki değişikliklerle genişletildi. Veri yine JSON dosyalarında; Aşama 3'te yalnız repository sınıfları MySQL karşılıklarıyla değişir. Bu bölüm, yukarıdaki 2, 8, 9 ve 12. maddelerle çeliştiği yerde geçerlidir.
=======
Ekip içi gözden geçirmeden sonra Aşama 2 aşağıdaki değişikliklerle genişletildi. Veri yine JSON dosyalarında; Aşama 3'te yalnız repository sınıfları MySQL karşılıklarıyla değişir. Bu bölüm, yukarıdaki 2, 8, 9 ve 12. maddelerle çeliştiği yerde geçerlidir.
>>>>>>> origin/main

**Yeni tablolar (`storage/data/`):**

| Tablo | Alanlar | Not |
|---|---|---|
| `system_settings` | `key`, `value` | Site başlığı, logo yolu, ana sayfa başlığı ve metni, personel varsayılan kapasitesi |
| `admin_audit_logs` | `user_id`, `action`, `entity`, `entity_id`, `old_value`, `new_value`, `created_at` | Yalnız ekleme; güncelleme ve silme yöntemi yok |
| `priorities` | `name`, `rank`, `default_sla_hours`, `active`, `keywords` | Varsayılan 5 seviye; kimlikler eski sabit değerlerle uyumlu (1 Düşük, 2 Normal, 3 Yüksek, 4 Çok Yüksek, 5 Çok Düşük) |
| `work_hours` | `day` (1–7), `works`, `start`, `end`, `break_start`, `break_end` | Tablo boşken `calendar.json` okunur (seed bu dosyayı tabloya aktarır) |
| `holidays` | `date`, `description` | Tam gün tatiller |

**Eklenen alanlar:** `users.active`, `users.capacity` (boş = varsayılan kapasite), `categories.active`. `tickets.priority` ve `tickets.customer_priority` `priorities` tablosuna işaret eder.

**Değişen kurallar:**

- Öncelikler ve anahtar kelimeler yönetici ekranından yönetilir (`storage/config/priority_keywords.json` kaldırıldı). Yükseltilen öncelik, adın sağ üstünde yıldız ve "Öncelik seviyesi yükseltildi" bilgi kutusuyla gösterilir.
- Otomatik atama yalnız aktif ve kapasitesi dolmamış personeli seçer. Uygun personel yoksa talep Görev Havuzu'nda bekler; bir talep çözülünce, kapanınca ya da iptal edilince, yönetici kapasiteyi artırınca veya personeli aktif yapınca en eski talepten başlanarak atanır. Kapasite kontrolü atama ile aynı kilit içinde yapılır.
- Personel hesapları yönetici ekranından açılır; yönetici hesabı yalnız `php bin/create-admin.php` ile. Pasif kullanıcı giriş yapamaz, açık oturumu bir sonraki istekte sonlanır.
- Şifre kuralı: en az 8 karakter, en az bir harf, bir rakam ve bir noktalama işareti.
- Çözüldü durumundaki talebe personel ve yönetici yanıt yazamaz (müşterinin onayı ya da reddi beklenir); SLA süresi aşılmış talebe yazmak serbesttir.
- Arayüz: herkese açık ana sayfa, logo ve site başlığı ayardan, durum simgeleri, iki sütunlu talep detayı ("Günlük" bölümü), durum değişikliklerinde onay penceresi, talep oluşturulunca 5 saniyelik geri sayımlı başarı ekranı, kayıt sonunda otomatik yönlendirmesiz başarı ekranı.

<<<<<<< HEAD
## 19. Hiyerarşi, eskalasyon ve bildirimler

**SLA aşımı kuralı (tasarım kararı):** SLA aşıldığında talep hemen devredilmez. Talep personelden alınır, Görev Havuzu'nda "müşteri kararı bekleniyor" olarak durur ve müşteriye sorulur. Bekleme süresi iş günüyle ölçülür (varsayılan 1, yönetici ayarı; 0 = hemen eskalasyon).
=======
## 19. 2. grup: hiyerarşi, eskalasyon ve bildirimler

**SLA aşımı kuralı (ekip kararı):** SLA aşıldığında talep hemen devredilmez. Talep personelden alınır, Görev Havuzu'nda "müşteri kararı bekleniyor" olarak durur ve müşteriye sorulur. Bekleme süresi iş günüyle ölçülür (varsayılan 1, yönetici ayarı; 0 = hemen eskalasyon).
>>>>>>> origin/main

- Müşteri "aynı personelle devam" derse talep o personele döner ve ek SLA alır. Ek SLA, ilk SLA süresinin ayardaki oranıdır (varsayılan %33).
- Müşteri "sorun çözüldü" derse talep Tamamlandı olur, kapanış nedeni "Müşteri tarafından çözüldü".
- Yanıt gelmezse talep, çözemeyen personelin bir üst seviyesinden başlayarak en alt uygun seviyeye aktarılır (ek SLA ile). Uygun kimse yoksa talep yönetici müdahalesi için havuzda kalır ve yöneticilere bildirim gider.
- Bekleyen talep otomatik atamaya ve "Üzerime al"a girmez; bu kilit içindeki atamada da denetlenir.

**Zamanlama:** cron yoktur. `SlaMonitorService` her istekte en fazla dakikada bir çalışır (tek isteğin çalışması `runtime_state` kilidiyle sağlanır); `php bin/sla-monitor.php` ile elle de çalışır. Aynı aşım iki kez işlenmez: işlenen bitiş zamanı talepte saklanır.

**Hiyerarşi:** `category_staff` tablosu her kategoride personelin seviyesini tutar (1 ilk basamak). Atama en alt uygun seviyeden yapılır. Uygun personel aktif, izinde değil ve kapasitesi dolmamış olandır. Hiyerarşisi tanımlanmamış kategoride bütün personel adaydır (eski davranış).

**Çözüm onayı:** müşteri "İşe yaradı", "İşe yaramadı, aynı personelle devam" ya da "İşe yaramadı, başka personel istiyorum" der. Aynı personelle devam ek SLA verir; başka personel isteği ve 3. ret talebi üst seviyeye aktarır (`EscalationObserver`, FR-63, FR-64). SLA süresi dolmuş talebe personel yanıt yazamaz (FR-60). Çözüldü talep ayardaki iş günü boyunca yanıtsız kalırsa "Otomatik tamamlandı" nedeniyle kapanır.

**Diğerleri:**
- Uygulama içi bildirimler (çan, 60 sn yoklama; oturum süresini uzatmaz).
- 6 karakterli talep kodu (karışan 0/O, 1/I yok).
- `ticket_activities` işlem geçmişi; durum günlüğüyle birlikte "Günlük"te gösterilir.
- Manuel eskalasyon (gerekçeli); yöneticinin elle ataması (kapasitesi dolu personele gerekçeyle); "çözülemedi" kapanışı.
- Kategoriye özel ek alanlar.
- Ayrıntılı rapor ve CSV (Excel için UTF-8 BOM, noktalı virgül, formül hücreleri korunur).
- Dosya sınırları ve güvenlik soruları yönetici ayarında; kullanıcı kendi güvenlik sorusunu yazabilir; giriş ve şifre sıfırlamada hatalı deneme sınırı ve engel süresi yönetici ayarında (varsayılan 5 deneme, 5 dakika).
- Veri yedeği indirilir ve yönetici ekranından geri yüklenir; geri yüklemeden önce mevcut veri `storage/backups/` altına otomatik yedeklenir, bozuk ya da eksik yedek reddedilir.
- Yönetici müşteri hesaplarını aktif ya da pasif yapar (FR-33); bildirim, rapor ve müşteri listeleri sayfa başına en fazla 50 kayıt gösterir (NFR-33).

**Yapılmayanlar ve nedenleri:**
- SSE yerine mevcut yoklama kullanılır, çünkü yerleşik PHP sunucusu tek iş parçacıklıdır.
- Güvenlik sorusunda "%90 benzerlik" (FR-29) yoktur, çünkü soru ekranda zaten gösteriliyor.
- Form sürüm numarası (FR-42) tutulmaz; her talep doldurulduğu andaki alan etiketleri ve değerleriyle saklanır, form değişikliği eski talebi değiştirmez.
- Takvimde ayrı yıllık görünüm yok; aylık görünümde aylar arasında geçilir.
- Kullanıcının rolü değiştirilmez: rol, numaranın önekiyle (M/P/Y) birlikte verilir; yönetici yeni rolde hesap açar, eskisini pasif yapar.

