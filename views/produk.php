<?php require '../config/init.php'; auth(['superadmin', 'owner']); $judul = 'Kelola Produk';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check(); $a = $_POST['aksi'];
    try {
        if ($a === 'hapus') { $pdo->prepare('DELETE FROM produk WHERE id=?')->execute([(int)$_POST['id']]); flash('Produk dihapus.'); }
        else {
            $nama = trim($_POST['nama']); $kat = (int)$_POST['kategori_id']; $harga = (int)$_POST['harga']; $stok = (int)$_POST['stok'];
            if ($nama === '' || $harga < 0 || $stok < 0 || !$kat) throw new Exception('Data produk tidak valid.');
            $img = $_POST['gambar_lama'] ?: 'default.svg';
            if (!empty($_FILES['gambar']['name'])) {
                $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp']) || $_FILES['gambar']['size'] > 2097152 || !@getimagesize($_FILES['gambar']['tmp_name']))
                    throw new Exception('Foto harus JPG/PNG/WEBP maksimal 2MB.');
                $img = uniqid('p') . '.' . $ext;
                move_uploaded_file($_FILES['gambar']['tmp_name'], '../assets/img/upload/' . $img);
            }
            if ($a === 'tambah') $pdo->prepare('INSERT INTO produk(kategori_id,nama,harga,stok,gambar) VALUES(?,?,?,?,?)')->execute([$kat, $nama, $harga, $stok, $img]);
            else $pdo->prepare('UPDATE produk SET kategori_id=?,nama=?,harga=?,stok=?,gambar=? WHERE id=?')->execute([$kat, $nama, $harga, $stok, $img, (int)$_POST['id']]);
            flash('Produk berhasil disimpan.');
        }
    } catch (PDOException $ex) { flash('Produk sudah pernah dipakai transaksi, tidak bisa dihapus.', 'err'); }
    catch (Exception $ex) { flash($ex->getMessage(), 'err'); }
    header('Location: produk.php'); exit;
}
$q = trim($_GET['q'] ?? ''); $per = 8; $page = max(1, (int)($_GET['p'] ?? 1));
$c = $pdo->prepare('SELECT COUNT(*) FROM produk WHERE nama LIKE ?'); $c->execute(["%$q%"]);
$pages = max(1, ceil($c->fetchColumn() / $per)); $off = ($page - 1) * $per;
$st = $pdo->prepare("SELECT p.*, k.nama kat FROM produk p INNER JOIN kategori k ON k.id=p.kategori_id WHERE p.nama LIKE ? ORDER BY p.id DESC LIMIT $per OFFSET $off");
$st->execute(["%$q%"]); $rows = $st->fetchAll();
$kats = $pdo->query('SELECT * FROM kategori')->fetchAll();
function imgsrc($g) { return BASE . 'assets/img/' . (is_file(__DIR__ . '/../assets/img/produk/' . $g) ? 'produk' : 'upload') . '/' . e($g); }
include 'header.php'; ?>
<div class="card inline"><input id="live" placeholder="🔍 Cari produk (langsung)..." data-filter="#tbl tr.item"><button class="btn" data-open="mdl" id="btnAdd">+ Produk Baru</button></div>
<div class="card"><table id="tbl"><tr><th>Foto</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
<?php foreach ($rows as $r): ?><tr class="item"><td><img class="thumb" src="<?= imgsrc($r['gambar']) ?>"></td><td><?= e($r['nama']) ?></td><td><?= e($r['kat']) ?></td><td><?= rp($r['harga']) ?></td>
<td class="<?= $r['stok'] <= 5 ? 'red' : '' ?>"><?= $r['stok'] ?></td><td class="nw">
<button class="btn sm btnEdit" data-open="mdl" data-json='<?= e(json_encode($r)) ?>'>Edit</button>
<form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn sm danger" onclick="return confirm('Hapus produk?')">Hapus</button></form></td></tr><?php endforeach; ?></table>
<div class="pager"><?php for ($i = 1; $i <= $pages; $i++): ?><a class="<?= $i === $page ? 'on' : '' ?>" href="?p=<?= $i ?>&q=<?= urlencode($q) ?>"><?= $i ?></a><?php endfor; ?></div></div>
<div class="modal" id="mdl"><form method="post" enctype="multipart/form-data" class="card" data-validate><h3 id="mt">Produk</h3><?= csrf_field() ?>
<input type="hidden" name="aksi" id="f_aksi" value="tambah"><input type="hidden" name="id" id="f_id"><input type="hidden" name="gambar_lama" id="f_gl">
<label>Nama</label><input name="nama" id="f_nama" required>
<label>Kategori</label><select name="kategori_id" id="f_kat" required><?php foreach ($kats as $k): ?><option value="<?= $k['id'] ?>"><?= e($k['nama']) ?></option><?php endforeach; ?></select>
<div class="grid2"><div><label>Harga (Rp)</label><input type="number" min="0" name="harga" id="f_harga" required></div><div><label>Stok</label><input type="number" min="0" name="stok" id="f_stok" required></div></div>
<label>Foto Produk (opsional, ganti foto)</label><input type="file" name="gambar" accept="image/*">
<div class="inline"><button class="btn">Simpan</button><button type="button" class="btn ghost" data-close>Batal</button></div></form></div>
<script>
document.getElementById('btnAdd').onclick=()=>{mt.textContent='Tambah Produk';f_aksi.value='tambah';f_id.value='';f_gl.value='';['f_nama','f_harga','f_stok'].forEach(i=>document.getElementById(i).value='')};
document.querySelectorAll('.btnEdit').forEach(b=>b.addEventListener('click',()=>{const d=JSON.parse(b.dataset.json);mt.textContent='Edit Produk';f_aksi.value='ubah';f_id.value=d.id;f_gl.value=d.gambar;f_nama.value=d.nama;f_kat.value=d.kategori_id;f_harga.value=d.harga;f_stok.value=d.stok}));
</script>
<?php include 'footer.php'; ?>
