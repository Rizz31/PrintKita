<?php
/**
 * admin/produk.php — Kelola Produk (CRUD via AJAX Modal)
 * - Tampilan premium & modern
 * - Preview thumbnail gambar langsung di tabel
 * - Tambah produk: klik tombol → modal form → AJAX submit
 * - Edit produk: klik edit → modal terisi data → AJAX update
 * - Hapus produk: konfirmasi jQuery → AJAX delete
 */
require_once __DIR__ . '/../config.php';

$pageTitle = 'Kelola Produk';

$db = getDB();
// Ambil semua produk (termasuk yang nonaktif) untuk tampilan admin
$stmt = $db->query("SELECT * FROM produk ORDER BY kategori, nama_produk");
$produkList = $stmt->fetchAll();

$kategoriOptions = ['Kartu Nama','Banner & Spanduk','Stiker','Undangan','Dokumen & Fotocopy','Merchandise'];

// Hitung total produk aktif & nonaktif
$aktifCount = 0;
$nonaktifCount = 0;
foreach ($produkList as $p) {
    if ($p['stok_aktif']) {
        $aktifCount++;
    } else {
        $nonaktifCount++;
    }
}
$totalProduk = count($produkList);

include __DIR__ . '/../includes/admin_header.php';
?>

<!-- Topbar -->
<div class="pk-admin-topbar">
    <div>
        <h2 class="pk-admin-title"><i class="bi bi-box-seam me-2"></i>Kelola Produk</h2>
        <p class="pk-admin-subtitle">Tambah, ubah, dan hapus katalog produk percetakan</p>
    </div>
    <div class="pk-admin-topbar-actions">
        <div class="pk-search-wrap pk-search-compact me-2">
            <i class="bi bi-search"></i>
            <input type="text" id="searchProdukAdmin" class="pk-search-input"
                   placeholder="Cari produk..." style="max-width:220px">
        </div>
        <button class="pk-btn-primary" id="btnTambahProduk" style="width:auto;font-size:.88rem;padding:9px 18px">
            <i class="bi bi-plus-lg"></i> Tambah Produk
        </button>
    </div>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4">
        <div class="pk-mini-stat">
            <div class="pk-mini-stat-icon" style="background:var(--pk-info)18;color:var(--pk-info)">
                <i class="bi bi-boxes"></i>
            </div>
            <div class="pk-mini-stat-info">
                <div class="pk-mini-stat-num"><?= $totalProduk ?></div>
                <div class="pk-mini-stat-label">Total Produk</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="pk-mini-stat">
            <div class="pk-mini-stat-icon" style="background:#D1FAE5;color:#059669">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="pk-mini-stat-info">
                <div class="pk-mini-stat-num"><?= $aktifCount ?></div>
                <div class="pk-mini-stat-label">Aktif (Katalog)</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="pk-mini-stat">
            <div class="pk-mini-stat-icon" style="background:#FEE2E2;color:#DC2626">
                <i class="bi bi-eye-slash"></i>
            </div>
            <div class="pk-mini-stat-info">
                <div class="pk-mini-stat-num"><?= $nonaktifCount ?></div>
                <div class="pk-mini-stat-label">Nonaktif</div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Produk -->
<div class="pk-admin-card">
    <div class="pk-admin-card-header">
        <h5><i class="bi bi-list-ul me-2"></i>Daftar Katalog Produk</h5>
        <span class="pk-table-info" id="tableInfo">
            Menampilkan <strong><?= $totalProduk ?></strong> produk
        </span>
    </div>
    <div style="overflow-x:auto">
        <?php if (empty($produkList)): ?>
        <div class="pk-empty-state py-5">
            <div class="pk-empty-icon">
                <i class="bi bi-box-seam"></i>
            </div>
            <h5 class="fw-700 mt-3 mb-2">Katalog Masih Kosong</h5>
            <p>Klik tombol "Tambah Produk" di atas untuk menambahkan produk pertama Anda.</p>
        </div>
        <?php else: ?>
        <table class="pk-admin-table" id="tabelProduk">
            <thead>
                <tr>
                    <th style="width:60px" class="text-center">Gambar</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th class="text-end">Harga</th>
                    <th>Satuan</th>
                    <th class="text-center">Status</th>
                    <th class="text-center" style="width:100px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produkList as $p): ?>
                <tr id="produk-row-<?= $p['id'] ?>">
                    <td class="text-center">
                        <?php if ($p['gambar']): ?>
                            <img src="<?= BASE_URL ?><?= sanitize($p['gambar']) ?>" alt="Thumb" class="pk-table-thumb">
                        <?php else: ?>
                            <div class="pk-table-thumb-placeholder mx-auto">
                                <i class="bi bi-image"></i>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div style="font-weight:700;color:var(--pk-dark);font-size:.9rem">
                            <?= sanitize($p['nama_produk']) ?>
                        </div>
                        <?php if ($p['deskripsi']): ?>
                            <div class="text-muted text-truncate" style="max-width:300px;font-size:.78rem">
                                <?= sanitize(strip_tags($p['deskripsi'])) ?>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="pk-badge" style="background:var(--pk-red-pale);color:var(--pk-red)">
                            <?= sanitize($p['kategori']) ?>
                        </span>
                    </td>
                    <td class="text-end fw-800" style="color:var(--pk-red)"><?= formatRupiah((float)$p['harga']) ?></td>
                    <td style="font-size:.82rem;color:var(--pk-gray-600);font-weight:500"><?= sanitize($p['satuan']) ?></td>
                    <td class="text-center">
                        <?php if ($p['stok_aktif']): ?>
                        <span class="pk-badge pk-badge-success"><i class="bi bi-check-circle-fill"></i> Aktif</span>
                        <?php else: ?>
                        <span class="pk-badge pk-badge-danger"><i class="bi bi-x-circle-fill"></i> Nonaktif</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <div class="pk-action-group">
                            <button class="pk-action-btn pk-action-edit pk-btn-edit-produk"
                                    data-id="<?= $p['id'] ?>"
                                    data-nama="<?= sanitize($p['nama_produk']) ?>"
                                    data-kategori="<?= sanitize($p['kategori']) ?>"
                                    data-deskripsi="<?= sanitize($p['deskripsi']) ?>"
                                    data-harga="<?= $p['harga'] ?>"
                                    data-satuan="<?= sanitize($p['satuan']) ?>"
                                    data-stok="<?= $p['stok_aktif'] ? '1' : '0' ?>"
                                    data-gambar="<?= sanitize($p['gambar'] ?? '') ?>"
                                    title="Edit Produk">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="pk-action-btn pk-action-delete pk-admin-delete-produk"
                                    data-id="<?= $p['id'] ?>"
                                    data-nama="<?= sanitize($p['nama_produk']) ?>"
                                    title="Hapus Produk">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- No Results Message -->
        <div class="pk-empty-state py-4" id="noProductResultMsg" style="display:none">
            <i class="bi bi-search" style="font-size:2rem"></i>
            <p class="mt-2">Tidak ada produk yang cocok dengan pencarian.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- ========== MODAL TAMBAH / EDIT PRODUK (PREMIUM DESIGN) ========== -->
<div class="modal fade" id="modalProduk" tabindex="-1" aria-labelledby="modalProdukLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content pk-modal-premium">
            <div class="pk-modal-header-premium">
                <div class="pk-modal-header-left">
                    <div class="pk-modal-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div>
                        <h5 class="pk-modal-title" id="modalProdukLabel">Tambah Produk Baru</h5>
                        <span class="pk-modal-kode" style="background:rgba(255,255,255,0.15);color:white">Katalog</span>
                    </div>
                </div>
                <button type="button" class="pk-modal-close" data-bs-dismiss="modal" aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <!-- Form disubmit via AJAX (jQuery) -->
            <form id="formProduk" enctype="multipart/form-data">
                <div class="modal-body" style="padding:24px">
                    <!-- Hidden: ID produk (kosong = tambah baru, berisi = edit) -->
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="id" id="produkId">

                    <div class="row g-3">
                        <!-- Nama Produk -->
                        <div class="col-12">
                            <label class="pk-form-label">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" name="nama_produk" id="produkNama"
                                   class="pk-form-control"
                                   placeholder="Contoh: Kartu Nama Standard Glossy"
                                   required maxlength="150">
                        </div>

                        <!-- Kategori -->
                        <div class="col-md-6">
                            <label class="pk-form-label">Kategori <span class="text-danger">*</span></label>
                            <select name="kategori" id="produkKategori" class="pk-form-control" required>
                                <option value="">— Pilih Kategori —</option>
                                <?php foreach ($kategoriOptions as $kat): ?>
                                <option value="<?= sanitize($kat) ?>"><?= sanitize($kat) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Satuan -->
                        <div class="col-md-6">
                            <label class="pk-form-label">Satuan <span class="text-danger">*</span></label>
                            <input type="text" name="satuan" id="produkSatuan"
                                   class="pk-form-control"
                                   placeholder="Contoh: pcs, per m², per lembar" required maxlength="20">
                        </div>

                        <!-- Harga -->
                        <div class="col-md-6">
                            <label class="pk-form-label">Harga (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="harga" id="produkHarga"
                                   class="pk-form-control"
                                   placeholder="Contoh: 45000" min="0" step="100" required>
                        </div>

                        <!-- Status Aktif -->
                        <div class="col-md-6">
                            <label class="pk-form-label">Status Tampilan</label>
                            <div style="padding:10px 14px;border:1.5px solid var(--pk-gray-200);border-radius:var(--pk-radius-sm);display:flex;align-items:center;gap:10px;height:45px">
                                <input type="checkbox" name="stok_aktif" id="produkStok"
                                       value="1" checked
                                       style="width:18px;height:18px;accent-color:var(--pk-red);cursor:pointer">
                                <label for="produkStok" style="margin:0;cursor:pointer;font-weight:600;font-size:.85rem;color:var(--pk-gray-700)">
                                    Tampilkan di Katalog Pelanggan
                                </label>
                            </div>
                        </div>

                        <!-- Deskripsi -->
                        <div class="col-12">
                            <label class="pk-form-label">Deskripsi Produk</label>
                            <textarea name="deskripsi" id="produkDeskripsi"
                                      class="pk-form-control" rows="4"
                                      placeholder="Tuliskan detail spesifikasi produk, bahan, dan cara pemesanan..."></textarea>
                        </div>

                        <!-- Upload Gambar -->
                        <div class="col-12">
                            <label class="pk-form-label">Gambar Produk</label>
                            <input type="file" name="gambar" id="produkGambar"
                                   class="pk-form-control"
                                   accept="image/jpeg,image/png,image/webp">
                            <small style="color:var(--pk-gray-400);font-size:.78rem;display:block;margin-top:4px">
                                Format: JPG, PNG, WEBP. Maks 2MB. Kosongkan jika tidak ingin mengubah gambar.
                            </small>
                            <div class="mt-3 text-center" style="display:none" id="gambarPreviewWrap">
                                <div style="display:inline-block;position:relative">
                                    <img id="gambarPreview" src="" alt="Preview"
                                         style="max-height:140px;border-radius:var(--pk-radius-sm);border:2px solid var(--pk-gray-200);box-shadow:var(--pk-shadow)">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer" style="background:var(--pk-gray-100);border-top:1px solid var(--pk-gray-200);padding:16px 24px">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal" style="border-radius:var(--pk-radius-sm);font-weight:600;font-size:.88rem">Batal</button>
                    <button type="submit" class="pk-btn-primary" style="width:auto;padding:10px 24px;font-size:.88rem">
                        <i class="bi bi-save me-1"></i> Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Filter tabel produk admin secara lokal
$('#searchProdukAdmin').on('input', function() {
    const kw = $(this).val().toLowerCase().trim();
    let visibleCount = 0;
    
    $('#tabelProduk tbody tr').each(function() {
        const text = $(this).text().toLowerCase();
        const show = (!kw || text.includes(kw));
        $(this).toggle(show);
        if (show) visibleCount++;
    });

    if (visibleCount === 0) {
        $('#noProductResultMsg').show();
    } else {
        $('#noProductResultMsg').hide();
    }

    $('#tableInfo').html(`Menampilkan <strong>${visibleCount}</strong> produk`);
});

// Perbaikan: preview gambar menggunakan wrapper yang benar
$('#produkGambar').on('change', function() {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            $('#gambarPreview').attr('src', e.target.result);
            $('#gambarPreviewWrap').show();
        };
        reader.readAsDataURL(file);
    }
});
</script>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
