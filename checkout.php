<?php
/**
 * checkout.php — Halaman Checkout
 * Form nama, no WA, alamat/catatan + ringkasan pesanan.
 * Validasi form via jQuery (inline error).
 * POST → simpan ke tabel pesanan + detail_pesanan → hapus session cart → redirect sukses.
 */
require_once __DIR__ . '/config.php';

$pageTitle = 'Checkout';

// Redirect ke katalog jika keranjang kosong
if (empty($_SESSION['cart'])) {
    header('Location: ' . BASE_URL . 'katalog.php');
    exit;
}

$cart      = $_SESSION['cart'];
$totalHarga = 0;
foreach ($cart as $item) {
    $totalHarga += $item['subtotal'];
}

$errors = [];
$formData = ['nama' => '', 'wa' => '', 'alamat' => ''];

// ===== PROSES FORM SUBMIT =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Ambil & sanitasi input
    $nama   = trim($_POST['nama']   ?? '');
    $wa     = trim($_POST['wa']     ?? '');
    $alamat = trim($_POST['alamat'] ?? '');

    $formData = ['nama' => $nama, 'wa' => $wa, 'alamat' => $alamat];

    // Validasi server-side
    if (mb_strlen($nama) < 3) $errors['nama'] = 'Nama lengkap minimal 3 karakter.';
    if (!preg_match('/^[0-9+\-\s]{8,20}$/', $wa)) $errors['wa'] = 'Format nomor WhatsApp tidak valid.';

    if (empty($errors)) {
        $db = getDB();

        try {
            $db->beginTransaction();  // Mulai transaksi — agar pesanan & detail tersimpan bersama

            // 1. Generate kode pesanan unik
            $kodePesanan = generateKodePesanan();

            // 2. Insert ke tabel pesanan
            $stmt = $db->prepare("
                INSERT INTO pesanan (kode_pesanan, nama_pelanggan, no_wa, alamat_catatan, total_harga)
                VALUES (:kode, :nama, :wa, :alamat, :total)
            ");
            $stmt->execute([
                ':kode'   => $kodePesanan,
                ':nama'   => $nama,
                ':wa'     => $wa,
                ':alamat' => $alamat,
                ':total'  => $totalHarga,
            ]);

            // Ambil ID pesanan yang baru dibuat
            // Di PostgreSQL, lastInsertId() bisa dipakai dengan nama sequence, atau kita query langsung
            $pesananId = (int) $db->query("SELECT lastval()")->fetchColumn();

            // 3. Insert setiap item ke tabel detail_pesanan
            $stmtDetail = $db->prepare("
                INSERT INTO detail_pesanan (pesanan_id, produk_id, nama_produk_snapshot, harga_satuan, qty, subtotal)
                VALUES (:pid, :produk_id, :nama_snap, :harga, :qty, :subtotal)
            ");

            foreach ($cart as $produkId => $item) {
                $stmtDetail->execute([
                    ':pid'       => $pesananId,
                    ':produk_id' => $produkId,
                    ':nama_snap' => $item['nama_produk'],
                    ':harga'     => $item['harga'],
                    ':qty'       => $item['qty'],
                    ':subtotal'  => $item['subtotal'],
                ]);
            }

            $db->commit();  // Simpan semua perubahan

            // 4. Kosongkan keranjang dari session
            unset($_SESSION['cart']);

            // 5. Redirect ke halaman sukses dengan kode pesanan
            header('Location: ' . BASE_URL . 'sukses.php?kode=' . urlencode($kodePesanan));
            exit;

        } catch (PDOException $e) {
            $db->rollBack(); // Batalkan semua perubahan jika ada error
            $errors['db'] = 'Terjadi kesalahan sistem. Silakan coba lagi. (' . $e->getMessage() . ')';
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<!-- Page Header -->
<div class="pk-page-header">
    <div class="container">
        <h1><i class="bi bi-bag-check me-2"></i>Checkout</h1>
        <div class="pk-breadcrumb">
            <a href="<?= BASE_URL ?>index.php">Beranda</a>
            <span><i class="bi bi-chevron-right" style="font-size:.7rem"></i></span>
            <a href="<?= BASE_URL ?>keranjang.php">Keranjang</a>
            <span><i class="bi bi-chevron-right" style="font-size:.7rem"></i></span>
            <span class="active">Checkout</span>
        </div>
    </div>
</div>

<section class="pk-section pk-section-gray">
    <div class="container">

        <?php if (!empty($errors['db'])): ?>
        <div class="alert alert-danger mb-4">
            <i class="bi bi-exclamation-triangle me-2"></i><?= sanitize($errors['db']) ?>
        </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Form Checkout -->
            <div class="col-lg-7">
                <div class="pk-admin-card">
                    <div class="pk-admin-card-header">
                        <h5><i class="bi bi-person-fill me-2"></i>Data Pemesan</h5>
                    </div>
                    <div class="pk-admin-card-body">
                        <!-- Form divalidasi jQuery, lalu di-submit normal ke server -->
                        <form id="checkoutForm" method="POST" action="<?= BASE_URL ?>checkout.php" novalidate>

                            <!-- Nama -->
                            <div class="mb-4">
                                <label for="checkoutNama" class="pk-form-label">
                                    Nama Lengkap <span style="color:var(--pk-red)">*</span>
                                </label>
                                <input type="text" id="checkoutNama" name="nama"
                                       class="pk-form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                                       value="<?= sanitize($formData['nama']) ?>"
                                       placeholder="Masukkan nama lengkap Anda"
                                       autocomplete="name">
                                <div class="pk-field-error <?= isset($errors['nama']) ? 'show' : '' ?>" id="errNama">
                                    <?= $errors['nama'] ?? '' ?>
                                </div>
                            </div>

                            <!-- No WA -->
                            <div class="mb-4">
                                <label for="checkoutWa" class="pk-form-label">
                                    Nomor WhatsApp <span style="color:var(--pk-red)">*</span>
                                </label>
                                <div style="position:relative">
                                    <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--pk-gray-400);font-size:.9rem">
                                        <i class="bi bi-whatsapp" style="color:#25D366"></i>
                                    </span>
                                    <input type="tel" id="checkoutWa" name="wa"
                                           class="pk-form-control <?= isset($errors['wa']) ? 'is-invalid' : '' ?>"
                                           style="padding-left:38px"
                                           value="<?= sanitize($formData['wa']) ?>"
                                           placeholder="Contoh: 081234567890"
                                           autocomplete="tel">
                                </div>
                                <div class="pk-field-error <?= isset($errors['wa']) ? 'show' : '' ?>" id="errWa">
                                    <?= $errors['wa'] ?? '' ?>
                                </div>
                                <small style="color:var(--pk-gray-400);font-size:.78rem">
                                    Kami akan menghubungi Anda di nomor ini untuk konfirmasi pesanan.
                                </small>
                            </div>

                            <!-- Alamat / Catatan -->
                            <div class="mb-4">
                                <label for="checkoutAlamat" class="pk-form-label">
                                    Alamat Pengiriman / Catatan Tambahan
                                </label>
                                <textarea id="checkoutAlamat" name="alamat"
                                          class="pk-form-control"
                                          rows="4"
                                          placeholder="Masukkan alamat lengkap atau catatan khusus untuk pesanan Anda..."><?= sanitize($formData['alamat']) ?></textarea>
                                <small style="color:var(--pk-gray-400);font-size:.78rem">
                                    Opsional. Bisa diisi detail alamat, permintaan khusus, atau catatan desain.
                                </small>
                            </div>

                            <button type="submit" class="pk-btn-primary" id="btnCheckout">
                                <i class="bi bi-bag-check-fill"></i>
                                Konfirmasi Pesanan — <?= formatRupiah($totalHarga) ?>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Ringkasan Pesanan -->
            <div class="col-lg-5">
                <div class="pk-order-summary">
                    <div class="pk-order-summary-title">
                        <i class="bi bi-receipt me-2" style="color:var(--pk-red)"></i>Ringkasan Pesanan
                    </div>

                    <?php foreach ($cart as $item): ?>
                    <div class="pk-summary-row">
                        <span style="font-size:.85rem;flex:1;margin-right:8px">
                            <?= sanitize($item['nama_produk']) ?>
                            <span style="color:var(--pk-gray-400)"> ×<?= (int)$item['qty'] ?></span>
                        </span>
                        <span style="font-size:.85rem;font-weight:600;white-space:nowrap">
                            <?= formatRupiah((float)$item['subtotal']) ?>
                        </span>
                    </div>
                    <?php endforeach; ?>

                    <div class="pk-summary-row total">
                        <span>Total Pembayaran</span>
                        <span id="cartTotal"><?= formatRupiah($totalHarga) ?></span>
                    </div>

                    <!-- Info pembayaran -->
                    <div style="background:var(--pk-red-pale);border-radius:var(--pk-radius-sm);padding:14px;margin-top:16px;border-left:4px solid var(--pk-red)">
                        <p style="font-size:.82rem;color:var(--pk-gray-700);margin:0;line-height:1.65">
                            <i class="bi bi-info-circle me-1" style="color:var(--pk-red)"></i>
                            Setelah pesanan dikonfirmasi, tim kami akan menghubungi Anda via
                            <strong>WhatsApp</strong> untuk konfirmasi desain dan detail pembayaran.
                        </p>
                    </div>

                    <div class="mt-3 text-center">
                        <a href="<?= BASE_URL ?>keranjang.php" style="color:var(--pk-gray-400);font-size:.82rem">
                            <i class="bi bi-arrow-left me-1"></i>Kembali ke keranjang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
