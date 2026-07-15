<?php
// Pada admin/ajax yang ada ini berguna untuk mengelola pesanan dengan cara melakukan update status, hapus pesanan, dan get detail pesanan.
// yang diambil dari admin/pesanan.php via jQuery AJAX

require_once __DIR__ . '/../../config.php';

header('Content-Type: application/json; charset=UTF-8');

// Proteksi session admin
if (empty($_SESSION['admin_id'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Akses ditolak.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

$action = $_POST['action'] ?? '';
$id     = (int) ($_POST['id'] ?? 0);
$db     = getDB();

switch ($action) {

    // Berikut dijelaskan proses Update Status Pesanan
    case 'update_status':
        $status = trim($_POST['status'] ?? '');
        $allowedStatus = ['Menunggu Konfirmasi', 'Diproses', 'Selesai', 'Dibatalkan'];

        if ($id <= 0 || !in_array($status, $allowedStatus)) {
            echo json_encode(['success' => false, 'message' => 'Data tidak valid.']);
            exit;
        }

        $stmt = $db->prepare("UPDATE pesanan SET status = :status WHERE id = :id");
        $stmt->execute([':status' => $status, ':id' => $id]);

        echo json_encode([
            'success' => true,
            'message' => 'Status pesanan berhasil diubah menjadi: ' . $status,
        ]);
        break;

    // proses menghapus pesanan
    case 'delete':
        if ($id <= 0) {
            echo json_encode(['success' => false, 'message' => 'ID tidak valid.']);
            exit;
        }

        // Di sini posisi ON DELETE CASCADE berperan penting karena 
        // data yang ada di detail_pesanan akan terhapus otomatis
        // tanpa perlu menghapus satu persatu data yang ada di detail_pesanan
        $stmt = $db->prepare("DELETE FROM pesanan WHERE id = :id");
        $stmt->execute([':id' => $id]);

        echo json_encode(['success' => true, 'message' => 'Pesanan berhasil dihapus.']);
        break;

    // Bagian ini untuk mengambil detail item pesanan
    case 'get_detail':
        if ($id <= 0) {
            echo json_encode(['success' => false, 'message' => 'ID tidak valid.']);
            exit;
        }

        $stmt = $db->prepare("
            SELECT nama_produk_snapshot, harga_satuan, qty, subtotal
            FROM detail_pesanan
            WHERE pesanan_id = :id
            ORDER BY id
        ");
        $stmt->execute([':id' => $id]);
        $items = $stmt->fetchAll();

        // Format harga untuk setiap item
        foreach ($items as &$item) {
            $item['harga_satuan_fmt'] = formatRupiah((float)$item['harga_satuan']);
            $item['subtotal_fmt']     = formatRupiah((float)$item['subtotal']);
        }
        unset($item);

        echo json_encode(['success' => true, 'items' => $items]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Action tidak dikenal.']);
        break;
}
