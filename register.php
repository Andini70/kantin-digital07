<?php
require 'config/init.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $nama = trim($_POST['nama'] ?? ''); $un = strtolower(trim($_POST['username'] ?? ''));
    $pw = $_POST['password'] ?? ''; $pw2 = $_POST['password2'] ?? '';
    if ($nama === '' || !preg_match('/^[a-z0-9_]{4,20}$/', $un)) $err = 'Nama wajib diisi & username 4-20 karakter (huruf kecil, angka, _).';
    elseif (strlen($pw) < 6) $err = 'Password minimal 6 karakter.';
    elseif ($pw !== $pw2) $err = 'Konfirmasi password tidak sama.';
    else {
        $c = $pdo->prepare('SELECT COUNT(*) FROM users WHERE username=?'); $c->execute([$un]);
        if ($c->fetchColumn()) $err = 'Username sudah dipakai.';
        else {
            // Registrasi publik selalu berperan Kasir
            $pdo->prepare("INSERT INTO users(nama,username,password,role) VALUES(?,?,?, 'kasir')")
                ->execute([$nama, $un, password_hash($pw, PASSWORD_DEFAULT)]);
            flash('Registrasi berhasil! Silakan login.'); header('Location: login.php'); exit;
        }
    }
}
?><!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Daftar - Kantin Digital</title><link rel="stylesheet" href="<?= BASE ?>assets/css/style.css"></head>
<body class="auth"><form class="card auth-card" method="post" data-validate>
<div class="logo">🍩</div><h1>Daftar Akun</h1><p class="muted">Akun baru berperan sebagai Kasir</p>
<?php if ($err): ?><div class="alert err"><?= e($err) ?></div><?php endif; ?>
<?= csrf_field() ?>
<label>Nama Lengkap</label><input name="nama" required value="<?= e($_POST['nama'] ?? '') ?>">
<label>Username</label><input name="username" required pattern="[a-zA-Z0-9_]{4,20}" value="<?= e($_POST['username'] ?? '') ?>">
<label>Password</label><input type="password" name="password" required minlength="6">
<label>Ulangi Password</label><input type="password" name="password2" required minlength="6">
<button class="btn block">Daftar</button>
<p class="muted center">Sudah punya akun? <a href="login.php">Masuk</a></p></form>
<script src="<?= BASE ?>assets/js/app.js"></script></body></html>
