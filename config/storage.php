<?php

function upload_photo(array $file, string $folder): ?string
{
    if (empty($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return null;
    }

    $allowedMime = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if (!isset($allowedMime[$mime])) {
        throw new RuntimeException('Format foto harus JPG, PNG, atau WEBP.');
    }

    if (($file['size'] ?? 0) > 4 * 1024 * 1024) {
        throw new RuntimeException('Ukuran foto maksimal 4 MB.');
    }

    $ext = $allowedMime[$mime];
    $random = bin2hex(random_bytes(5));
    $filename = date('YmdHis') . '_' . $random . '.' . $ext;
    $folder = trim($folder, '/');

    $supabaseUrl = normalize_supabase_url(env_val('SUPABASE_URL'));
    $supabaseKey = trim(env_val('SUPABASE_KEY'));
    $bucket = trim(env_val('SUPABASE_BUCKET', 'complaints-media'), '/');

    if ($supabaseUrl !== '' && $supabaseKey !== '') {
        $objectPath = "{$folder}/{$filename}";
        $endpoint = "{$supabaseUrl}/storage/v1/object/{$bucket}/{$objectPath}";
        $binary = file_get_contents($file['tmp_name']);

        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $binary,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'apikey: ' . $supabaseKey,
                'Authorization: Bearer ' . $supabaseKey,
                'Content-Type: ' . $mime,
                'x-upsert: true',
            ],
            CURLOPT_TIMEOUT => 30,
        ]);
        $response = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        if ($curlErr !== '' || $httpCode < 200 || $httpCode >= 300) {
            throw new RuntimeException('Gagal mengunggah foto ke Supabase Storage (' . $httpCode . '): ' . ($curlErr ?: $response));
        }

        return "{$supabaseUrl}/storage/v1/object/public/{$bucket}/{$objectPath}";
    }

    // Fallback lokal di Laragon
    $targetDir = dirname(__DIR__) . '/uploads/' . $folder;
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }
    $destPath = $targetDir . '/' . $filename;
    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        throw new RuntimeException('Gagal menyimpan foto ke direktori lokal.');
    }

    return "uploads/{$folder}/{$filename}";
}

function normalize_supabase_url(string $raw): string
{
    $raw = trim($raw);
    if ($raw === '') {
        return '';
    }
    if (!str_contains($raw, '://')) {
        $raw = 'https://' . ltrim($raw, '/');
    }
    $parts = parse_url($raw);
    if (!$parts || empty($parts['host'])) {
        return rtrim($raw, '/');
    }
    $scheme = $parts['scheme'] ?? 'https';
    $host = $parts['host'];
    $path = $parts['path'] ?? '';

    if (str_contains($host, 'supabase.com') && preg_match('#/dashboard/project/([a-z0-9]+)#i', $path, $m)) {
        return 'https://' . $m[1] . '.supabase.co';
    }

    return $scheme . '://' . $host;
}

function media_url(?string $path): ?string
{
    if (empty($path)) {
        return null;
    }
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
        return $path;
    }
    $clean = ltrim($path, '/');
    if (str_starts_with($clean, 'uploads/')) {
        return $clean;
    }
    return 'storage/' . $clean;
}
