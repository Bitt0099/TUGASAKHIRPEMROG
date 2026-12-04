<?php

function env_val(string $key, string $default = ''): string
{
    if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
        return (string) $_ENV[$key];
    }
    $val = getenv($key);
    if ($val !== false && $val !== '') {
        return (string) $val;
    }
    return $default;
}

function get_db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $driver = strtolower(env_val('DB_CONNECTION', 'mysql'));

    if ($driver === 'pgsql') {
        $host = env_val('DB_HOST', '127.0.0.1');
        $port = env_val('DB_PORT', '5432');
        $dbname = env_val('DB_DATABASE', 'postgres');
        $user = env_val('DB_USERNAME', 'postgres');
        $pass = env_val('DB_PASSWORD', '');
        $sslmode = env_val('DB_SSLMODE', 'require');

        $dsn = "pgsql:host={$host};port={$port};dbname={$dbname};sslmode={$sslmode}";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];

        // Diperlukan untuk Supabase Transaction Pooler (port 6543)
        if ($port === '6543' || env_val('DB_EMULATE_PREPARES') === 'true') {
            $options[PDO::ATTR_EMULATE_PREPARES] = true;
        }

        $pdo = new PDO($dsn, $user, $pass, $options);
        return $pdo;
    }

    // Default lokal: MySQL Laragon
    $host = env_val('DB_HOST', '127.0.0.1');
    $port = env_val('DB_PORT', '3306');
    $dbname = env_val('DB_DATABASE', 'db_pengadua_kampus');
    $user = env_val('DB_USERNAME', 'root');
    $pass = env_val('DB_PASSWORD', '');

    $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    return $pdo;
}
