<?php

declare(strict_types=1);

/*
 * Veritabanındaki ÖRNEK VERİYİ database/seed.sql dosyasına yazar (FK sırasıyla INSERT'ler).
 *   php bin/seed-uret.php
 * Geçici tablolar (attempts, runtime_state) yazılmaz.
 */

use App\Core\Storage\Database;

$root = dirname(__DIR__);
require $root . '/vendor/autoload.php';

$pdo = Database::connect(Database::config($root));
$order = ['users', 'categories', 'priorities', 'sla_policies', 'category_fields', 'category_staff', 'staff_leaves', 'work_hours',
    'holidays', 'special_days', 'system_settings', 'tickets', 'replies', 'attachments', 'ticket_logs', 'ticket_activities',
    'notifications', 'escalations', 'admin_audit_logs'];

$out = "-- Destek Talebi Sistemi - hazır örnek veri (bin/seed-uret.php ile üretilir; şifre hepsi için: Destek2026!)\n"
    . "-- Roller: Y000001 yönetici, P000001-P000003 personel, M100001-M100005 müşteri. Önce schema.sql çalıştırılmalıdır.\n"
    . "SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS = 0;\n\n";
$total = 0;
foreach ($order as $t) {
    $rows = $pdo->query("SELECT * FROM `$t` ORDER BY `id`")->fetchAll(PDO::FETCH_ASSOC);
    if ($rows === []) {
        continue;
    }
    $cols = array_keys($rows[0]);
    $out .= "-- $t (" . count($rows) . " satır)\nINSERT INTO `$t` (" . implode(', ', array_map(fn ($c) => "`$c`", $cols)) . ") VALUES\n";
    $lines = [];
    foreach ($rows as $r) {
        $vals = array_map(static fn ($v) => $v === null ? 'NULL' : (is_numeric($v) && !preg_match('/^0\d/', (string) $v) && !is_string($v) ? (string) $v : $pdo->quote((string) $v)), array_values($r));
        $lines[] = '(' . implode(', ', $vals) . ')';
    }
    $out .= implode(",\n", $lines) . ";\n\n";
    $total += count($rows);
}
$out .= "SET FOREIGN_KEY_CHECKS = 1;\n";
file_put_contents($root . '/database/seed.sql', $out);
echo "database/seed.sql yazıldı ($total satır).\n";
