<?php

declare(strict_types=1);

namespace Tests\Feature;

final class KernelTest extends FeatureTestCase
{
    public function test_unknown_path_returns_404_page(): void
    {
        $response = $this->get('/olmayan-sayfa');

        self::assertSame(404, $response->status);
        self::assertStringContainsString('Sayfa bulunamadı', $response->body);
    }

    public function test_post_without_csrf_returns_403(): void
    {
        $response = $this->postWithoutCsrf('/');

        self::assertSame(403, $response->status);
        self::assertStringContainsString('Güvenlik anahtarı (CSRF)', $response->body);
    }

    public function test_api_without_session_returns_json_401(): void
    {
        $response = $this->postJson('/api/deneme', ['a' => 1], withCsrf: false);

        self::assertSame(401, $response->status);
        self::assertSame('application/json; charset=utf-8', $response->headers['Content-Type'] ?? null);
        self::assertFalse(json_decode($response->body, true)['ok']);
    }

    public function test_login_page_renders_layout(): void
    {
        $response = $this->get('/giris');

        self::assertSame(200, $response->status);
        self::assertStringContainsString('<title>Destek Talebi Sistemi', $response->body);
        self::assertStringContainsString('name="viewport"', $response->body);
    }

    public function test_wrong_shaped_data_gives_friendly_500_without_leaking_input(): void
    {
<<<<<<< HEAD
        // Veritabanında geçerli satır ama tanınmayan rol değeri (ValueError): katı kip kapatılarak boş ENUM yazılır.
        $pdo = $this->store->pdo();
        $pdo->exec("SET SESSION sql_mode = ''");
        $pdo->exec("INSERT INTO users (id, customer_no, role, password_hash, name, surname) VALUES (1, 'M100002', 'bilinmeyen', 'x', 'Ad', 'Soyad')");
        $pdo->exec('SET SESSION sql_mode = DEFAULT');
=======
        // Geçerli JSON ama yanlış değer: role büyük harfle yazılmış (ValueError).
        file_put_contents($this->root . '/storage/data/users.json', '[{"id":1,"customer_no":"M100002","role":"Customer","password_hash":"x"}]');
>>>>>>> origin/main

        $response = $this->post('/giris', ['customer_no' => 'M100002', 'password' => 'Gizli2026!']);

        self::assertSame(500, $response->status);
        self::assertStringContainsString('Beklenmeyen bir hata oluştu', $response->body);
        self::assertStringNotContainsString('Gizli2026!', $response->body);
    }

    public function test_post_body_dropped_by_php_limit_shows_size_message_not_csrf(): void
    {
        // post_max_size aşılınca PHP $_POST ve $_FILES'ı boş bırakır; yalnız Content-Length kalır.
        $response = $this->kernel->handle(new \App\Core\Http\Request('POST', '/talepler', [], [], [], ['Content-Length' => '99999999999']));

        self::assertSame(413, $response->status);
        self::assertStringContainsString('Gönderilen dosyalar toplamda çok büyük', $response->body);
        self::assertStringNotContainsString('CSRF', $response->body);
    }

    public function test_logged_in_user_with_corrupt_data_sees_friendly_500_page(): void
    {
        $number = $this->kernel->authService()
            ->register('Ahmet', 'Yılmaz', 'gizliSifre1!', \App\Service\AuthService::SECRET_QUESTIONS[0], 'pamuk')->customerNo;
        $this->post('/giris', ['customer_no' => $number, 'password' => 'gizliSifre1!']);
<<<<<<< HEAD
        // Veri katmanı hatası: tablo bir süreliğine erişilemez (veritabanı hatası => StorageException).
        $pdo = $this->store->pdo();
        $pdo->exec('RENAME TABLE users TO users_gecici');
        try {
            $response = $this->get('/talepler');
        } finally {
            $pdo->exec('RENAME TABLE users_gecici TO users');
        }
=======
        $path = $this->root . '/storage/data/users.json';
        file_put_contents($path, '[{"id":1,'); // yarım kalmış JSON

        $response = $this->get('/talepler');
>>>>>>> origin/main

        self::assertSame(500, $response->status);
        self::assertStringContainsString('<title>Destek Talebi Sistemi', $response->body, 'Düz metin değil, sayfa düzeniyle gösterilmeli.');
        self::assertStringContainsString('Veri okunamadı', $response->body);
<<<<<<< HEAD
        self::assertSame(1, (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(), 'Kullanıcı verisi bozulmamalı.');
=======
        self::assertSame('[{"id":1,', file_get_contents($path), 'Bozuk dosyanın üzerine yazılmamalı.');
>>>>>>> origin/main
    }

    public function test_html_responses_have_security_headers(): void
    {
        $response = $this->get('/giris');

        self::assertSame('nosniff', $response->headers['X-Content-Type-Options'] ?? null);
        self::assertSame('DENY', $response->headers['X-Frame-Options'] ?? null);
    }
}
