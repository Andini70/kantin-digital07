<?php require '../config/init.php'; auth(['superadmin', 'owner', 'kasir']);
$st = $pdo->prepare('SELECT t.*, u.nama kasir FROM transaksi t INNER JOIN users u ON u.id=t.user_id WHERE t.id=?'); $st->execute([(int)($_GET['id'] ?? 0)]); $t = $st->fetch();
if (!$t || ($_SESSION['user']['role'] === 'kasir' && $t['user_id'] != $_SESSION['user']['id'])) exit('Struk tidak ditemukan.');
$d = $pdo->prepare('SELECT d.*, p.nama FROM detail_transaksi d INNER JOIN produk p ON p.id=d.produk_id WHERE d.transaksi_id=?'); $d->execute([$t['id']]);
?><!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Struk <?= e($t['kode']) ?></title><link rel="stylesheet" href="<?= BASE ?>assets/css/style.css"></head>
<body class="struk-page"><div class="struk"><h3 class="center">🍰 KANTIN DIGITAL</h3><p class="center muted">Struk Pembelian</p><hr>
<p>No: <?= e($t['kode']) ?><br>Tgl: <?= e($t['tanggal']) ?><br>Kasir: <?= e($t['kasir']) ?></p><hr>
<?php foreach ($d as $r): ?><div><?= e($r['nama']) ?></div><div class="sr"><span><?= $r['qty'] ?> x <?= rp($r['harga']) ?></span><span><?= rp($r['subtotal']) ?></span></div><?php endforeach; ?><hr>
<div class="sr"><span>Subtotal</span><span><?= rp($t['subtotal']) ?></span></div><div class="sr"><span>Diskon (<?= $t['diskon_persen'] ?>%)</span><span>-<?= rp($t['diskon']) ?></span></div>
<div class="sr"><b>TOTAL</b><b><?= rp($t['total']) ?></b></div><div class="sr"><span>Bayar</span><span><?= rp($t['bayar']) ?></span></div><div class="sr"><span>Kembali</span><span><?= rp($t['kembalian']) ?></span></div><hr>
<p class="center">Terima kasih 💖</p>
<div class="noprint center"><button class="btn" onclick="print()">🖨️ Cetak</button> <a class="btn ghost" href="kasir.php">Transaksi Baru</a></div></div></body></html>
