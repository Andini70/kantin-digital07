<?php require '../config/init.php'; auth(['superadmin']); $judul = 'Kelola Pengguna (Superadmin)';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check(); $a = $_POST['aksi']; $id = (int)($_POST['id'] ?? 0);
    try {
        if ($a === 'hapus') { if ($id == $_SESSION['user']['id']) throw new Exception('Tidak bisa menghapus akun sendiri.'); $pdo->prepare('DELETE FROM users WHERE id=?')->execute([$id]); flash('User dihapus.'); }
        elseif ($a === 'role') { if ($id == $_SESSION['user']['id']) throw new Exception('Role akun sendiri tidak bisa diubah.'); $pdo->prepare('UPDATE users SET role=? WHERE id=?')->execute([in_array($_POST['role'], ['superadmin','owner','kasir']) ? $_POST['role'] : 'kasir', $id]); flash('Role diubah.'); }
        elseif ($a === 'reset') { if (strlen($_POST['password']) < 6) throw new Exception('Password minimal 6 karakter.'); $pdo->prepare('UPDATE users SET password=? WHERE id=?')->execute([password_hash($_POST['password'], PASSWORD_DEFAULT), $id]); flash('Password direset.'); }
        else {
            $un = strtolower(trim($_POST['username'])); if (trim($_POST['nama']) === '' || !preg_match('/^[a-z0-9_]{4,20}$/', $un) || strlen($_POST['password']) < 6) throw new Exception('Data user tidak valid.');
            $pdo->prepare('INSERT INTO users(nama,username,password,role) VALUES(?,?,?,?)')->execute([trim($_POST['nama']), $un, password_hash($_POST['password'], PASSWORD_DEFAULT), in_array($_POST['role'], ['superadmin','owner','kasir']) ? $_POST['role'] : 'kasir']); flash('User ditambah.');
        }
    } catch (PDOException $ex) { flash('Gagal: username sudah ada / user punya riwayat transaksi.', 'err'); } catch (Exception $ex) { flash($ex->getMessage(), 'err'); }
    header('Location: user.php'); exit;
}
$users = $pdo->query('SELECT * FROM users ORDER BY id')->fetchAll();
include 'header.php'; ?>
<form method="post" class="card inline" data-validate><?= csrf_field() ?><input type="hidden" name="aksi" value="tambah"><input name="nama" placeholder="Nama" required><input name="username" placeholder="username" required pattern="[a-zA-Z0-9_]{4,20}"><input type="password" name="password" placeholder="Password" minlength="6" required>
<select name="role"><option value="kasir">Kasir</option><option value="owner">Owner</option><option value="superadmin">Superadmin</option></select><button class="btn">+ Tambah User</button></form>
<div class="card"><?php foreach ($users as $x): ?><form method="post" class="row wrap" data-validate><?= csrf_field() ?><input type="hidden" name="id" value="<?= $x['id'] ?>">
<span class="grow"><b><?= e($x['nama']) ?></b> <small class="muted">@<?= e($x['username']) ?></small></span>
<select name="role"><?php foreach (['superadmin','owner','kasir'] as $r): ?><option <?= $x['role'] === $r ? 'selected' : '' ?>><?= $r ?></option><?php endforeach; ?></select><button class="btn sm" name="aksi" value="role">Ubah Role</button>
<input type="password" name="password" placeholder="Password baru" style="width:140px"><button class="btn sm ghost" name="aksi" value="reset" formnovalidate>Reset</button>
<button class="btn sm danger" name="aksi" value="hapus" formnovalidate onclick="return confirm('Hapus user?')">Hapus</button></form><?php endforeach; ?></div>
<?php include 'footer.php'; ?>
