<?php require '../config/init.php'; auth(['superadmin', 'owner', 'kasir']); $judul = 'Laporan Penjualan';
$dari = $_GET['dari'] ?? date('Y-m-01'); $sampai = $_GET['sampai'] ?? date('Y-m-d');
$w = 'DATE(t.tanggal) BETWEEN ? AND ?'; $par = [$dari, $sampai];
if ($_SESSION['user']['role'] === 'kasir') { $w .= ' AND t.user_id=?'; $par[] = $_SESSION['user']['id']; }
$st = $pdo->prepare("SELECT t.*, u.nama kasir FROM transaksi t INNER JOIN users u ON u.id=t.user_id WHERE $w ORDER BY t.tanggal DESC"); $st->execute($par); $trx = $st->fetchAll();
$st = $pdo->prepare("SELECT p.nama, SUM(d.qty) qty, SUM(d.subtotal) jml FROM detail_transaksi d INNER JOIN transaksi t ON t.id=d.transaksi_id INNER JOIN produk p ON p.id=d.produk_id WHERE $w GROUP BY p.id ORDER BY qty DESC"); $st->execute($par); $rekap = $st->fetchAll();
$omzet = array_sum(array_column($trx, 'total'));
include 'header.php'; ?>
<form class="card inline noprint" data-validate>Dari <input type="date" name="dari" value="<?= e($dari) ?>" required> Sampai <input type="date" name="sampai" value="<?= e($sampai) ?>" required><button class="btn">Filter</button><button type="button" class="btn ghost" onclick="print()">🖨️ Cetak</button></form>
<div class="stats"><div class="card stat"><span>Periode</span><b style="font-size:1rem"><?= e($dari) ?> s/d <?= e($sampai) ?></b></div><div class="card stat"><span>Transaksi</span><b><?= count($trx) ?></b></div><div class="card stat"><span>Total Omzet</span><b><?= rp($omzet) ?></b></div></div>
<div class="card"><h3>Rekap per Produk</h3><table><tr><th>Produk</th><th>Terjual</th><th>Pendapatan</th></tr><?php foreach ($rekap as $r): ?><tr><td><?= e($r['nama']) ?></td><td><?= $r['qty'] ?></td><td><?= rp($r['jml']) ?></td></tr><?php endforeach; ?></table></div>
<div class="card"><h3>Daftar Transaksi</h3><table><tr><th>Kode</th><th>Tanggal</th><th>Kasir</th><th>Total</th><th class="noprint">Struk</th></tr>
<?php foreach ($trx as $t): ?><tr><td><?= e($t['kode']) ?></td><td><?= e($t['tanggal']) ?></td><td><?= e($t['kasir']) ?></td><td><?= rp($t['total']) ?></td><td class="noprint"><a href="struk.php?id=<?= $t['id'] ?>" target="_blank">Lihat</a></td></tr><?php endforeach; if (!$trx) echo '<tr><td colspan="5" class="muted">Tidak ada data.</td></tr>'; ?></table></div>
<?php include 'footer.php'; ?>
