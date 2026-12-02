<?php
declare(strict_types=1);
session_set_cookie_params(['httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off','samesite'=>'Lax']);
session_start();
header('Cache-Control: no-store');
$_SESSION['token'] ??= bin2hex(random_bytes(32));
function db(): PDO {
    static $db;
    if (!$db) {
        $user = getenv('SCHOOL_DB_USER');
        if (!$user) throw new RuntimeException('Database is not configured.');
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', getenv('SCHOOL_DB_HOST') ?: 'localhost', getenv('SCHOOL_DB_NAME') ?: 'school_db');
        $db = new PDO($dsn, $user, getenv('SCHOOL_DB_PASSWORD') ?: '', [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
    }
    return $db;
}
function signed_in(): bool {
    return isset($_SESSION['UserLogin']) && in_array($_SESSION['access'] ?? '', ['administrator','user'], true);
}
