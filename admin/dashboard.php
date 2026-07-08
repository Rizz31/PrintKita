<?php
/**
 * admin/dashboard.php — Dashboard Ringkasan Admin
 * Menampilkan: total produk, total pesanan per status, dalam card dengan counter animation
 */
require_once __DIR__ . '/../config.php';

$pageTitle = 'Dashboard';

$db = getDB();

// Statistik produk
$totalProduk = (int) $db->query("SELECT COUNT(*) FROM produk WHERE stok_aktif = TRUE")->fetchColumn();
$totalProdukAll = (int) $db->query("SELECT COUNT(*) FROM produk")->fetchColumn();

// Statistik pesanan per status
$stmtStatus = $db->query("
    SELECT status, COUNT(*) as total
    FROM pesanan
    GROUP BY status
    ORDER BY status
");
$statusRows = $stmtStatus->fetchAll();
$statusMap  = [];
foreach ($statusRows as $row) {
    $statusMap[$row['status']] = (int) $row['total'];
}

$totalPesanan    = array_sum($statusMap);
$menunggu        = $statusMap['Menunggu Konfirmasi'] ?? 0;
$diproses        = $statusMap['Diproses'] ?? 0;
$selesai         = $statusMap['Selesai'] ?? 0;
$dibatalkan      = $statusMap['Dibatalkan'] ?? 0;

// Total pendapatan (dari pesanan yang selesai)
$totalPendapatan = (float) $db->query(
    "SELECT COALESCE(SUM(total_harga), 0) FROM pesanan WHERE status = 'Selesai'"
)->fetchColumn();

// 5 Pesanan terbaru
$stmtTerbaru = $db->query("
    SELECT * FROM pesanan ORDER BY created_at DESC LIMIT 5
");
$pesananTerbaru = $stmtTerbaru->fetchAll();

include __DIR__ . '/../includes/admin_header.php';
?>

<!-- Topbar -->
<div class="pk-admin-topbar">
    <div>
        <h2 class="pk-admin-title">Dashboard</h2>
        <p style="margin:0;font-size:.82rem;color:var(--pk-gray-400)">
            Selamat datang kembali, <strong><?= sanitize($adminUsername) ?></strong>!
            — <?= date('l, d F Y') ?>
        </p>
    </div>
    <a href="<?= BASE_URL ?>admin/pesanan.php" class="pk-btn-primary" style="width:auto;font-size:.85rem;padding:9px 18px">
        <i class="bi bi-receipt"></i> Lihat Pesanan
    </a>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <?php
    $stats = [
        ['label' => 'Produk Aktif',        'value' => $totalProduk,    'icon' => 'bi-box-seam',      'color' => 'var(--pk-red)'],
        ['label' => 'Total Pesanan',        'value' => $totalPesanan,   'icon' => 'bi-receipt',       'color' => 'var(--pk-info)'],
        ['label' => 'Menunggu Konfirmasi',  'value' => $menunggu,       'icon' => 'bi-clock',         'color' => 'var(--pk-warning)'],
        ['label' => 'Sedang Diproses',      'value' => $diproses,       'icon' => 'bi-gear',          'color' => 'var(--pk-info)'],
        ['label' => 'Pesanan Selesai',      'value' => $selesai,        'icon' => 'bi-check-circle',  'color' => 'var(--pk-success)'],
        ['label' => 'Dibatalkan',           'value' => $dibatalkan,     'icon' => 'bi-x-circle',      'color' => 'var(--pk-danger)'],
    ];
    ?>
    <?php foreach ($stats as $s): ?>
    <div class="col-sm-6 col-md-4 col-lg-2">
        <div class="pk-admin-stat" style="border-top-color:<?= $s['color'] ?>">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="pk-admin-stat-label"><?= $s['label'] ?></div>
                    <div class="pk-admin-stat-num pk-counter"
                         data-target="<?= $s['value'] ?>"
                         style="color:<?= $s['color'] ?>">0</div>
                </div>
                <div class="pk-admin-stat-icon" style="background:<?= $s['color'] ?>18;color:<?= $s['color'] ?>">
                    <i class="bi <?= $s['icon'] ?>"></i>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Pendapatan -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="pk-admin-card" style="border-top:4px solid var(--pk-success)">
            <div class="pk-admin-card-header">
                <h5 style="color:var(--pk-success)"><i class="bi bi-cash-stack me-2"></i>Total Pendapatan (Pesanan Selesai)</h5>
            </div>
            <div class="pk-admin-card-body">
                <div class="pk-font-outfit fw-800" style="font-size:2rem;color:var(--pk-success)">
                    <?= formatRupiah($totalPendapatan) ?>
                </div>
                <p class="text-muted mb-0" style="font-size:.82rem">Dari <?= $selesai ?> pesanan yang telah selesai</p>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-md-6">
        <div class="pk-admin-card">
            <div class="pk-admin-card-header">
                <h5><i class="bi bi-lightning me-2"></i>Aksi Cepat</h5>
            </div>
            <div class="pk-admin-card-body">
                <div class="d-flex gap-2 flex-wrap">
                    <a href="<?= BASE_URL ?>admin/produk.php" id="btnTambahProduk"
                       class="pk-btn-primary" style="width:auto;font-size:.85rem;padding:9px 16px">
                        <i class="bi bi-plus-circle"></i> Tambah Produk
                    </a>
                    <a href="<?= BASE_URL ?>admin/pesanan.php" class="pk-btn-outline-red" style="font-size:.85rem;padding:9px 16px">
                        <i class="bi bi-receipt"></i> Kelola Pesanan
                    </a>
                    <a href="<?= BASE_URL ?>katalog.php" target="_blank" class="btn btn-outline-secondary" style="font-size:.85rem;padding:9px 16px;border-radius:var(--pk-radius-sm)">
                        <i class="bi bi-eye"></i> Lihat Katalog
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pesanan Terbaru -->
<div class="pk-admin-card">
    <div class="pk-admin-card-header">
        <h5><i class="bi bi-clock-history me-2"></i>Pesanan Terbaru</h5>
        <a href="<?= BASE_URL ?>admin/pesanan.php" style="color:var(--pk-red);font-size:.85rem;font-weight:600">
            Lihat Semua <i class="bi bi-arrow-right"></i>
        </a>
    </div>
    <div style="overflow-x:auto">
        <?php if (empty($pesananTerbaru)): ?>
        <div class="pk-empty-state py-4">
            <i class="bi bi-inbox"></i>
            <p>Belum ada pesanan masuk.</p>
        </div>
        <?php else: ?>
        <table class="pk-admin-table">
            <thead>
                <tr>
                    <th>Kode Pesanan</th>
                    <th>Pelanggan</th>
                    <th>No. WA</th>
                    <th class="text-end">Total</th>
                    <th class="text-center">Status</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pesananTerbaru as $p):
                    $badgeClass = match($p['status']) {
                        'Menunggu Konfirmasi' => 'pk-badge-warning',
                        'Diproses'            => 'pk-badge-info',
                        'Selesai'             => 'pk-badge-success',
                        'Dibatalkan'          => 'pk-badge-danger',
                        default               => 'pk-badge-warning',
                    };
                ?>
                <tr>
                    <td>
                        <a href="<?= BASE_URL ?>admin/pesanan.php" style="color:var(--pk-red);font-weight:700;font-family:'Outfit',monospace;font-size:.85rem">
                            <?= sanitize($p['kode_pesanan']) ?>
                        </a>
                    </td>
                    <td><?= sanitize($p['nama_pelanggan']) ?></td>
                    <td><a href="https://wa.me/<?= sanitize($p['no_wa']) ?>" target="_blank" rel="noopener"><?= sanitize($p['no_wa']) ?></a></td>
                    <td class="text-end fw-700"><?= formatRupiah((float)$p['total_harga']) ?></td>
                    <td class="text-center">
                        <span class="pk-badge <?= $badgeClass ?>"><?= sanitize($p['status']) ?></span>
                    </td>
                    <td style="font-size:.8rem;color:var(--pk-gray-400)">
                        <?= date('d M Y H:i', strtotime($p['created_at'])) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
