<?php
// 
//  ajax/lacak.php — AJAX Endpoint untuk Lacak Pesanan
//  POST: kode_pesanan → cari di database → return data pesanan + detail item
//  
require_once __DIR__ . '/../config.php';

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

$kode = strtoupper(trim($_POST['kode_pesanan'] ?? ''));

if (empty($kode)) {
    echo json_encode(['success' => false, 'message' => 'Kode pesanan wajib diisi.']);
    exit;
}

$db = getDB();

// Cari pesanan berdasarkan kode unik
$stmt = $db->prepare("SELECT * FROM pesanan WHERE kode_pesanan = :kode");
$stmt->execute([':kode' => $kode]);
$pesanan = $stmt->fetch();

if (!$pesanan) {
    echo json_encode(['success' => false, 'message' => 'Pesanan tidak ditemukan.']);
    exit;
}

// Ambil detail item pesanan
$stmtDetail = $db->prepare("
    SELECT nama_produk_snapshot, harga_satuan, qty, subtotal
    FROM detail_pesanan
    WHERE pesanan_id = :id
    ORDER BY id
");
$stmtDetail->execute([':id' => $pesanan['id']]);
$items = $stmtDetail->fetchAll();

// Format setiap subtotal item
foreach ($items as &$item) {
    $item['subtotal_fmt'] = formatRupiah((float)$item['subtotal']);
}
unset($item);

echo json_encode([
    'success' => true,
    'data'    => [
        'kode_pesanan'    => $pesanan['kode_pesanan'],
        'nama_pelanggan'  => $pesanan['nama_pelanggan'],
        'status'          => $pesanan['status'],
        'total_harga'     => (float)$pesanan['total_harga'],
        'total_fmt'       => formatRupiah((float)$pesanan['total_harga']),
        'created_at'      => date('d M Y, H:i', strtotime($pesanan['created_at'])),
        'items'           => $items,
    ],
]);
