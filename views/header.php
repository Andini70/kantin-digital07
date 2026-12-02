<?php
$u = $_SESSION['user']; $r = $u['role']; $cur = basename($_SERVER['SCRIPT_NAME']);
$menu = [['dashboard.php','🏠','Dashboard',['superadmin','owner']],['kasir.php','🛒','Kasir',['superadmin','owner','kasir']],
['produk.php','🍱','Produk',['superadmin','owner']],['kategori.php','🏷️','Kategori',['superadmin','owner']],
['laporan.php','📊','Laporan',['superadmin','owner','kasir']],['user.php','👥','Pengguna',['superadmin']]];
?><!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($judul) ?> - Kantin Digital</title><link rel="stylesheet" href="<?= BASE ?>assets/css/style.css"></head>
<body><script>window.APP={base:"<?= BASE ?>",csrf:"<?= csrf() ?>"};</script>
<header class="topbar"><button id="burger" class="btn ghost">☰</button><b>🍰 Kantin Digital</b>
<span class="grow"></span><span class="chip"><?= e($u['nama']) ?> · <?= e($r) ?></span><a class="btn ghost" href="<?= BASE ?>logout.php">Keluar</a></header>
<div class="layout"><nav id="side"><?php foreach ($menu as $m) if (in_array($r, $m[3])): ?>
<a href="<?= $m[0] ?>" class="<?= $cur === $m[0] ? 'on' : '' ?>"><?= $m[1] ?> <?= $m[2] ?></a><?php endif; ?></nav>
<main><h2><?= e($judul) ?></h2>
<?php if (!empty($_SESSION['flash'])): [$m,$t]=$_SESSION['flash']; unset($_SESSION['flash']); ?><div class="alert <?= $t ?>"><?= e($m) ?></div><?php endif; ?>
