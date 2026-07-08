<?php
/**
 * admin/produk.php — Kelola Produk (CRUD via AJAX Modal)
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

include __DIR__ . '/../includes/admin_header.php';
?>

<!-- Topbar -->
<div class="pk-admin-topbar">
    <h2 class="pk-admin-title"><i class="bi bi-box-seam me-2"></i>Kelola Produk</h2>
    <button class="pk-btn-primary" id="btnTambahProduk" style="width:auto;font-size:.88rem;padding:9px 18px">
        <i class="bi bi-plus-lg"></i> Tambah Produk Baru
    </button>
</div>

<!-- Tabel Produk -->
<div class="pk-admin-card">
    <div class="pk-admin-card-header">
        <h5>Daftar Produk (<?= count($produkList) ?> produk)</h5>
        <input type="text" id="searchProdukAdmin" class="pk-search-input" style="max-width:220px;padding:8px 14px"
               placeholder="Cari produk...">
    </div>
    <div style="overflow-x:auto">
        <?php if (empty($produkList)): ?>
        <div class="pk-empty-state py-4">
            <i class="bi bi-box-seam"></i>
            <p>Belum ada produk. Klik "Tambah Produk Baru" untuk memulai.</p>
        </div>
        <?php else: ?>
        <table class="pk-admin-table" id="tabelProduk">
            <thead>
                <tr>
                    <th style="width:40px">#</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th class="text-end">Harga</th>
                    <th>Satuan</th>
                    <th class="text-center">Status</th>
                    <th class="text-center" style="width:120px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produkList as $i => $p): ?>
                <tr id="produk-row-<?= $p['id'] ?>">
                    <td style="color:var(--pk-gray-400);font-size:.8rem"><?= $i + 1 ?></td>
                    <td>
                        <div style="font-weight:600;font-size:.9rem"><?= sanitize($p['nama_produk']) ?></div>
                        <?php if ($p['gambar']): ?>
                        <small style="color:var(--pk-gray-400)"><i class="bi bi-image me-1"></i>Ada gambar</small>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="pk-badge" style="background:var(--pk-red-pale);color:var(--pk-red);font-size:.75rem">
                            <?= sanitize($p['kategori']) ?>
                        </span>
                    </td>
                    <td class="text-end fw-700"><?= formatRupiah((float)$p['harga']) ?></td>
                    <td style="font-size:.82rem;color:var(--pk-gray-600)"><?= sanitize($p['satuan']) ?></td>
                    <td class="text-center">
                        <?php if ($p['stok_aktif']): ?>
                        <span class="pk-badge pk-badge-success"><i class="bi bi-check-circle"></i> Aktif</span>
                        <?php else: ?>
                        <span class="pk-badge pk-badge-danger"><i class="bi bi-x-circle"></i> Nonaktif</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <!-- Tombol Edit (isi data ke modal via jQuery) -->
                        <button class="btn btn-sm pk-btn-edit-produk"
                                style="background:var(--pk-info);color:white;border-radius:var(--pk-radius-sm);padding:5px 10px;margin-right:4px"
                                data-id="<?= $p['id'] ?>"
                                data-nama="<?= sanitize($p['nama_produk']) ?>"
                                data-kategori="<?= sanitize($p['kategori']) ?>"
                                data-deskripsi="<?= sanitize($p['deskripsi']) ?>"
                                data-harga="<?= $p['harga'] ?>"
                                data-satuan="<?= sanitize($p['satuan']) ?>"
                                data-stok="<?= $p['stok_aktif'] ? '1' : '0' ?>"
                                data-gambar="<?= sanitize($p['gambar'] ?? '') ?>"
                                title="Edit">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <!-- Tombol Hapus (konfirmasi → AJAX delete) -->
                        <button class="btn btn-sm pk-admin-delete-produk"
                                style="background:var(--pk-danger);color:white;border-radius:var(--pk-radius-sm);padding:5px 10px"
                                data-id="<?= $p['id'] ?>"
                                data-nama="<?= sanitize($p['nama_produk']) ?>"
                                title="Hapus">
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

<!-- ========== MODAL TAMBAH / EDIT PRODUK ========== -->
<div class="modal fade" id="modalProduk" tabindex="-1" aria-labelledby="modalProdukLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:var(--pk-radius);border:none;box-shadow:var(--pk-shadow-lg)">
            <div class="modal-header" style="background:var(--pk-gray-100);border-bottom:2px solid var(--pk-gray-200)">
                <h5 class="modal-title pk-font-outfit fw-700" id="modalProdukLabel">Tambah Produk Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <!-- Form disubmit via AJAX (jQuery) -->
            <form id="formProduk" enctype="multipart/form-data">
                <div class="modal-body">
                    <!-- Hidden: ID produk (kosong = tambah baru, berisi = edit) -->
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="id" id="produkId">

                    <div class="row g-3">
                        <!-- Nama Produk -->
                        <div class="col-12">
                            <label class="pk-form-label">Nama Produk <span style="color:var(--pk-red)">*</span></label>
                            <input type="text" name="nama_produk" id="produkNama"
                                   class="pk-form-control"
                                   placeholder="Contoh: Kartu Nama Standard Glossy"
                                   required maxlength="150">
                        </div>

                        <!-- Kategori -->
                        <div class="col-md-6">
                            <label class="pk-form-label">Kategori <span style="color:var(--pk-red)">*</span></label>
                            <select name="kategori" id="produkKategori" class="pk-form-control" required>
                                <option value="">— Pilih Kategori —</option>
                                <?php foreach ($kategoriOptions as $kat): ?>
                                <option value="<?= sanitize($kat) ?>"><?= sanitize($kat) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Satuan -->
                        <div class="col-md-6">
                            <label class="pk-form-label">Satuan <span style="color:var(--pk-red)">*</span></label>
                            <input type="text" name="satuan" id="produkSatuan"
                                   class="pk-form-control"
                                   placeholder="Contoh: pcs, per m², per lembar" required maxlength="20">
                        </div>

                        <!-- Harga -->
                        <div class="col-md-6">
                            <label class="pk-form-label">Harga (Rp) <span style="color:var(--pk-red)">*</span></label>
                            <input type="number" name="harga" id="produkHarga"
                                   class="pk-form-control"
                                   placeholder="Contoh: 45000" min="0" step="100" required>
                        </div>

                        <!-- Status Aktif -->
                        <div class="col-md-6">
                            <label class="pk-form-label">Status Produk</label>
                            <div style="padding:11px 14px;border:1.5px solid var(--pk-gray-200);border-radius:var(--pk-radius-sm);display:flex;align-items:center;gap:10px">
                                <input type="checkbox" name="stok_aktif" id="produkStok"
                                       value="1" checked
                                       style="width:18px;height:18px;accent-color:var(--pk-red)">
                                <label for="produkStok" style="margin:0;cursor:pointer;font-weight:500">
                                    Produk Aktif (tampil di katalog)
                                </label>
                            </div>
                        </div>

                        <!-- Deskripsi -->
                        <div class="col-12">
                            <label class="pk-form-label">Deskripsi Produk</label>
                            <textarea name="deskripsi" id="produkDeskripsi"
                                      class="pk-form-control" rows="4"
                                      placeholder="Tuliskan deskripsi lengkap produk..."></textarea>
                        </div>

                        <!-- Upload Gambar -->
                        <div class="col-12">
                            <label class="pk-form-label">Gambar Produk</label>
                            <input type="file" name="gambar" id="produkGambar"
                                   class="pk-form-control"
                                   accept="image/jpeg,image/png,image/webp">
                            <small style="color:var(--pk-gray-400);font-size:.78rem">
                                Format: JPG, PNG, WEBP. Maks 2MB. Kosongkan jika tidak ingin mengubah gambar.
                            </small>
                            <div class="mb-3 mt-2" style="display:none" id="gambarPreviewWrap">
                                <img id="gambarPreview" src="" alt="Preview"
                                     style="max-height:120px;border-radius:var(--pk-radius-sm);border:2px solid var(--pk-gray-200)">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer" style="background:var(--pk-gray-100)">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="pk-btn-primary" style="width:auto;padding:10px 24px">
                        <i class="bi bi-save"></i> Simpan Produk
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
    $('#tabelProduk tbody tr').each(function() {
        const text = $(this).text().toLowerCase();
        $(this).toggle(!kw || text.includes(kw));
    });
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
