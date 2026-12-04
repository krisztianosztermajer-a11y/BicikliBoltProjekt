<?php
// MySQL kapcsolat beállításai – módosítsd a saját tárhelyed adataira.
define('DB_HOST', 'localhost');
define('DB_NAME', 'bicikli_alkatreszek');
define('DB_USER', 'root');
define('DB_PASS', '');

define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'admin123'); // Éles használat előtt változtasd meg!

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
             PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
        );
    }
    return $pdo;
}
if (session_status() === PHP_SESSION_NONE) session_start();

function h($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function logged_in(): bool {
    return !empty($_SESSION['admin_logged_in']);
}
function require_login(): void {
    if (!logged_in()) {
        header('Location: admin.php');
        exit;
    }
}
