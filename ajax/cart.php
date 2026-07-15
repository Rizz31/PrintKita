<?php
// 
//   ajax/cart.php — AJAX Endpoint untuk Keranjang Belanja
//   Actions: add | update | remove
//   Semua action mengembalikan JSON response.
//  
//   Keranjang disimpan di $_SESSION['cart'] dengan struktur:
//   $_SESSION['cart'][$produk_id] = [
//       'nama_produk' => string,
//       'harga'       => float,
//       'satuan'      => string,
//       'qty'         => int,
//       'subtotal'    => float,
//  
//  
require_once __DIR__ . '/../config.php';

// Header JSON — semua response adalah JSON
header('Content-Type: application/json; charset=UTF-8');

// Hanya izinkan POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

$action    = $_POST['action']    ?? '';
$produkId  = (int) ($_POST['produk_id'] ?? 0);
$qty       = (int) ($_POST['qty']       ?? 1);

// Inisialisasi keranjang jika belum ada
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// 
//  Hitung total item di keranjang (jumlah qty semua produk)
//  
function getCartCount(): int {
    $count = 0;
    foreach ($_SESSION['cart'] as $item) {
        $count += (int)$item['qty'];
    }
    return $count;
}

// 
//   Hitung total harga semua item di keranjang
//  
function getCartTotal(): float {
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += (float)$item['subtotal'];
    }
    return $total;
}

// ===== SWITCH ACTION =====
switch ($action) {

    // ---- TAMBAH PRODUK KE KERANJANG ----
    case 'add':
        if ($produkId <= 0) {
            echo json_encode(['success' => false, 'message' => 'ID produk tidak valid.']);
            exit;
        }

        // Cek apakah produk ada dan aktif di database
        $db   = getDB();
        $stmt = $db->prepare("SELECT id, nama_produk, harga, satuan FROM produk WHERE id = :id AND stok_aktif = TRUE");
        $stmt->execute([':id' => $produkId]);
        $produk = $stmt->fetch();

        if (!$produk) {
            echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan atau tidak aktif.']);
            exit;
        }

        // Jika sudah ada di keranjang, tambah qty-nya
        if (isset($_SESSION['cart'][$produkId])) {
            $_SESSION['cart'][$produkId]['qty']++;
            $_SESSION['cart'][$produkId]['subtotal'] = $_SESSION['cart'][$produkId]['qty'] * (float)$produk['harga'];
        } else {
            // Tambah sebagai item baru
            $_SESSION['cart'][$produkId] = [
                'nama_produk' => $produk['nama_produk'],
                'harga'       => (float) $produk['harga'],
                'satuan'      => $produk['satuan'],
                'qty'         => 1,
                'subtotal'    => (float) $produk['harga'],
            ];
        }

        echo json_encode([
            'success'    => true,
            'message'    => 'Produk berhasil ditambahkan ke keranjang.',
            'cart_count' => getCartCount(),
        ]);
        break;

    // ---- UPDATE QTY PRODUK ----
    case 'update':
        if ($produkId <= 0 || $qty < 1) {
            echo json_encode(['success' => false, 'message' => 'Data tidak valid.']);
            exit;
        }

        if (!isset($_SESSION['cart'][$produkId])) {
            echo json_encode(['success' => false, 'message' => 'Produk tidak ada di keranjang.']);
            exit;
        }

        // Update qty dan hitung ulang subtotal
        $_SESSION['cart'][$produkId]['qty']      = $qty;
        $_SESSION['cart'][$produkId]['subtotal'] = $_SESSION['cart'][$produkId]['harga'] * $qty;

        $subtotal = (float)$_SESSION['cart'][$produkId]['subtotal'];
        $total    = getCartTotal();

        echo json_encode([
            'success'      => true,
            'cart_count'   => getCartCount(),
            'subtotal_fmt' => formatRupiah($subtotal),
            'total_fmt'    => formatRupiah($total),
        ]);
        break;

    // ---- HAPUS PRODUK DARI KERANJANG ----
    case 'remove':
        if ($produkId <= 0 || !isset($_SESSION['cart'][$produkId])) {
            echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan di keranjang.']);
            exit;
        }

        unset($_SESSION['cart'][$produkId]);
        $total = getCartTotal();

        echo json_encode([
            'success'    => true,
            'message'    => 'Item berhasil dihapus dari keranjang.',
            'cart_count' => getCartCount(),
            'total_fmt'  => formatRupiah($total),
        ]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Action tidak dikenal: ' . htmlspecialchars($action)]);
        break;
}
