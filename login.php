<?php
require 'config/init.php';
if (!empty($_SESSION['user'])) { header('Location: ' . home_for($_SESSION['user']['role'])); exit; }
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $st = $pdo->prepare('SELECT * FROM users WHERE username=?');
    $st->execute([trim($_POST['username'] ?? '')]);
    $u = $st->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $u['id'], 'nama' => $u['nama'], 'role' => $u['role']];
        header('Location: ' . home_for($u['role'])); exit;
    }
    $err = 'Username atau password salah!';
}
?><!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login - Kantin Digital</title><link rel="stylesheet" href="<?= BASE ?>assets/css/style.css"></head>
<body class="auth"><form class="card auth-card" method="post" data-validate>
<div class="logo">🍰</div><h1>Kantin Digital</h1><p class="muted">Masuk untuk memulai transaksi</p>
<?php if ($err): ?><div class="alert err"><?= e($err) ?></div><?php endif; ?>
<?php if (!empty($_SESSION['flash'])): [$m,$t]=$_SESSION['flash']; unset($_SESSION['flash']); ?><div class="alert <?= $t ?>"><?= e($m) ?></div><?php endif; ?>
<?= csrf_field() ?>
<label>Username</label><input name="username" required autofocus>
<label>Password</label><input type="password" name="password" required>
<button class="btn block">Masuk</button>
<p class="muted center">Belum punya akun? <a href="register.php">Daftar</a></p></form>
<script src="<?= BASE ?>assets/js/app.js"></script></body></html>
