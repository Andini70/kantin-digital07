<?php require '../config/init.php'; auth(['superadmin', 'owner', 'kasir']); $judul = 'Kasir';
$prods = $pdo->query('SELECT p.*, k.nama kat FROM produk p INNER JOIN kategori k ON k.id=p.kategori_id ORDER BY k.id, p.nama')->fetchAll();
$kats = $pdo->query('SELECT * FROM kategori')->fetchAll(); $js = 'kasir.js';
include 'header.php'; ?>
<div class="pos"><section>
<div class="card inline"><input id="cari" placeholder="🔍 Cari menu..."><select id="fkat"><option value="">Semua Kategori</option><?php foreach ($kats as $k): ?><option><?= e($k['nama']) ?></option><?php endforeach; ?></select></div>
<div class="products"><?php foreach ($prods as $p): $src = BASE . 'assets/img/' . (is_file(__DIR__ . '/../assets/img/produk/' . $p['gambar']) ? 'produk' : 'upload') . '/' . $p['gambar']; ?>
<button class="pcard" <?= $p['stok'] < 1 ? 'disabled' : '' ?> data-id="<?= $p['id'] ?>" data-nama="<?= e($p['nama']) ?>" data-harga="<?= $p['harga'] ?>" data-stok="<?= $p['stok'] ?>" data-kat="<?= e($p['kat']) ?>">
<img src="<?= e($src) ?>" alt=""><b><?= e($p['nama']) ?></b><span><?= rp($p['harga']) ?></span><small>Stok: <?= $p['stok'] ?></small></button><?php endforeach; ?></div></section>
<aside class="card cart"><h3>🛍️ Keranjang</h3><div id="items"><p class="muted">Belum ada item</p></div>
<div class="sum"><div><span>Subtotal</span><b id="sub">Rp 0</b></div>
<div><span>Diskon (%)</span><input type="number" id="disc" min="0" max="100" value="0"></div>
<div><span>Potongan</span><b id="pot">Rp 0</b></div><div class="big"><span>TOTAL</span><b id="tot">Rp 0</b></div>
<div><span>Bayar</span><input type="number" id="bayar" min="0" placeholder="0"></div>
<div class="quick"><button type="button" id="pas" class="btn sm ghost">Uang Pas</button><button type="button" id="pas" class="btn sm ghost qk" data-v="20000">20k</button><button type="button" id="pas" class="btn sm ghost qk" data-v="50000">50k</button><button type="button" id="pas" class="btn sm ghost qk" data-v="100000">100k</button></div>
<div class="big"><span>Kembalian</span><b id="kem">Rp 0</b></div>
<div id="kurang-info" class="alert err" style="display:none;margin-top:8px"></div></div>
<button class="btn block" id="pay">Proses Pembayaran</button><button class="btn block ghost" id="clr">Kosongkan</button><div id="msg"></div></aside></div>
<?php include 'footer.php'; ?>
<button class="btn block" id="pay">Proses Pembayaran</button><button class="btn block ghost" id="clr">Kosongkan</button><div id="msg"></div></aside></div>
<?php include 'footer.php'; ?>