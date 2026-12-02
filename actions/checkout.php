<?php
require '../config/init.php'; auth(['superadmin', 'owner', 'kasir']);
header('Content-Type: application/json');
$in = json_decode(file_get_contents('php://input'), true);
try {
    csrf_check($in['csrf'] ?? '');
    $items = $in['items'] ?? []; $dp = min(100, max(0, (int)($in['diskon'] ?? 0))); $bayar = (int)($in['bayar'] ?? 0);
    if (!$items) throw new Exception('Keranjang kosong.');
    $pdo->beginTransaction();
    $sub = 0; $rows = [];
    foreach ($items as $it) {
        $qty = (int)$it['qty']; if ($qty < 1) throw new Exception('Jumlah tidak valid.');
        $st = $pdo->prepare('SELECT * FROM produk WHERE id=? FOR UPDATE'); $st->execute([(int)$it['id']]); $p = $st->fetch();
        if (!$p) throw new Exception('Produk tidak ditemukan.');
        if ($p['stok'] < $qty) throw new Exception("Stok {$p['nama']} kurang (tersisa {$p['stok']}).");
        $sub += $p['harga'] * $qty; $rows[] = [$p, $qty];
    }
    $pot = intdiv($sub * $dp, 100); $total = $sub - $pot;
    if ($bayar < $total) throw new Exception('Uang bayar kurang dari total.');
    $kode = 'TRX' . date('ymdHis') . rand(10, 99);
    $pdo->prepare('INSERT INTO transaksi(kode,user_id,subtotal,diskon_persen,diskon,total,bayar,kembalian) VALUES(?,?,?,?,?,?,?,?)')
        ->execute([$kode, $_SESSION['user']['id'], $sub, $dp, $pot, $total, $bayar, $bayar - $total]);
    $tid = $pdo->lastInsertId();
    foreach ($rows as [$p, $qty]) {
        $pdo->prepare('INSERT INTO detail_transaksi(transaksi_id,produk_id,harga,qty,subtotal) VALUES(?,?,?,?,?)')->execute([$tid, $p['id'], $p['harga'], $qty, $p['harga'] * $qty]);
        $pdo->prepare('UPDATE produk SET stok=stok-? WHERE id=?')->execute([$qty, $p['id']]); // stok otomatis berkurang
    }
    $pdo->commit();
    echo json_encode(['ok' => true, 'id' => $tid]);
} catch (Exception $ex) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    echo json_encode(['ok' => false, 'msg' => $ex->getMessage()]);
}
