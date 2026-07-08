<?php
/**
 * admin/pesanan.php — Kelola Pesanan
 * - Tabel semua pesanan dengan status badge
 * - Detail item pesanan via modal
 * - Ubah status pesanan via dropdown AJAX (tanpa reload)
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

include __DIR__ . '/../includes/admin_header.php';
?>

<!-- Topbar -->
<div class="pk-admin-topbar">
    <h2 class="pk-admin-title"><i class="bi bi-receipt me-2"></i>Kelola Pesanan</h2>
    <div style="font-size:.85rem;color:var(--pk-gray-400)">
        Total: <strong><?= count($pesananList) ?></strong> pesanan
    </div>
</div>

<!-- Filter Status (client-side) -->
<div class="d-flex gap-2 mb-4 flex-wrap">
    <button class="pk-filter-tab active" data-filter="semua">Semua</button>
    <?php foreach ($statusOptions as $s): ?>
    <button class="pk-filter-tab" data-filter="<?= $s ?>"><?= $s ?></button>
    <?php endforeach; ?>
</div>

<!-- Tabel Pesanan -->
<div class="pk-admin-card">
    <div style="overflow-x:auto">
        <?php if (empty($pesananList)): ?>
        <div class="pk-empty-state py-4">
            <i class="bi bi-inbox"></i>
            <p>Belum ada pesanan masuk.</p>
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
                    <th class="text-center" style="width:90px">Aksi</th>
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
                ?>
                <tr id="pesanan-row-<?= $p['id'] ?>" data-status="<?= $p['status'] ?>">
                    <td>
                        <!-- Klik kode → buka modal detail -->
                        <a href="#" class="pk-btn-lihat-detail fw-700"
                           style="color:var(--pk-red);font-family:'Outfit',monospace;font-size:.88rem"
                           data-id="<?= $p['id'] ?>"
                           data-kode="<?= sanitize($p['kode_pesanan']) ?>"
                           data-nama="<?= sanitize($p['nama_pelanggan']) ?>"
                           data-wa="<?= sanitize($p['no_wa']) ?>"
                           data-alamat="<?= sanitize($p['alamat_catatan'] ?? '') ?>"
                           data-total="<?= formatRupiah((float)$p['total_harga']) ?>"
                           data-status="<?= sanitize($p['status']) ?>"
                           data-tanggal="<?= date('d M Y H:i', strtotime($p['created_at'])) ?>">
                            <?= sanitize($p['kode_pesanan']) ?>
                        </a>
                    </td>
                    <td><?= sanitize($p['nama_pelanggan']) ?></td>
                    <td>
                        <a href="https://wa.me/<?= sanitize($p['no_wa']) ?>"
                           target="_blank" rel="noopener"
                           style="color:var(--pk-success)">
                            <i class="bi bi-whatsapp"></i> <?= sanitize($p['no_wa']) ?>
                        </a>
                    </td>
                    <td class="text-center">
                        <span class="pk-badge" style="background:var(--pk-gray-100);color:var(--pk-gray-600)">
                            <?= (int)$p['jumlah_item'] ?> item
                        </span>
                    </td>
                    <td class="text-end fw-700"><?= formatRupiah((float)$p['total_harga']) ?></td>
                    <td>
                        <!-- Dropdown status — AJAX update saat berubah -->
                        <select class="pk-status-select pk-form-control"
                                style="font-size:.82rem;padding:6px 10px;border-radius:var(--pk-radius-sm)"
                                data-id="<?= $p['id'] ?>">
                            <?php foreach ($statusOptions as $s): ?>
                            <option value="<?= $s ?>" <?= $p['status'] === $s ? 'selected' : '' ?>>
                                <?= $s ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td style="font-size:.8rem;color:var(--pk-gray-400);white-space:nowrap">
                        <?= date('d M Y', strtotime($p['created_at'])) ?><br>
                        <span style="font-size:.75rem"><?= date('H:i', strtotime($p['created_at'])) ?> WIB</span>
                    </td>
                    <td class="text-center">
                        <!-- Tombol Detail -->
                        <button class="btn btn-sm pk-btn-lihat-detail me-1"
                                style="background:var(--pk-info);color:white;border-radius:var(--pk-radius-sm);padding:5px 9px"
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
                        <!-- Tombol Hapus -->
                        <button class="btn btn-sm pk-admin-delete-pesanan"
                                style="background:var(--pk-danger);color:white;border-radius:var(--pk-radius-sm);padding:5px 9px"
                                data-id="<?= $p['id'] ?>"
                                data-kode="<?= sanitize($p['kode_pesanan']) ?>"
                                title="Hapus Pesanan">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<!-- ========== MODAL DETAIL PESANAN ========== -->
<div class="modal fade" id="modalDetailPesanan" tabindex="-1" aria-labelledby="modalDetailLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius:var(--pk-radius);border:none">
            <div class="modal-header" style="background:var(--pk-gray-100);border-bottom:2px solid var(--pk-gray-200)">
                <h5 class="modal-title pk-font-outfit fw-700" id="modalDetailLabel">
                    <i class="bi bi-receipt me-2" style="color:var(--pk-red)"></i>
                    Detail Pesanan <span id="detailKode" style="color:var(--pk-red)"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body" id="modalDetailBody">
                <!-- Diisi oleh JavaScript -->
                <div class="text-center py-4">
                    <div class="spinner-border" style="color:var(--pk-red)" role="status"></div>
                    <p class="mt-2 text-muted">Memuat detail pesanan...</p>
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

    $('#tabelPesanan tbody tr').each(function() {
        const rowStatus = $(this).data('status');
        $(this).toggle(filter === 'semua' || rowStatus === filter);
    });
});

// ---- Buka modal detail pesanan ----
$(document).on('click', '.pk-btn-lihat-detail', function(e) {
    e.preventDefault();
    const data = $(this).data();
    const id   = data.id;

    $('#detailKode').text(data.kode);

    // Tampilkan loading spinner
    $('#modalDetailBody').html('<div class="text-center py-4"><div class="spinner-border" style="color:var(--pk-red)" role="status"></div><p class="mt-2 text-muted">Memuat...</p></div>');
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalDetailPesanan')).show();

    // AJAX: ambil detail item pesanan
    $.ajax({
        url: BASE_URL + 'admin/ajax/pesanan.php',
        method: 'POST',
        data: { action: 'get_detail', id: id },
        dataType: 'json',
        success: function(res) {
            if (res.success) {
                const items = res.items;
                let rows = items.map(item => `
                    <tr>
                        <td>${item.nama_produk_snapshot}</td>
                        <td class="text-center">${item.qty}</td>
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

                $('#modalDetailBody').html(`
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <label class="pk-form-label text-muted" style="font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px">Pelanggan</label>
                            <div class="fw-600">${data.nama}</div>
                        </div>
                        <div class="col-sm-6">
                            <label class="pk-form-label text-muted" style="font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px">No. WhatsApp</label>
                            <div><a href="https://wa.me/${data.wa}" target="_blank" style="color:var(--pk-success)"><i class="bi bi-whatsapp"></i> ${data.wa}</a></div>
                        </div>
                        <div class="col-sm-6">
                            <label class="pk-form-label text-muted" style="font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px">Status</label>
                            <div><span class="pk-badge ${badgeClass}">${data.status}</span></div>
                        </div>
                        <div class="col-sm-6">
                            <label class="pk-form-label text-muted" style="font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px">Tanggal Order</label>
                            <div>${data.tanggal}</div>
                        </div>
                        ${data.alamat ? `
                        <div class="col-12">
                            <label class="pk-form-label text-muted" style="font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px">Alamat / Catatan</label>
                            <div style="background:var(--pk-gray-100);border-radius:var(--pk-radius-sm);padding:12px;font-size:.875rem">${data.alamat}</div>
                        </div>
                        ` : ''}
                    </div>
                    <h6 class="fw-700 mb-3">Item Pesanan</h6>
                    <table class="table table-sm">
                        <thead style="background:var(--pk-gray-100)">
                            <tr>
                                <th>Produk</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Harga/Satuan</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>${rows}</tbody>
                        <tfoot>
                            <tr class="fw-800">
                                <td colspan="3">Total Pembayaran</td>
                                <td class="text-end pk-text-red" style="font-size:1.05rem">${data.total}</td>
                            </tr>
                        </tfoot>
                    </table>
                `);
            } else {
                $('#modalDetailBody').html(`<div class="alert alert-danger">Gagal memuat detail: ${res.message}</div>`);
            }
        },
        error: function() {
            $('#modalDetailBody').html('<div class="alert alert-danger">Terjadi kesalahan server.</div>');
        }
    });
});
</script>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
