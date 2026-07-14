<?php
/**
 * admin/pesanan.php — Kelola Pesanan
 * - Summary stat cards (total, menunggu, diproses, selesai, dibatalkan)
 * - Filter tabs dengan counter badge
 * - Search pesanan
 * - Tabel pesanan dengan status badge & dropdown AJAX
 * - Detail item pesanan via modal premium
 * - Hapus pesanan via AJAX dengan konfirmasi
 */
require_once __DIR__ . '/../config.php';

$pageTitle = 'Kelola Pesanan';

$db = getDB();

// Ambil semua pesanan + jumlah item (JOIN dengan detail_pesanan)
$stmt = $db->query("
    SELECT p.*,
           COUNT(dp.id) AS jumlah_item
    FROM pesanan p
    LEFT JOIN detail_pesanan dp ON dp.pesanan_id = p.id
    GROUP BY p.id, p.kode_pesanan, p.nama_pelanggan, p.no_wa,
             p.alamat_catatan, p.total_harga, p.status, p.created_at
    ORDER BY p.created_at DESC
");
$pesananList = $stmt->fetchAll();

$statusOptions = ['Menunggu Konfirmasi', 'Diproses', 'Selesai', 'Dibatalkan'];

// Hitung per status untuk summary cards
$statusCount = [];
foreach ($statusOptions as $s) $statusCount[$s] = 0;
foreach ($pesananList as $p) {
    if (isset($statusCount[$p['status']])) {
        $statusCount[$p['status']]++;
    }
}
$totalPesanan = count($pesananList);

// Total pendapatan (pesanan selesai)
$totalPendapatan = 0;
foreach ($pesananList as $p) {
    if ($p['status'] === 'Selesai') {
        $totalPendapatan += (float)$p['total_harga'];
    }
}

include __DIR__ . '/../includes/admin_header.php';
?>

<!-- Topbar -->
<div class="pk-admin-topbar">
    <div>
        <h2 class="pk-admin-title"><i class="bi bi-receipt me-2"></i>Kelola Pesanan</h2>
        <p class="pk-admin-subtitle">Kelola semua pesanan masuk dari pelanggan</p>
    </div>
    <div class="pk-admin-topbar-actions">
        <div class="pk-search-wrap pk-search-compact">
            <i class="bi bi-search"></i>
            <input type="text" id="searchPesanan" class="pk-search-input"
                   placeholder="Cari kode, nama, no WA..."
                   style="max-width:260px">
        </div>
    </div>
</div>

<!-- Summary Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl">
        <div class="pk-mini-stat" data-filter-target="semua">
            <div class="pk-mini-stat-icon" style="background:var(--pk-red)18;color:var(--pk-red)">
                <i class="bi bi-receipt"></i>
            </div>
            <div class="pk-mini-stat-info">
                <div class="pk-mini-stat-num"><?= $totalPesanan ?></div>
                <div class="pk-mini-stat-label">Total Pesanan</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <div class="pk-mini-stat" data-filter-target="Menunggu Konfirmasi">
            <div class="pk-mini-stat-icon" style="background:#FEF3C7;color:#D97706">
                <i class="bi bi-clock"></i>
            </div>
            <div class="pk-mini-stat-info">
                <div class="pk-mini-stat-num"><?= $statusCount['Menunggu Konfirmasi'] ?></div>
                <div class="pk-mini-stat-label">Menunggu</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <div class="pk-mini-stat" data-filter-target="Diproses">
            <div class="pk-mini-stat-icon" style="background:#DBEAFE;color:#2563EB">
                <i class="bi bi-gear"></i>
            </div>
            <div class="pk-mini-stat-info">
                <div class="pk-mini-stat-num"><?= $statusCount['Diproses'] ?></div>
                <div class="pk-mini-stat-label">Diproses</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <div class="pk-mini-stat" data-filter-target="Selesai">
            <div class="pk-mini-stat-icon" style="background:#D1FAE5;color:#059669">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="pk-mini-stat-info">
                <div class="pk-mini-stat-num"><?= $statusCount['Selesai'] ?></div>
                <div class="pk-mini-stat-label">Selesai</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <div class="pk-mini-stat" data-filter-target="Dibatalkan">
            <div class="pk-mini-stat-icon" style="background:#FEE2E2;color:#DC2626">
                <i class="bi bi-x-circle"></i>
            </div>
            <div class="pk-mini-stat-info">
                <div class="pk-mini-stat-num"><?= $statusCount['Dibatalkan'] ?></div>
                <div class="pk-mini-stat-label">Dibatalkan</div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Status Tabs -->
<div class="pk-filter-group mb-4">
    <div class="d-flex gap-2 flex-wrap align-items-center">
        <button class="pk-filter-tab active" data-filter="semua">
            <i class="bi bi-grid-3x3-gap-fill"></i> Semua
            <span class="pk-filter-count"><?= $totalPesanan ?></span>
        </button>
        <?php foreach ($statusOptions as $s):
            $countBadge = $statusCount[$s];
            $iconMap = [
                'Menunggu Konfirmasi' => 'bi-clock',
                'Diproses'            => 'bi-gear',
                'Selesai'             => 'bi-check-circle',
                'Dibatalkan'          => 'bi-x-circle',
            ];
        ?>
        <button class="pk-filter-tab" data-filter="<?= $s ?>">
            <i class="bi <?= $iconMap[$s] ?? 'bi-circle' ?>"></i> <?= $s ?>
            <?php if ($countBadge > 0): ?>
            <span class="pk-filter-count"><?= $countBadge ?></span>
            <?php endif; ?>
        </button>
        <?php endforeach; ?>
    </div>
</div>

<!-- Tabel Pesanan -->
<div class="pk-admin-card">
    <div class="pk-admin-card-header">
        <h5><i class="bi bi-table me-2"></i>Daftar Pesanan</h5>
        <span class="pk-table-info" id="tableInfo">
            Menampilkan <strong><?= count($pesananList) ?></strong> pesanan
        </span>
    </div>
    <div style="overflow-x:auto">
        <?php if (empty($pesananList)): ?>
        <div class="pk-empty-state py-5">
            <div class="pk-empty-icon">
                <i class="bi bi-inbox"></i>
            </div>
            <h5 class="fw-700 mt-3 mb-2">Belum Ada Pesanan</h5>
            <p>Pesanan dari pelanggan akan muncul di sini.</p>
        </div>
        <?php else: ?>
        <table class="pk-admin-table" id="tabelPesanan">
            <thead>
                <tr>
                    <th>Kode Pesanan</th>
                    <th>Pelanggan</th>
                    <th>No. WA</th>
                    <th class="text-center">Item</th>
                    <th class="text-end">Total</th>
                    <th style="min-width:180px">Status</th>
                    <th>Tanggal</th>
                    <th class="text-center" style="width:100px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pesananList as $p):
                    $badgeClass = match($p['status']) {
                        'Menunggu Konfirmasi' => 'pk-badge-warning',
                        'Diproses'            => 'pk-badge-info',
                        'Selesai'             => 'pk-badge-success',
                        'Dibatalkan'          => 'pk-badge-danger',
                        default               => 'pk-badge-warning',
                    };
                    $statusSelectClass = match($p['status']) {
                        'Menunggu Konfirmasi' => 'pk-select-warning',
                        'Diproses'            => 'pk-select-info',
                        'Selesai'             => 'pk-select-success',
                        'Dibatalkan'          => 'pk-select-danger',
                        default               => '',
                    };
                ?>
                <tr id="pesanan-row-<?= $p['id'] ?>" data-status="<?= $p['status'] ?>">
                    <td>
                        <a href="#" class="pk-btn-lihat-detail pk-kode-link"
                           data-id="<?= $p['id'] ?>"
                           data-kode="<?= sanitize($p['kode_pesanan']) ?>"
                           data-nama="<?= sanitize($p['nama_pelanggan']) ?>"
                           data-wa="<?= sanitize($p['no_wa']) ?>"
                           data-alamat="<?= sanitize($p['alamat_catatan'] ?? '') ?>"
                           data-total="<?= formatRupiah((float)$p['total_harga']) ?>"
                           data-status="<?= sanitize($p['status']) ?>"
                           data-tanggal="<?= date('d M Y H:i', strtotime($p['created_at'])) ?>">
                            <i class="bi bi-receipt me-1"></i><?= sanitize($p['kode_pesanan']) ?>
                        </a>
                    </td>
                    <td>
                        <div class="pk-cell-name">
                            <div class="pk-avatar-sm">
                                <?= strtoupper(substr($p['nama_pelanggan'], 0, 1)) ?>
                            </div>
                            <span><?= sanitize($p['nama_pelanggan']) ?></span>
                        </div>
                    </td>
                    <td>
                        <a href="https://wa.me/<?= sanitize($p['no_wa']) ?>"
                           target="_blank" rel="noopener"
                           class="pk-wa-link">
                            <i class="bi bi-whatsapp"></i> <?= sanitize($p['no_wa']) ?>
                        </a>
                    </td>
                    <td class="text-center">
                        <span class="pk-badge pk-badge-neutral">
                            <?= (int)$p['jumlah_item'] ?> item
                        </span>
                    </td>
                    <td class="text-end fw-700"><?= formatRupiah((float)$p['total_harga']) ?></td>
                    <td>
                        <select class="pk-status-select <?= $statusSelectClass ?>"
                                data-id="<?= $p['id'] ?>">
                            <?php foreach ($statusOptions as $s): ?>
                            <option value="<?= $s ?>" <?= $p['status'] === $s ? 'selected' : '' ?>>
                                <?= $s ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td>
                        <div class="pk-cell-date">
                            <span class="pk-date-main"><?= date('d M Y', strtotime($p['created_at'])) ?></span>
                            <span class="pk-date-time"><?= date('H:i', strtotime($p['created_at'])) ?> WIB</span>
                        </div>
                    </td>
                    <td class="text-center">
                        <div class="pk-action-group">
                            <button class="pk-action-btn pk-action-view pk-btn-lihat-detail"
                                    data-id="<?= $p['id'] ?>"
                                    data-kode="<?= sanitize($p['kode_pesanan']) ?>"
                                    data-nama="<?= sanitize($p['nama_pelanggan']) ?>"
                                    data-wa="<?= sanitize($p['no_wa']) ?>"
                                    data-alamat="<?= sanitize($p['alamat_catatan'] ?? '') ?>"
                                    data-total="<?= formatRupiah((float)$p['total_harga']) ?>"
                                    data-status="<?= sanitize($p['status']) ?>"
                                    data-tanggal="<?= date('d M Y H:i', strtotime($p['created_at'])) ?>"
                                    title="Lihat Detail">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="pk-action-btn pk-action-delete pk-admin-delete-pesanan"
                                    data-id="<?= $p['id'] ?>"
                                    data-kode="<?= sanitize($p['kode_pesanan']) ?>"
                                    title="Hapus Pesanan">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- No Results Message -->
        <div class="pk-empty-state py-4" id="noResultMsg" style="display:none">
            <i class="bi bi-search" style="font-size:2rem"></i>
            <p class="mt-2">Tidak ada pesanan yang cocok dengan pencarian.</p>
        </div>

        <?php endif; ?>
    </div>
</div>

<!-- ========== MODAL DETAIL PESANAN ========== -->
<div class="modal fade" id="modalDetailPesanan" tabindex="-1" aria-labelledby="modalDetailLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content pk-modal-premium">
            <div class="pk-modal-header-premium">
                <div class="pk-modal-header-left">
                    <div class="pk-modal-icon">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <div>
                        <h5 class="pk-modal-title" id="modalDetailLabel">Detail Pesanan</h5>
                        <span class="pk-modal-kode" id="detailKode"></span>
                    </div>
                </div>
                <button type="button" class="pk-modal-close" data-bs-dismiss="modal" aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div class="modal-body" id="modalDetailBody" style="padding:24px">
                <!-- Diisi oleh JavaScript -->
                <div class="text-center py-5">
                    <div class="spinner-border" style="color:var(--pk-red);width:2.5rem;height:2.5rem" role="status"></div>
                    <p class="mt-3 text-muted">Memuat detail pesanan...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// ---- Filter tabel berdasarkan status ----
$(document).on('click', '.pk-filter-tab[data-filter]', function() {
    $('.pk-filter-tab[data-filter]').removeClass('active');
    $(this).addClass('active');
    const filter = $(this).data('filter');

    let visibleCount = 0;
    $('#tabelPesanan tbody tr').each(function() {
        const rowStatus = $(this).data('status');
        const show = (filter === 'semua' || rowStatus === filter);
        $(this).toggle(show);
        if (show) visibleCount++;
    });

    // Update table info
    if (visibleCount === 0 && filter !== 'semua') {
        $('#noResultMsg').show();
    } else {
        $('#noResultMsg').hide();
    }
    updateTableInfo(visibleCount);
});

// ---- Klik mini stat card → filter ----
$(document).on('click', '.pk-mini-stat[data-filter-target]', function() {
    const filter = $(this).data('filter-target');
    const $tab = $(`.pk-filter-tab[data-filter="${filter}"]`);
    if ($tab.length) {
        $tab.click();
    }
});

// ---- Search pesanan ----
$('#searchPesanan').on('input', function() {
    const kw = $(this).val().toLowerCase().trim();
    const activeFilter = $('.pk-filter-tab.active').data('filter');

    let visibleCount = 0;
    $('#tabelPesanan tbody tr').each(function() {
        const rowStatus = $(this).data('status');
        const text = $(this).text().toLowerCase();
        const matchFilter = (activeFilter === 'semua' || rowStatus === activeFilter);
        const matchSearch = (!kw || text.includes(kw));
        const show = matchFilter && matchSearch;
        $(this).toggle(show);
        if (show) visibleCount++;
    });

    if (visibleCount === 0) {
        $('#noResultMsg').show();
    } else {
        $('#noResultMsg').hide();
    }
    updateTableInfo(visibleCount);
});

function updateTableInfo(count) {
    $('#tableInfo').html(`Menampilkan <strong>${count}</strong> pesanan`);
}

// ---- Buka modal detail pesanan ----
$(document).on('click', '.pk-btn-lihat-detail', function(e) {
    e.preventDefault();
    const data = $(this).data();
    const id   = data.id;

    $('#detailKode').text(data.kode);

    // Tampilkan loading spinner
    $('#modalDetailBody').html(`
        <div class="text-center py-5">
            <div class="spinner-border" style="color:var(--pk-red);width:2.5rem;height:2.5rem" role="status"></div>
            <p class="mt-3 text-muted">Memuat detail pesanan...</p>
        </div>
    `);
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalDetailPesanan')).show();

    // AJAX: ambil detail item pesanan
    $.ajax({
        url: window.BASE_URL + 'admin/ajax/pesanan.php',
        method: 'POST',
        data: { action: 'get_detail', id: id },
        dataType: 'json',
        success: function(res) {
            if (res.success) {
                const items = res.items;
                let rows = items.map(item => `
                    <tr>
                        <td>
                            <div class="fw-600">${item.nama_produk_snapshot}</div>
                        </td>
                        <td class="text-center">
                            <span class="pk-badge pk-badge-neutral">${item.qty}</span>
                        </td>
                        <td class="text-end">${item.harga_satuan_fmt}</td>
                        <td class="text-end fw-700">${item.subtotal_fmt}</td>
                    </tr>
                `).join('');

                const badgeClass = {
                    'Menunggu Konfirmasi': 'pk-badge-warning',
                    'Diproses': 'pk-badge-info',
                    'Selesai': 'pk-badge-success',
                    'Dibatalkan': 'pk-badge-danger',
                }[data.status] || 'pk-badge-warning';

                const statusIcon = {
                    'Menunggu Konfirmasi': 'bi-clock',
                    'Diproses': 'bi-gear',
                    'Selesai': 'bi-check-circle',
                    'Dibatalkan': 'bi-x-circle',
                }[data.status] || 'bi-clock';

                $('#modalDetailBody').html(`
                    <!-- Info Cards -->
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="pk-detail-card">
                                <div class="pk-detail-label"><i class="bi bi-person me-1"></i>Pelanggan</div>
                                <div class="pk-detail-value">${data.nama}</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="pk-detail-card">
                                <div class="pk-detail-label"><i class="bi bi-whatsapp me-1"></i>WhatsApp</div>
                                <div class="pk-detail-value">
                                    <a href="https://wa.me/${data.wa}" target="_blank" class="pk-wa-link">
                                        <i class="bi bi-whatsapp"></i> ${data.wa}
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="pk-detail-card">
                                <div class="pk-detail-label"><i class="bi bi-flag me-1"></i>Status</div>
                                <div class="pk-detail-value">
                                    <span class="pk-badge ${badgeClass}">
                                        <i class="bi ${statusIcon}"></i> ${data.status}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="pk-detail-card">
                                <div class="pk-detail-label"><i class="bi bi-calendar3 me-1"></i>Tanggal Order</div>
                                <div class="pk-detail-value">${data.tanggal}</div>
                            </div>
                        </div>
                        ${data.alamat ? `
                        <div class="col-12">
                            <div class="pk-detail-card">
                                <div class="pk-detail-label"><i class="bi bi-geo-alt me-1"></i>Alamat / Catatan</div>
                                <div class="pk-detail-value pk-detail-address">${data.alamat}</div>
                            </div>
                        </div>
                        ` : ''}
                    </div>

                    <!-- Items Table -->
                    <div class="pk-detail-section-title">
                        <i class="bi bi-bag me-2"></i>Item Pesanan
                    </div>
                    <div class="pk-detail-table-wrap">
                        <table class="pk-admin-table pk-detail-table">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Harga/Satuan</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>${rows}</tbody>
                        </table>
                    </div>

                    <!-- Total -->
                    <div class="pk-detail-total">
                        <span class="pk-detail-total-label">Total Pembayaran</span>
                        <span class="pk-detail-total-amount">${data.total}</span>
                    </div>
                `);
            } else {
                $('#modalDetailBody').html(`<div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i>Gagal memuat detail: ${res.message}</div>`);
            }
        },
        error: function() {
            $('#modalDetailBody').html('<div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i>Terjadi kesalahan server.</div>');
        }
    });
});

// ---- Update status select styling on change ----
$(document).on('change', '.pk-status-select', function() {
    const status = $(this).val();
    $(this).removeClass('pk-select-warning pk-select-info pk-select-success pk-select-danger');
    const classMap = {
        'Menunggu Konfirmasi': 'pk-select-warning',
        'Diproses': 'pk-select-info',
        'Selesai': 'pk-select-success',
        'Dibatalkan': 'pk-select-danger',
    };
    $(this).addClass(classMap[status] || '');

    // Update row data-status for filter compatibility
    $(this).closest('tr').attr('data-status', status).data('status', status);
});
</script>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
