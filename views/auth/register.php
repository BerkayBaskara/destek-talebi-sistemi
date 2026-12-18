<?php
/** @var array<string, string> $old */
/** @var array<string, string> $errors */
/** @var list<string> $questions */
/** @var callable $csrfField */
/** @var \App\Core\View $view */
$fieldError = static fn (string $f): string => isset($errors[$f]) ? '<div class="field-error">' . e($errors[$f]) . '</div>' : '';
?>
<section class="card narrow">
    <h1>Kayıt ol</h1>
    <p class="muted"></p>
    <form method="post" action="/kayit" novalidate>
        <?= $csrfField() ?>
        <div class="form-row">
            <label for="name">Ad</label>
            <input type="text" id="name" name="name" value="<?= e($old['name'] ?? '') ?>" required>
            <?= $fieldError('name') ?>
        </div>
        <div class="form-row">
            <label for="surname">Soyad</label>
            <input type="text" id="surname" name="surname" value="<?= e($old['surname'] ?? '') ?>" required>
            <?= $fieldError('surname') ?>
        </div>
        <div class="form-row">
            <label for="password">Şifre<span class="req-star" tabindex="0" aria-label="Şifre gereksinimleri" data-tooltip="En az 8 karakter; en az bir harf, rakam ve noktalama işareti">*</span></label>
            <input type="password" id="password" name="password" autocomplete="new-password" required>
            <?= $fieldError('password') ?>
        </div>
        <div class="form-row">
            <label for="password_confirm">Şifre (tekrar)<span class="req-star" tabindex="0" aria-label="Şifre gereksinimleri" data-tooltip="En az 8 karakter; en az bir harf, rakam ve noktalama işareti">*</span></label>
            <input type="password" id="password_confirm" name="password_confirm" autocomplete="new-password" required>
            <?= $fieldError('password_confirm') ?>
        </div>
        <div class="form-row">
            <label for="question_type">Gizli soru türü</label>
            <select id="question_type" name="question_type" required>
                <option value="">Seçiniz</option>
                <option value="default"<?= ($old['question_type'] ?? '') === 'default' ? ' selected' : '' ?>>Varsayılan Soru</option>
                <option value="custom"<?= ($old['question_type'] ?? '') === 'custom' ? ' selected' : '' ?>>Kendi Sorumu Oluşturacağım</option>
            </select>
            <?= $fieldError('secret_question') ?>
        </div>
        <div class="form-row" id="default-question-row" hidden>
            <label for="secret_question">Gizli soru</label>
            <select id="secret_question" name="secret_question">
                <option value="">Seçiniz</option>
                <?php foreach ($questions as $question): ?>
                    <option value="<?= e($question) ?>"<?= ($old['secret_question'] ?? '') === $question ? ' selected' : '' ?>><?= e($question) ?></option>
                <?php endforeach; ?>
            </select>
            <?= $fieldError('secret_question') ?>
        </div>
        <div class="form-row" id="custom-question-row" hidden>
            <label for="custom_question">Kendi sorunuz</label>
            <input type="text" id="custom_question" name="custom_question" maxlength="150" value="<?= e($old['custom_question'] ?? '') ?>">
            <?= $fieldError('custom_question') ?>
        </div>
        <div class="form-row">
            <label for="secret_answer">Gizli sorunun cevabı</label>
            <input type="text" id="secret_answer" name="secret_answer" value="<?= e($old['secret_answer'] ?? '') ?>" required>
            <?= $fieldError('secret_answer') ?>
        </div>
        <script>
        (function () {
            var type = document.getElementById('question_type');
            var defRow = document.getElementById('default-question-row');
            var cusRow = document.getElementById('custom-question-row');
            function update() {
                var v = type.value;
                defRow.hidden = v !== 'default';
                cusRow.hidden = v !== 'custom';
            }
            type.addEventListener('change', update);
            update();
        })();
        </script>
        <button type="submit" class="btn">Kayıt ol</button>
    </form>
    <p class="muted">Zaten hesabınız var mı? <a href="/giris">Giriş yapın</a></p>
</section>
