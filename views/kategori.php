<?php require '../config/init.php'; auth(['superadmin', 'owner']); $judul = 'Kategori';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check(); $a = $_POST['aksi']; $nama = trim($_POST['nama'] ?? '');
    try {
        if ($a === 'hapus') { $pdo->prepare('DELETE FROM kategori WHERE id=?')->execute([(int)$_POST['id']]); flash('Kategori dihapus.'); }
        elseif ($nama === '') flash('Nama wajib diisi.', 'err');
        elseif ($a === 'tambah') { $pdo->prepare('INSERT INTO kategori(nama) VALUES(?)')->execute([$nama]); flash('Kategori ditambah.'); }
        else { $pdo->prepare('UPDATE kategori SET nama=? WHERE id=?')->execute([$nama, (int)$_POST['id']]); flash('Kategori diubah.'); }
    } catch (PDOException $ex) { flash('Kategori masih dipakai produk, tidak bisa dihapus.', 'err'); }
    header('Location: kategori.php'); exit;
}
$rows = $pdo->query('SELECT k.*, COUNT(p.id) jml FROM kategori k LEFT JOIN produk p ON p.kategori_id=k.id GROUP BY k.id')->fetchAll();
include 'header.php'; ?>
<form method="post" class="card inline" data-validate><?= csrf_field() ?><input type="hidden" name="aksi" value="tambah"><input name="nama" placeholder="Nama kategori baru" required><button class="btn">+ Tambah</button></form>
<div class="card"><?php foreach ($rows as $i => $r): ?><form method="post" class="row" data-validate><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>">
<b><?= $i + 1 ?>.</b><input class="grow" name="nama" value="<?= e($r['nama']) ?>" required><span class="chip"><?= $r['jml'] ?> produk</span>
<button class="btn sm" name="aksi" value="ubah">Simpan</button><button class="btn sm danger" name="aksi" value="hapus" onclick="return confirm('Hapus kategori?')">Hapus</button></form><?php endforeach; ?></div>
<?php include 'footer.php'; ?>
