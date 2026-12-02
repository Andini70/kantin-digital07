<?php
// Konfigurasi, koneksi database, session & helper
session_start();
define('BASE', rtrim(str_replace(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']), '', str_replace('\\', '/', dirname(__DIR__))), '/') . '/');
try {
    $pdo = new PDO('mysql:host=localhost;dbname=kantin_digital;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    exit('Koneksi database gagal. Import database.sql & cek config/init.php');
}
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rp($n) { return 'Rp ' . number_format((int)$n, 0, ',', '.'); }
function flash($msg, $type = 'ok') { $_SESSION['flash'] = [$msg, $type]; }
function csrf() { return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }
function csrf_field() { return '<input type="hidden" name="csrf" value="' . csrf() . '">'; }
function csrf_check($t = null) {
    $t = $t ?? ($_POST['csrf'] ?? '');
    if (!hash_equals(csrf(), $t)) { http_response_code(419); exit('Token tidak valid'); }
}
// Middleware: wajib login & sesuai role
function auth(array $roles = []) {
    if (empty($_SESSION['user'])) { header('Location: ' . BASE . 'login.php'); exit; }
    if ($roles && !in_array($_SESSION['user']['role'], $roles, true)) {
        http_response_code(403); exit('Akses ditolak untuk role Anda.');
    }
}
function home_for($role) { return BASE . 'views/' . ($role === 'kasir' ? 'kasir.php' : 'dashboard.php'); }
