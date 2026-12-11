<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';
session_start(['cookie_httponly'=>true, 'cookie_samesite'=>'Lax', 'use_strict_mode'=>true,
    'cookie_secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
header('Content-Type: text/html; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $name = getenv('DB_NAME') ?: 'php_sozh';
        $pdo = new PDO("mysql:host=$host;dbname=$name;charset=utf8mb4",
            getenv('DB_USER') ?: 'sozh', getenv('DB_PASS') ?: 'local_study_password',
            [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
             PDO::ATTR_EMULATE_PREPARES=>false]);
    }
    return $pdo;
}
function redirect(string $page): void { header('Location: index.php?page=' . $page); exit; }
function csrfField(): void { echo '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">'; }
function requireLogin(): void { if (!isset($_SESSION['user_id'])) redirect('login'); }
function query(string $sql, array $params = []): PDOStatement {
    $statement = db()->prepare($sql); $statement->execute($params); return $statement;
}
