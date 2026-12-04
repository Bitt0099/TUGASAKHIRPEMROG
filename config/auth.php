<?php

function app_secret(): string
{
    $key = env_val('APP_KEY', 'sipenfa-kampus-secret-key-2026');
    return hash('sha256', $key, true);
}

function sign_payload(array $data): string
{
    $json = json_encode($data, JSON_UNESCAPED_UNICODE);
    $b64 = rtrim(strtr(base64_encode($json), '+/', '-_'), '=');
    $sig = hash_hmac('sha256', $b64, app_secret());
    return $b64 . '.' . $sig;
}

function verify_payload(?string $token): ?array
{
    if (!$token || !str_contains($token, '.')) {
        return null;
    }
    [$b64, $sig] = explode('.', $token, 2);
    $expected = hash_hmac('sha256', $b64, app_secret());
    if (!hash_equals($expected, $sig)) {
        return null;
    }
    $padded = str_pad(strtr($b64, '-_', '+/'), strlen($b64) % 4 === 0 ? strlen($b64) : strlen($b64) + 4 - (strlen($b64) % 4), '=');
    $json = base64_decode($padded, true);
    if ($json === false) {
        return null;
    }
    $data = json_decode($json, true);
    if (!is_array($data)) {
        return null;
    }
    if (isset($data['exp']) && time() > (int) $data['exp']) {
        return null;
    }
    return $data;
}

function is_https_request(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}

function set_app_cookie(string $name, string $value, int $ttlSeconds = 7200): void
{
    setcookie($name, $value, [
        'expires' => $ttlSeconds > 0 ? time() + $ttlSeconds : time() - 3600,
        'path' => '/',
        'secure' => is_https_request(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function auth_login(array $user): void
{
    $payload = [
        'id' => (int) $user['id'],
        'name' => $user['name'],
        'nim' => $user['nim'] ?? null,
        'email' => $user['email'],
        'role' => $user['role'],
        'exp' => time() + (86400 * 7),
    ];
    set_app_cookie('sipenfa_auth', sign_payload($payload), 86400 * 7);
}

function auth_logout(): void
{
    set_app_cookie('sipenfa_auth', '', -3600);
    unset($_COOKIE['sipenfa_auth']);
}

function current_user(): ?array
{
    static $cached = false;
    if ($cached !== false) {
        return $cached;
    }
    $data = verify_payload($_COOKIE['sipenfa_auth'] ?? null);
    $cached = $data ?: null;
    return $cached;
}

function is_admin(): bool
{
    $u = current_user();
    return $u !== null && ($u['role'] ?? '') === 'admin';
}

function require_admin(): void
{
    if (!is_admin()) {
        flash_set('error', 'Akses terbatas untuk Administrator Sarana & Prasarana.');
        redirect('?page=login');
    }
}

function flash_set(string $type, string $message): void
{
    $payload = ['type' => $type, 'message' => $message, 'exp' => time() + 120];
    set_app_cookie('sipenfa_flash', sign_payload($payload), 120);
}

function flash_get(): ?array
{
    $data = verify_payload($_COOKIE['sipenfa_flash'] ?? null);
    if ($data) {
        set_app_cookie('sipenfa_flash', '', -3600);
        unset($_COOKIE['sipenfa_flash']);
    }
    return $data;
}
