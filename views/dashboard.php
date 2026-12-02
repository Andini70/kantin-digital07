<?php require '../config/init.php'; auth(['superadmin', 'owner']); $judul = 'Dashboard';
$h = $pdo->query("SELECT COALESCE(SUM(total),0) omzet, COUNT(*) n FROM transaksi WHERE DATE(tanggal)=CURDATE()")->fetch();
$np = $pdo->query('SELECT COUNT(*) FROM produk')->fetchColumn();
$low = $pdo->query('SELECT nama, stok FROM produk WHERE stok<=10 ORDER BY stok LIMIT 6')->fetchAll();
$top = $pdo->query('SELECT p.nama, p.gambar, SUM(d.qty) terjual FROM detail_transaksi d INNER JOIN produk p ON p.id=d.produk_id GROUP BY p.id ORDER BY terjual DESC LIMIT 5')->fetchAll();
$raw = $pdo->query('SELECT DATE(tanggal) d, SUM(total) t FROM transaksi WHERE tanggal>=CURDATE()-INTERVAL 6 DAY GROUP BY DATE(tanggal)')->fetchAll(PDO::FETCH_KEY_PAIR);
$days = []; for ($i = 6; $i >= 0; $i--) { $d = date('Y-m-d', strtotime("-$i day")); $days[$d] = (int)($raw[$d] ?? 0); }
$max = max(1, max($days));
include 'header.php'; ?>
<div class="stats"><div class="card stat"><span>Omzet Hari Ini</span><b><?= rp($h['omzet']) ?></b></div>
<div class="card stat"><span>Transaksi Hari Ini</span><b><?= $h['n'] ?></b></div>
<div class="card stat"><span>Total Produk</span><b><?= $np ?></b></div></div>
<div class="card"><h3>Penjualan 7 Hari Terakhir</h3><div class="chart">
<?php foreach ($days as $d => $t): ?><div class="bar"><small><?= $t ? number_format($t / 1000, 0) . 'k' : '' ?></small><i style="height:<?= round($t / $max * 100) ?>%"></i><span><?= date('d/m', strtotime($d)) ?></span></div><?php endforeach; ?></div></div>
<div class="grid2"><div class="card"><h3>🔥 Produk Terlaris</h3><?php foreach ($top as $t): ?>
<div class="row"><img class="thumb" src="<?= BASE ?>assets/img/<?= is_file(__DIR__ . '/../assets/img/produk/' . $t['gambar']) ? 'produk' : 'upload' ?>/<?= e($t['gambar']) ?>"><span class="grow"><?= e($t['nama']) ?></span><b><?= $t['terjual'] ?> pcs</b></div>
<?php endforeach; if (!$top) echo '<p class="muted">Belum ada transaksi.</p>'; ?></div>
<div class="card"><h3>⚠️ Stok Menipis</h3><?php foreach ($low as $l): ?><div class="row"><span class="grow"><?= e($l['nama']) ?></span><b class="<?= $l['stok'] <= 5 ? 'red' : '' ?>"><?= $l['stok'] ?></b></div><?php endforeach; if (!$low) echo '<p class="muted">Semua stok aman.</p>'; ?></div></div>
<?php include 'footer.php'; ?>
