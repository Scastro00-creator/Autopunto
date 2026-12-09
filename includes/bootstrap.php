<?php
declare(strict_types=1);
session_start();
$config = require __DIR__ . '/../config/config.php';
define('BASE', rtrim($config['base_url'], '/'));

try {
    $pdo = new PDO(
        "mysql:host={$config['db_host']};dbname={$config['db_name']};charset=utf8mb4",
        $config['db_user'], $config['db_pass'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('No se pudo conectar con la base de datos. Revisa config/config.php.');
}

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function redirect(string $path): never { header('Location: ' . BASE . '/' . ltrim($path, '/')); exit; }
function flash(string $msg = '', string $type = 'ok'): ?array {
    if ($msg !== '') { $_SESSION['flash'] = ['msg' => $msg, 'type' => $type]; return null; }
    $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}
function csrf_token(): string {
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_check(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(403); exit('Petición no válida (token CSRF).');
    }
}
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): array {
    $u = current_user();
    if (!$u) { flash('Inicia sesión para continuar.', 'error'); redirect('login.php'); }
    return $u;
}
function require_role(string ...$roles): array {
    $u = require_login();
    if (!in_array($u['rol'], $roles, true)) { http_response_code(403); exit('Acceso denegado: no tienes permisos para esta página.'); }
    return $u;
}
function normaliza_matricula(string $m): string { return strtoupper(preg_replace('/[\s\-]/', '', $m)); }
function money($n): string { return number_format((float)$n, 2, ',', '.') . ' €'; }
// Devuelve la URL de una imagen: si es ruta relativa (assets/...), le antepone BASE; si es http(s), la deja igual.
function img_url(?string $path): string {
    if (!$path) return '';
    return preg_match('#^https?://#i', $path) ? $path : BASE . '/' . ltrim($path, '/');
}
