# Migration 001 — JSON dosyalarından MySQL/MariaDB'ye geçiş (Aşama 2 → Aşama 3)

Sıra:

1. `database/schema.sql` — 21 tabloyu kurar (tek seferde; ileride değişiklik `002-*.sql` olarak bu klasöre eklenir).
2. `bin/json-tasi.php` — `database/eski-json/*.json` içindeki Aşama 2 verisini kimlikleriyle birlikte tablolara yazar (tek işlem; hata olursa hiçbir şey değişmez).
3. `bin/seed-uret.php` — veritabanındaki örnek verinin `database/seed.sql` olarak dökümünü alır (teslimdeki `seed.sql`, `bin/seed.php --sql` ile DemoSeeder verisinden üretilmiştir). `php bin/kur.php` bu dosyayı yükler.

Dönüşümler: bool → `TINYINT(1)`, iç içe dizi → `JSON` sütunu, ISO-8601 tarih metni → `DATETIME` (Europe/Istanbul), sıra sayacı `_sequences.json` → `AUTO_INCREMENT`.
Silinen tek şey: dosya kilidi (`flock`) mantığı; yerini işlem + `SELECT … FOR UPDATE` aldı.
