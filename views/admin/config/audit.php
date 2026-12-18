<?php
/** @var list<\App\Model\AuditLog> $logs */
/** @var array<int, string> $names */
$actions = [
    'create' => 'Ekleme', 'update' => 'Güncelleme', 'deactivate' => 'Askıya alma', 'activate' => 'Aktif yapma',
    'delete' => 'Silme', 'delete_holiday' => 'Tatil silme', 'upload' => 'Yükleme',
];
$entities = [
    'setting' => 'Site ayarı', 'logo' => 'Logo', 'category' => 'Kategori', 'priority' => 'Öncelik', 'sla_policy' => 'SLA süresi',
    'work_hours' => 'Çalışma saatleri', 'holiday' => 'Tatil', 'staff' => 'Personel',
];
$formatValue = static function (mixed $value) use (&$formatValue): string {
    if ($value === null) {
        return 'Yok';
    }
    if (is_bool($value)) {
        return $value ? 'Evet' : 'Hayır';
    }
    if (is_array($value)) {
        if ($value === []) {
            return 'Yok';
        }
        $isList = array_is_list($value);
        $parts = [];
        foreach ($value as $k => $v) {
            $rendered = $formatValue($v);
            if ($isList) {
                $parts[] = $rendered;
            } else {
                $parts[] = $k . ': ' . $rendered;
            }
        }
        return implode(', ', $parts);
    }
    return (string) $value;
};
$show = static function (?array $value) use ($formatValue): string {
    if ($value === null) {
        return '-';
    }
    return $formatValue($value);
};
?>
<p><a href="/yonetici/ayarlar">← Sistem Yapılandırması</a></p>
<section class="card">
    <h1>Denetim Kaydı</h1>
    <p class="muted"></p>
    <?php if ($logs === []): ?>
        <p class="muted">Henüz değişiklik yapılmadı.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table audit-table">
                <thead><tr><th>Tarih</th><th>Yönetici</th><th>İşlem</th><th>Kayıt</th><th>Eski değer</th><th>Yeni değer</th></tr></thead>
                <tbody>
                <?php foreach ($logs as $log): ?>
                    <tr>
                        <td data-label="Tarih"><?= e($log->createdAt->format('d.m.Y H:i')) ?></td>
                        <td data-label="Yönetici"><?= e($names[$log->userId] ?? '-') ?></td>
                        <td data-label="İşlem"><?= e($actions[$log->action] ?? $log->action) ?></td>
                        <td data-label="Kayıt"><?= e(($entities[$log->entity] ?? $log->entity) . ($log->entityId !== null ? ' #' . $log->entityId : '')) ?></td>
                        <td class="code-cell" data-label="Eski değer"><div class="audit-value-scroll"><?= e($show($log->oldValue)) ?></div></td>
                        <td class="code-cell" data-label="Yeni değer"><div class="audit-value-scroll"><?= e($show($log->newValue)) ?></div></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
