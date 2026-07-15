<?php
// 
//   keranjang.php — Halaman Keranjang Belanja
//   Menampilkan isi keranjang (session), ubah qty (+/-) via jQuery AJAX,
//   hapus item via AJAX + konfirmasi, hitung total otomatis
//  
require_once __DIR__ . '/config.php';

$pageTitle = 'Keranjang Belanja';

// Ambil data keranjang dari session
$cart = $_SESSION['cart'] ?? [];

// Hitung total keseluruhan
$totalHarga = 0;
foreach ($cart as $item) {
    $totalHarga += $item['subtotal'];
}

include __DIR__ . '/includes/header.php';
?>

<!-- Page Header -->
<div class="pk-page-header">
    <div class="container">
        <h1><i class="bi bi-cart3 me-2"></i>Keranjang Belanja</h1>
        <div class="pk-breadcrumb">
            <a href="<?= BASE_URL ?>index.php">Beranda</a>
            <span><i class="bi bi-chevron-right" style="font-size:.7rem"></i></span>
            <a href="<?= BASE_URL ?>katalog.php">Katalog</a>
            <span><i class="bi bi-chevron-right" style="font-size:.7rem"></i></span>
            <span class="active">Keranjang</span>
        </div>
    </div>
</div>

<section class="pk-section pk-section-gray">
    <div class="container">
        <?php if (empty($cart)): ?>
        <!-- === KERANJANG KOSONG === -->
        <div id="cartEmpty">
            <div class="pk-empty-state py-5">
                <i class="bi bi-cart-x" style="color:var(--pk-red)"></i>
                <h4 class="fw-700 mb-2">Keranjang Anda Kosong</h4>
                <p class="text-muted mb-4">Belum ada produk yang ditambahkan.<br>Yuk mulai belanja sekarang!</p>
                <a href="<?= BASE_URL ?>katalog.php" class="pk-btn-primary" style="width:auto;display:inline-flex">
                    <i class="bi bi-grid-3x3-gap"></i> Lihat Katalog
                </a>
            </div>
        </div>
        <div id="cartTableWrap" style="display:none">
        <?php else: ?>
        <div id="cartEmpty" style="display:none">
            <div class="pk-empty-state py-5">
                <i class="bi bi-cart-x" style="color:var(--pk-red)"></i>
                <h4>Keranjang Anda Kosong</h4>
                <p class="text-muted mb-4">Belum ada produk yang ditambahkan.</p>
                <a href="<?= BASE_URL ?>katalog.php" class="pk-btn-primary" style="width:auto;display:inline-flex">
                    <i class="bi bi-grid-3x3-gap"></i> Lihat Katalog
                </a>
            </div>
        </div>
        <div id="cartTableWrap">
        <?php endif; ?>

            <div class="row g-4">
                <!-- Tabel Keranjang -->
                <div class="col-lg-8">
                    <div class="pk-admin-card">
                        <div class="pk-admin-card-header">
                            <h5><i class="bi bi-list-ul me-2"></i>Item Pesanan
                                <span class="badge" style="background:var(--pk-red);font-size:.75rem;margin-left:6px" id="cartBadgeInline">
                                    <?= array_sum(array_column($cart, 'qty')) ?> item
                                </span>
                            </h5>
                        </div>
                        <div style="overflow-x:auto">
                            <table class="pk-admin-table" style="min-width:520px">
                                <thead>
                                    <tr>
                                        <th style="width:40%">Produk</th>
                                        <th class="text-center">Harga Satuan</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-end">Subtotal</th>
                                        <th class="text-center">Hapus</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cart as $produkId => $item): ?>
                                    <tr data-cart-row="<?= (int)$produkId ?>">
                                        <td>
                                            <div class="pk-cart-nama fw-600" style="font-size:.9rem">
                                                <?= sanitize($item['nama_produk']) ?>
                                            </div>
                                            <small class="text-muted">
                                                <?= formatRupiah((float)$item['harga']) ?> / <?= sanitize($item['satuan']) ?>
                                            </small>
                                        </td>
                                        <td class="text-center fw-600">
                                            <?= formatRupiah((float)$item['harga']) ?>
                                        </td>
                                        <td class="text-center">
                                            <!-- Kontrol Qty +/- (jQuery) -->
                                            <div class="pk-qty-control d-inline-flex">
                                                <button class="pk-qty-btn pk-qty-minus"
                                                        type="button"
                                                        aria-label="Kurangi jumlah">−</button>
                                                <input class="pk-qty-input"
                                                       type="number"
                                                       value="<?= (int)$item['qty'] ?>"
                                                       min="1" max="9999"
                                                       aria-label="Jumlah">
                                                <button class="pk-qty-btn pk-qty-plus"
                                                        type="button"
                                                        aria-label="Tambah jumlah">+</button>
                                            </div>
                                        </td>
                                        <td class="text-end fw-700 pk-text-red pk-item-subtotal">
                                            <?= formatRupiah((float)$item['subtotal']) ?>
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-sm pk-btn-hapus-cart"
                                                    style="color:var(--pk-danger);border:1px solid #fee2e2;background:#fff5f5;border-radius:var(--pk-radius-sm);padding:5px 10px"
                                                    aria-label="Hapus item">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div style="padding:16px 20px;display:flex;gap:12px;flex-wrap:wrap">
                            <a href="<?= BASE_URL ?>katalog.php" class="pk-btn-outline-red" style="font-size:.85rem;padding:9px 18px">
                                <i class="bi bi-arrow-left"></i> Lanjut Belanja
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Ringkasan Order -->
                <div class="col-lg-4">
                    <div class="pk-order-summary">
                        <div class="pk-order-summary-title">
                            <i class="bi bi-receipt me-2" style="color:var(--pk-red)"></i>Ringkasan
                        </div>

                        <?php foreach ($cart as $item): ?>
                        <div class="pk-summary-row">
                            <span style="font-size:.83rem;max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                                <?= sanitize($item['nama_produk']) ?> ×<?= (int)$item['qty'] ?>
                            </span>
                            <span style="font-size:.83rem;font-weight:600">
                                <?= formatRupiah((float)$item['subtotal']) ?>
                            </span>
                        </div>
                        <?php endforeach; ?>

                        <div class="pk-summary-row total">
                            <span>Total Pembayaran</span>
                            <span id="cartTotal"><?= formatRupiah($totalHarga) ?></span>
                        </div>

                        <a href="<?= BASE_URL ?>checkout.php" class="pk-btn-primary mt-4"
                           style="font-size:.95rem">
                            <i class="bi bi-bag-check"></i> Lanjut ke Checkout
                        </a>

                        <div class="mt-3 text-center" style="font-size:.78rem;color:var(--pk-gray-400)">
                            <i class="bi bi-lock-fill me-1" style="color:var(--pk-success)"></i>
                            Pesanan aman & terenkripsi
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /#cartTableWrap -->
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
