# Yapay Zeka Günlüğü

## srs.md
srs.md dosyasında fonksiyonel/kalite gereksinimlerinin çoğu ve kullanıcı hikayeleri için de 3-4 örnek yapay zeka kullanılarak hazırlanmıştır.
<<<<<<< HEAD
* **Neden:** Fonksiyonel ve kalite gereksinimlerinin genel olarak tespit edilmesi ve kâğıda dökülmesi zordur. Bu aşama yapay zekayla hazırlanmış ve ekip tarafından incelenmiştir; kullanıcı hikayeleri için örnek niteliğinde 3-4 hikaye alınmasına karar verilmiştir.
=======
* **Neden:** Fonksiyonel ve kalite gereksinimlerinin genel olarak tespit edilmesi ve kâğıda dökülmesi zordur. Bu aşamayı yapay zekaya yaptırıp inceledim; "kullanıcı hikayeleri"ne örnek teşkil etmesi için 3-4 örnek almanın daha verimli olacağına karar verdim.
>>>>>>> origin/main
* **Kullanılan prompt:** "Bana sistemin genelini ele alan 12 adet FR ve 6 adet NFR örneği ayrıca 3-4 tane de kullanıcı hikayesi verebilir misin?"
* **Müdahale:** Verilen 4-5 gereksinim eksik veya hatalıydı; bunlar ele alınıp düzeltildi, geri kalanlar doğrudan eklendi.

## tasarim.md
tasarim.md dosyasında katman şeması, klasör yapısı, tasarım desenleri, risk listesi ile plan ve backlog bölümlerinde ağırlıklı olarak yapay zeka kullanılmıştır. Diyagramlar, arayüz sayfa haritası ve ekran taslakları için ise yapay zekadan draw.io'da kullanılabilecek PlantUML formatında hazır şablonlar alınmış ve bunlar üzerinde değişiklikler yapılmıştır.
* **Neden:** Yapay zekanın sistemin tamamını daha iyi ele alması, gözden kaçan detayları yakalaması ve iş yükünü azaltması nedeniyle tercih edilmiştir.
* **Kullanılan prompt 1:** "Bana Destek Talebi Sistemi + SLA projesi için katman şeması, klasör yapısı, tasarım desenleri, risk listesi ve plan ve backlog'un detaylıca ele alındığı bir markdown kodu verebilir misin?"
* **Müdahale 1:** Müdahale olmadı.
* **Kullanılan prompt 2:** "Bana sınıf, sıralama ve ER diyagramları, arayüz sayfa haritası ve ekran taslaklarının her biri için draw.io'da kullanabileceğim, kopyala-yapıştır formatında alabileceğim PlantUML kodları verebilir misin?"
<<<<<<< HEAD
* **Müdahale 2:** Birçok kez düzeltme istendi; sonunda her diyagramın kodu ayrı ayrı üretildi.

## Kapsam ve yapay zeka önerileri (09.11.2026)
* **Neden:** Issue'larda olmayan ama ödev yönergesindeki ortak şartlar için gerekli altyapıyı belirlemek.
* **Sonuç:** Yapay zekanın önerileri kabul edildi: tek giriş noktası ve kendi Router'ımız, her tablo için ayrı JSON dosyası ve dosya kilidi (flock), örnek veri betiği, arama ve filtre, Observer altyapısının kurulup eskalasyonun Aşama 3'e bırakılması.
* **Müdahale:** Yapay zeka, ödev yönergesindeki "en az bir rapor ekranı" şartını tamamen Aşama 3'e bırakmayı önerdi. Öneri düzeltildi: Aşama 3'teki rapor projenin genel raporu, Aşama 2'ye kadar olan kısmın özet raporu bu aşamada yapıldı.
=======
* **Müdahale 2:** Çoğu kez müdahale etmek zorunda kalındı; en son tüm kodları teker teker vermesi için yönlendirildi.

## Kapsam ve yapay zeka önerileri (09.11.2026)
* **Neden:** Issue'larda olmayan ama hocanın ortak şartları için gerekli altyapıyı belirlemek.
* **Sonuç:** Yapay zekanın önerileri kabul edildi: tek giriş noktası ve kendi Router'ımız, her tablo için ayrı JSON dosyası ve dosya kilidi (flock), örnek veri betiği, arama ve filtre, Observer altyapısının kurulup eskalasyonun Aşama 3'e bırakılması.
* **Müdahale:** Yapay zeka, hocanın "en az bir rapor ekranı" şartını tamamen Aşama 3'e bırakmayı önerdi. Bunu düzelttim: Aşama 3'teki rapor projenin genel raporu, Aşama 2'ye kadar olan kısmın özet raporu bu aşamada yapıldı.
>>>>>>> origin/main

## Kodlama (10.11.2026) — 11 dal, 11 PR (#50–#60)
* **Neden:** Planı görev görev uygulamak: önce başarısız test, sonra kod.
* **Kullanılan prompt:** "Planlarını uygulamaya başla, 1 alt agent gerekli yerlerde denetim yapsın."
* **Sonuç:** Altyapı (JSON depolama, Router, CSRF, oturum), SLA çekirdeği, State deseni, talep açma, akıllı öncelik, otomatik atama, dosya yükleme, talep detayı, AJAX Kanban, özet rapor, örnek veri, README ve izlenebilirlik tablosu. 221 PHPUnit testi geçiyor, PHPStan 0 hata.
<<<<<<< HEAD
* **Müdahale:** Her ekran tarayıcıda denenmiştir; 375 px genişlikte yatay kaydırma yok.
=======
* **Müdahale:** Her ekranı tarayıcıda denedim; 375 px genişlikte yatay kaydırma yok.
>>>>>>> origin/main

## Bağımsız denetimde yakalanan hatalar (10.11.2026)
Kodu yazan yapay zekanın kendi kodunda, ayrı bir inceleyici yapay zeka şu hataları buldu. Her biri önce hatayı gösteren bir testle kanıtlandı, sonra düzeltildi:
* Beklenmeyen hatalar yakalanmıyordu; WAMP'ta hata ekranı girilen şifreyi gösterebilirdi → genel 500 sayfası eklendi.
* Durum değişiklikleri kilitsiz okunup yazılıyordu; müşterinin iptali, personelin aynı anda talebi almasını silebiliyordu → "durum hâlâ aynıysa kaydet" kontrolü eklendi.
* Türkçe harf karşılaştırması "Internet" ile "internet"i, "ACIL" ile "acil"i eşleştirmiyordu; bu, gizli soruyla şifre sıfırlamayı da bozuyordu → ortak bir karşılaştırma fonksiyonu yazıldı.
* Çok yüksek çözünürlüklü bir fotoğraf PHP'nin belleğini tüketiyordu; talep o sırada zaten kaydedildiği için tekrar gönderimde çift talep oluşacaktı → görselin boyutu dosya açılmadan kontrol ediliyor.
* WAMP'ın 2 MB yükleme sınırı yüzünden 10 MB'lık video gönderen kullanıcı yanıltıcı bir "CSRF hatası" görüyordu → doğru mesaj gösteriliyor, `.htaccess` ile sınır 50 MB'a çıkarıldı.
* 30 dakika işlem yapılmadan gönderilen form "CSRF geçersiz" hatası veriyordu → giriş sayfasına yönlendiriliyor.
* Son denetimde: PNG görseller JPEG'den fazla bellek istediği için PNG'ye ayrı bir sınır kondu; örnek verideki sarı (SLA %80) talepler 30 dakikada kırmızıya döndüğü için uzun SLA'lı örnekler seçildi; yönetici listesinin filtreleme kodu controller'dan servise taşındı.
<<<<<<< HEAD

---

## Aşama 3 yapay zeka kullanımı (Claude)

Aşama 3'te veritabanı katmanı, kurulum betikleri ve testlerin uyarlanması yapay zeka desteğiyle hazırlanmış; her öneri çalıştırılarak (kurulum, test paketi, üç rolle sayfa denemesi) doğrulanmıştır.

| # | Öneri / çıktı | Karar | Gerekçe |
|---|---|---|---|
| 1 | Depo katmanını koruyup yalnız `JsonStore`'u PDO tabanlı `PdoStore` ile değiştirmek | Kabul edildi | Servis ve denetleyici kodu değişmez, risk düşüktür. |
| 2 | Tüm kayıtları bir ORM'e (Eloquent/Doctrine) taşımak | Reddedildi | Proje framework'süz tasarlanmıştır; ORM kullanımı kapsam dışı bırakıldı. |
| 3 | `ticket_logs.user_id` için `users` tablosuna yabancı anahtar | Reddedildi | `0` değeri "sistem" kaydı anlamına gelir; yabancı anahtar bunu reddederdi. |
| 4 | Yalıtım düzeyi için varsayılan `REPEATABLE READ` | Değiştirildi: `READ COMMITTED` | Boş tabloda `FOR UPDATE` "gap lock" kaynaklı gereksiz kilit çakışması üretiyordu. |
| 5 | `PDO::MYSQL_ATTR_FOUND_ROWS` sabiti | Değiştirildi: sayısal `1005` | Sabit PHP 8.5'te taşınıyor; sürümler arası uyum için. |
| 6 | `mb_str_pad` ile çıktı hizalama | Değiştirildi: `str_pad` | `mb_str_pad` yalnız PHP 8.3 ve üstünde var; proje PHP 8.2'yi destekliyor. |
| 7 | Hazır veriyi elle yazmak | Reddedildi | Hazır veri `bin/seed.php` (DemoSeeder) ile üretilip `seed.sql` dosyasına aktarılır; tekrarlanabilir ve tutarlıdır. |
| 8 | Aşama 2'nin JSON verisini doğrudan hazır veri olarak kullanmak | Reddedildi | Eski veri elle yapılan denemelerin kalıntılarını içeriyordu; yalnız taşıma betiğinin (`bin/json-tasi.php`) kaynağı olarak saklandı. |
| 9 | Eski testleri geçirmek için PDF kabulünü koda geri eklemek | Reddedildi | Ek dosya türleri SRS FR-02 ile uyumludur ve PDF'in kaldırılması bilinçli bir değişikliktir; testler ve arayüz etiketleri koda uyarlandı. |
| 10 | Gerçek çok süreçli yarış testini (`ConcurrencyTest`) MySQL'de çalıştırmak | Kabul edildi | İşçi süreçleri test veritabanına bağlanır; "tek talebi tek personel alır" ve kapasite aşılmaz kuralları doğrulandı. |
=======
>>>>>>> origin/main
