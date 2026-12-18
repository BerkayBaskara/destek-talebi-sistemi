<?php

declare(strict_types=1);

/*
 * Veritabanı bağlantı ayarları (MySQL / MariaDB).
 * Varsayılan (yerel geliştirme): kullanıcı "root", şifre yok (XAMPP / WAMP / MAMP / Laragon varsayılanı).
 * Gerekirse ortam değişkenleriyle ezilebilir: DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS.
 *
 * Gerçek bir sunucuda şifreyi bu dosyaya yazmayın; DB_PASS ortam değişkeni kullanın (README: "Ayar örneği").
 */

$env = static fn (string $key, string $default): string => ($v = getenv($key)) !== false && $v !== '' ? $v : $default;

return [
    'host' => $env('DB_HOST', '127.0.0.1'),
    'port' => (int) $env('DB_PORT', '3306'),
    'name' => $env('DB_NAME', 'destek_talebi'),
    'user' => $env('DB_USER', 'root'),
    'pass' => getenv('DB_PASS') !== false ? (string) getenv('DB_PASS') : '', // varsayılan: şifresiz
    'charset' => 'utf8mb4',
];
