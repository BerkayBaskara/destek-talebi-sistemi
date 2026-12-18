<?php
/** @var list<array{agent: \App\Model\User, active: int, capacity: int}> $rows */
/** @var int $defaultCapacity */
/** @var array<string, string> $old */
/** @var array<string, string> $errors */
/** @var int $rowId */
/** @var array<string, string> $rowOld */
/** @var array<string, string> $rowErrors */
/** @var callable $csrfField */
$fieldError = static fn (string $f): string => isset($errors[$f]) ? '<div class="field-error">' . e($errors[$f]) . '</div>' : '';
?>
<p><a href="/yonetici/ayarlar">← Sistem Yapılandırması</a></p>
<section class="card">
    <h1>Personel</h1>
    <p class="muted"></p>
    <?php if ($rows === []): ?>
        <p class="muted">Henüz personel yok.</p>
    <?php else: ?>
        <div class="table-wrap priority-table-wrap">
            <table class="table priority-table">
                <thead><tr><th>Numara</th><th>Ad Soyad</th><th>Durum</th><th>Aktif talep / kapasite</th><th>Kapasite ve durum</th><th><span class="sr-only">Kaydet</span></th></tr></thead>
                <tbody>
                <?php foreach ($rows as $row): ?>
                    <?php
                    $agent = $row['agent'];
                    $id = (int) $agent->id;
                    $form = 'staff-' . $id;
                    $isRow = $rowId === $id;
                    $checked = $isRow ? ($rowOld['active'] ?? '') === '1' : $agent->active;
                    $capacity = $isRow ? ($rowOld['capacity'] ?? '') : ($agent->capacity !== null ? (string) $agent->capacity : '');
                    $warn = !$agent->active && $row['active'] > 0;
                    ?>
                    <tr<?= $warn ? ' class="row-warning"' : '' ?>>
                        <td data-label="Numara"><?= e($agent->customerNo) ?></td>
                        <td data-label="Ad Soyad">
                            <label class="sr-only" for="<?= e($form) ?>-name"><?= e($agent->fullName()) ?> adı</label>
                            <input type="text" id="<?= e($form) ?>-name" name="name" maxlength="100" class="input-name" form="<?= e($form) ?>" value="<?= e($isRow ? ($rowOld['name'] ?? '') : $agent->name) ?>">
                            <label class="sr-only" for="<?= e($form) ?>-surname"><?= e($agent->fullName()) ?> soyadı</label>
                            <input type="text" id="<?= e($form) ?>-surname" name="surname" maxlength="100" class="input-name" form="<?= e($form) ?>" value="<?= e($isRow ? ($rowOld['surname'] ?? '') : $agent->surname) ?>">
                            <?php if ($warn): ?>
<<<<<<< HEAD
                                <div class="field-warning">Bu personelin <?= e($row['active']) ?> açık talebi var; bu talepler personelin üzerinde kalır.</div>
=======
                                <div class="field-warning">Bu personelin <?= e($row['active']) ?> açık talebi var; talepler şimdilik onun üzerinde kalıyor.</div>
>>>>>>> origin/main
                            <?php endif; ?>
                        </td>
                        <td data-label="Durum"><span class="badge <?= $agent->active ? 'status-resolved' : 'status-cancelled' ?>"><?= $agent->active ? 'Aktif' : 'Pasif' ?></span></td>
                        <td data-label="Aktif talep / kapasite"><?= e($row['active']) ?> / <?= e($row['capacity']) ?></td>
                        <td data-label="Kapasite">
                            <form id="<?= e($form) ?>" method="post" action="/yonetici/personel/<?= e($id) ?>"><?= $csrfField() ?></form>
                            <label class="sr-only" for="<?= e($form) ?>-cap"><?= e($agent->fullName()) ?> kapasitesi</label>
                            <input type="number" id="<?= e($form) ?>-cap" name="capacity" min="1" max="100" class="input-sm" form="<?= e($form) ?>" value="<?= e($capacity) ?>" placeholder="<?= e($defaultCapacity) ?>">
                            <label><input type="checkbox" name="active" value="1" form="<?= e($form) ?>"<?= $checked ? ' checked' : '' ?>> Aktif</label>
                            <?php if ($isRow): ?>
                                <?php foreach ($rowErrors as $message): ?><div class="field-error"><?= e($message) ?></div><?php endforeach; ?>
                            <?php endif; ?>
                        </td>
                        <td><button type="submit" class="btn btn-light" form="<?= e($form) ?>">Kaydet</button>
                            <form method="post" action="/yonetici/personel/<?= e($agent->id) ?>/sil" class="inline-form" style="display:inline" data-confirm="Bu personeli silmek istediğinizden emin misiniz?">
                                <?= $csrfField() ?>
                                <button type="submit" class="btn btn-light">Sil</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<section class="card narrow-wide">
    <h2>Yeni personel</h2>
    <p class="muted"></p>
    <form method="post" action="/yonetici/personel" novalidate>
        <?= $csrfField() ?>
        <div class="grid-2">
            <div class="form-row">
                <label for="name">Ad</label>
                <input type="text" id="name" name="name" maxlength="50" value="<?= e($old['name'] ?? '') ?>" required>
                <?= $fieldError('name') ?>
            </div>
            <div class="form-row">
                <label for="surname">Soyad</label>
                <input type="text" id="surname" name="surname" maxlength="50" value="<?= e($old['surname'] ?? '') ?>" required>
                <?= $fieldError('surname') ?>
            </div>
        </div>
        <div class="form-row">
            <label for="password">Geçici Şifre<span class="req-star" tabindex="0" aria-label="Şifre gereksinimleri" data-tooltip="En az 8 karakter; en az bir harf, rakam ve noktalama işareti">*</span></label>
            <input type="password" id="password" name="password" autocomplete="new-password" required>
            <?= $fieldError('password') ?>
        </div>
        <button type="submit" class="btn">Personel oluştur</button>
    </form>
</section>
