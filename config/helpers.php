<?php

function e(?string $str): string
{
    return htmlspecialchars((string) $str, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): never
{
    if (str_starts_with($url, '?')) {
        $reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $url = $reqPath . $url;
    }
    header('Location: ' . $url);
    exit;
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim((string) $text, '-') ?: 'kategori-' . time();
}

function str_limit(?string $text, int $limit = 40): string
{
    $text = (string) $text;
    if (mb_strlen($text) <= $limit) {
        return $text;
    }
    return mb_substr($text, 0, $limit) . '...';
}

function format_wib(?string $datetime, string $format = 'd M Y, H:i'): string
{
    if (empty($datetime)) {
        return '-';
    }
    try {
        $dt = new DateTimeImmutable($datetime, new DateTimeZone('Asia/Jakarta'));
        return $dt->format($format);
    } catch (Throwable) {
        return $datetime;
    }
}

function time_ago(?string $datetime): string
{
    if (empty($datetime)) {
        return '-';
    }
    try {
        $dt = new DateTimeImmutable($datetime);
        $now = new DateTimeImmutable('now');
        $diff = $now->getTimestamp() - $dt->getTimestamp();
        if ($diff < 60) {
            return 'Baru saja';
        }
        if ($diff < 3600) {
            return floor($diff / 60) . ' menit lalu';
        }
        if ($diff < 86400) {
            return floor($diff / 3600) . ' jam lalu';
        }
        return floor($diff / 86400) . ' hari lalu';
    } catch (Throwable) {
        return $datetime;
    }
}

function render_view(string $view, array $data = [], string $layout = 'layout_public'): void
{
    extract($data, EXTR_SKIP);
    $flash = flash_get();

    ob_start();
    require dirname(__DIR__) . '/views/' . $view . '.php';
    $content = ob_get_clean();

    require dirname(__DIR__) . '/views/' . $layout . '.php';
}

function generate_ticket_number(PDO $pdo): string
{
    $prefix = 'TKT-' . date('Ymd') . '-';
    $start = date('Y-m-d 00:00:00');
    $end = date('Y-m-d 00:00:00', strtotime('+1 day'));

    $stmt = $pdo->prepare('SELECT COUNT(*) FROM complaints WHERE created_at >= :start AND created_at < :end');
    $stmt->execute([':start' => $start, ':end' => $end]);
    $seq = (int) $stmt->fetchColumn() + 1;

    while (true) {
        $candidate = $prefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
        $chk = $pdo->prepare('SELECT COUNT(*) FROM complaints WHERE ticket_number = :t');
        $chk->execute([':t' => $candidate]);
        if ((int) $chk->fetchColumn() === 0) {
            return $candidate;
        }
        $seq++;
    }
}
