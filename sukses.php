<?php
// 
//   sukses.php — Halaman Sukses setelah Checkout
//   Menampilkan kode pesanan & ringkasan singkat.
//  
require_once __DIR__ . '/config.php';

$pageTitle = 'Pesanan Berhasil';

// Ambil kode pesanan dari URL
$kode = strtoupper(trim($_GET['kode'] ?? ''));

if (empty($kode)) {
    header('Location: ' . BASE_URL . 'index.php');
    exit;
}

// Ambil data pesanan dari database berdasarkan kode
$db   = getDB();
$stmt = $db->prepare("
    SELECT p.*, COUNT(dp.id) as jumlah_item
    FROM pesanan p
    LEFT JOIN detail_pesanan dp ON dp.pesanan_id = p.id
    WHERE p.kode_pesanan = :kode
    GROUP BY p.id, p.kode_pesanan, p.nama_pelanggan, p.no_wa, p.alamat_catatan,
             p.total_harga, p.status, p.created_at
");
$stmt->execute([':kode' => $kode]);
$pesanan = $stmt->fetch();

if (!$pesanan) {
    header('Location: ' . BASE_URL . 'index.php');
    exit;
}

include __DIR__ . '/includes/header.php';
?>

<section class="pk-section pk-section-gray" style="min-height:80vh;display:flex;align-items:center">
    <div class="container">
        <div class="pk-success-card pk-reveal">
            <!-- Ikon Sukses -->
            <div class="pk-success-icon">
                <i class="bi bi-check-lg"></i>
            </div>

            <h2 class="pk-font-outfit fw-800 mb-2" style="font-size:1.7rem">Pesanan Berhasil Dikirim!</h2>
            <p class="text-muted mb-4">
                Terima kasih, <strong><?= sanitize($pesanan['nama_pelanggan']) ?></strong>!<br>
                Tim kami akan segera menghubungi Anda via WhatsApp.
            </p>

            <!-- Kode Pesanan (highlight) -->
            <p class="text-muted mb-2" style="font-size:.85rem">Kode Pesanan Anda:</p>
            <div class="pk-kode-pesanan"><?= sanitize($pesanan['kode_pesanan']) ?></div>
            <p class="text-muted mt-2" style="font-size:.78rem">
                Simpan kode ini untuk melacak status pesanan Anda
            </p>

            <!-- Ringkasan -->
            <div style="background:var(--pk-gray-100);border-radius:var(--pk-radius-sm);padding:20px;text-align:left;margin:24px 0">
                <div class="pk-summary-row" style="border:none;padding:0;margin-bottom:8px">
                    <span class="text-muted">Total Pembayaran</span>
                    <span class="fw-800 pk-text-red" style="font-size:1.15rem">
                        <?= formatRupiah((float)$pesanan['total_harga']) ?>
                    </span>
                </div>
                <div class="pk-summary-row" style="border:none;padding:0;margin-bottom:8px">
                    <span class="text-muted">Jumlah Produk</span>
                    <span><?= (int)$pesanan['jumlah_item'] ?> item</span>
                </div>
                <div class="pk-summary-row" style="border:none;padding:0;margin-bottom:8px">
                    <span class="text-muted">Status</span>
                    <span class="pk-badge pk-badge-warning">
                        <i class="bi bi-clock"></i> <?= sanitize($pesanan['status']) ?>
                    </span>
                </div>
                <div class="pk-summary-row" style="border:none;padding:0">
                    <span class="text-muted">No. WhatsApp</span>
                    <span><?= sanitize($pesanan['no_wa']) ?></span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="<?= BASE_URL ?>lacak-pesanan.php?kode=<?= urlencode($pesanan['kode_pesanan']) ?>"
                   class="pk-btn-outline-red" style="font-size:.9rem;padding:10px 20px">
                    <i class="bi bi-search"></i> Lacak Pesanan
                </a>
                <a href="https://wa.me/<?= WHATSAPP_NUMBER ?>?text=<?= urlencode('Halo PrintKita, kode pesanan saya: ' . $pesanan['kode_pesanan']) ?>"
                   target="_blank" rel="noopener"
                   style="background:#25D366;color:white;border:none;border-radius:var(--pk-radius-sm);padding:10px 20px;font-size:.9rem;font-weight:700;display:inline-flex;align-items:center;gap:6px;text-decoration:none">
                    <i class="bi bi-whatsapp"></i> Hubungi via WA
                </a>
                <a href="<?= BASE_URL ?>katalog.php"
                   class="pk-btn-primary" style="font-size:.9rem;padding:10px 20px;width:auto">
                    <i class="bi bi-grid-3x3-gap"></i> Belanja Lagi
                </a>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
