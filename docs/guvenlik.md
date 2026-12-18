# Güvenlik Kontrol Listesi (Aşama 3)

| # | Kontrol | Durum | Nasıl sağlandı / kanıt |
|---|---|---|---|
| 1 | SQL enjeksiyonu | Sağlandı | Tüm sorgular PDO **hazır ifadeler** (`ATTR_EMULATE_PREPARES=false`) ile çalışır; değerler asla SQL metnine eklenmez (`src/Core/Storage/PdoStore.php`). Tablo/sütun adları dışarıdan gelmez; ayrıca `^[a-z_]+$` beyaz listesinden geçer. |
| 2 | Parola saklama | Sağlandı | `password_hash` (bcrypt); düz parola veritabanında yok. Gizli soru cevabı da özetlenmiş saklanır (`secret_answer_hash`). |
| 3 | CSRF | Sağlandı | Tüm POST formlarında oturuma bağlı token (`Csrf`); `/giris` denemesi token'sız reddedilir. |
| 4 | XSS | Sağlandı | Görünümlerde çıktı kaçışı (`e()` yardımcısı); kullanıcı metni HTML olarak basılmaz. |
| 5 | Yetkilendirme (rol) | Sağlandı | Müşteri başkasının talebini göremez (403); yönetici ekranları yalnız `admin` rolüne açık; personel yalnız kendi kategorisi/atamasıyla ilgili işlem yapar. |
| 6 | Kaba kuvvet | Sağlandı | Giriş ve şifre sıfırlama deneme sınırı (`attempts` tablosu), engel süresi yönetici ayarından. |
| 7 | Oturum | Sağlandı | Hareketsizlikte oturum kapanır; giriş sonrası oturum kimliği yenilenir. |
| 8 | Dosya yükleme | Sağlandı | Uzantıya değil **içeriğe** bakılır (`fileinfo`/`gd`); `.php` gibi dosyalar reddedilir; dosyalar `public/` dışında (`storage/uploads`). |
| 9 | Veri bütünlüğü | Sağlandı | Yabancı anahtarlar, `UNIQUE` (müşteri no, talep kodu, SLA kuralı), `CHECK` (puan ≥ 0, SLA süresi > 0), `ENUM` durum/rol. |
| 10 | Eşzamanlılık (yarış durumu) | Sağlandı | Kritik işlemler `transaction()` içinde `SELECT … FOR UPDATE` ile kilitlenir (tablolar alfabetik sırayla → deadlock'a karşı), deadlock olursa en çok 3 kez yeniden denenir. Bkz. `docs/test-raporu.md` → eşzamanlılık denemesi. |
| 11 | Yedek geri yükleme | Sağlandı | Zip içeriği doğrulanır (dosya adı, boyut sınırı, aktif yönetici şartı), geri yüklemeden önce otomatik yedek alınır, tek işlemde yazılır. |
| 12 | Veritabanı hesabı | Kabul edilen risk | Ödev yönergesi gereği yerel geliştirme ortamında `root` / şifresiz kullanılır. **Canlı sunucuda kullanılmamalı**; şifre `config/database.php` içine yazılmaz, `DB_PASS` ortam değişkeniyle verilir. |
| 13 | Hata mesajları | Sağlandı | Veritabanı bağlantı hatasında kullanıcıya yalnız genel açıklama gösterilir (SQL/parola sızmaz). ZAP'ın bulduğu iki 500 hatası (çok uzun müşteri numarası, talebi olan kategoriyi silme) düzeltildi. |
| 14 | Güvenlik başlıkları | Sağlandı | `Content-Security-Policy` (script ve stil yalnız kendi sunucudan, satır içi yok, `frame-ancestors 'none'`), `X-Frame-Options: DENY`, `X-Content-Type-Options: nosniff` (statik dosyalar dahil), `Referrer-Policy: same-origin`; `X-Powered-By` kaldırıldı. |
| 15 | Otomatik güvenlik taraması | Yapıldı | OWASP ZAP 2.16.1, anonim ve yönetici oturumlu aktif tarama (17.12.2026). Gerçek bulgular düzeltildi, yanlış alarmlar elle doğrulandı; ayrıntı `docs/test-raporu.md` → "Güvenlik taraması". |

## Bilinen eksikler
- HTTPS sunucu ayarına bırakıldı (yerel `php -S` ile HTTP); `Strict-Transport-Security` başlığı bu yüzden gönderilmez.
- Veritabanı kullanıcısı için en az yetki ilkesi (yalnız `SELECT/INSERT/UPDATE/DELETE`) uygulanmadı; bkz. madde 12.
- ZAP aktif taraması yönetici oturumunda 10 dakikalık süre sınırıyla çalıştırıldı; müşteri ve personel oturumlarıyla ayrıca taranmadı (rol yetkileri özellik testleriyle sınanır). Burp Suite kullanılmadı.
