<?php
// 
//  katalog.php — Halaman Katalog Produk
//  Fitur: grid semua produk, filter kategori + search box (jQuery live filter),
//  tambah ke keranjang via AJAX
//  
require_once __DIR__ . '/config.php';

$pageTitle = 'Katalog Produk';

// Ambil SEMUA produk aktif dari database (filter dilakukan di sisi client via jQuery)
$db   = getDB();
$stmt = $db->query("SELECT * FROM produk WHERE stok_aktif = TRUE ORDER BY kategori, nama_produk");
$semuaProduk = $stmt->fetchAll();

// Ambil daftar kategori unik untuk tab filter
$stmtKat = $db->query("SELECT DISTINCT kategori FROM produk WHERE stok_aktif = TRUE ORDER BY kategori");
$kategoriList = $stmtKat->fetchAll(PDO::FETCH_COLUMN);

include __DIR__ . '/includes/header.php';
?>

<!-- Page Header -->
<div class="pk-page-header">
    <div class="container">
        <h1><i class="bi bi-grid-3x3-gap me-2"></i>Katalog Produk</h1>
        <div class="pk-breadcrumb">
            <a href="<?= BASE_URL ?>index.php">Beranda</a>
            <span><i class="bi bi-chevron-right" style="font-size:.7rem"></i></span>
            <span class="active">Katalog</span>
        </div>
    </div>
</div>

<div class="pk-section pk-section-gray">
    <div class="container">

        <!-- Filter & Search Bar -->
        <div class="row g-3 mb-5">
            <div class="col-12">
                <!-- Tabs Kategori -->
                <ul class="pk-filter-tabs mb-3">
                    <li class="pk-filter-tab active" data-kategori="semua">
                        <i class="bi bi-grid me-1"></i>Semua Produk
                    </li>
                    <?php foreach ($kategoriList as $kat): ?>
                    <li class="pk-filter-tab" data-kategori="<?= sanitize($kat) ?>">
                        <?= sanitize($kat) ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="col-12 col-md-5 mx-auto">
                <!-- Search Box (live filter jQuery) -->
                <div class="pk-search-wrap">
                    <i class="bi bi-search"></i>
                    <input type="text" id="searchInput" class="pk-search-input"
                           placeholder="Cari nama produk..."
                           autocomplete="off">
                </div>
            </div>
        </div>

        <!-- Grid Produk -->
        <div class="row g-3" id="produkGrid">
            <?php if (empty($semuaProduk)): ?>
            <div class="col-12">
                <div class="pk-empty-state">
                    <i class="bi bi-box-seam"></i>
                    <p>Belum ada produk tersedia saat ini.</p>
                    <a href="<?= BASE_URL ?>index.php" class="pk-btn-outline-red">Kembali ke Beranda</a>
                </div>
            </div>
            <?php else: ?>
                <?php foreach ($semuaProduk as $p): ?>
                <!-- data-kategori & data-nama digunakan oleh jQuery filter -->
                <div class="col-sm-6 col-md-4 col-lg-3 pk-produk-item"
                     data-kategori="<?= sanitize($p['kategori']) ?>"
                     data-nama="<?= sanitize($p['nama_produk']) ?>"
                     data-desc="<?= sanitize($p['deskripsi']) ?>">
                    <div class="pk-card h-100">
                        <!-- Gambar Produk -->
                        <div class="pk-card-img">
                            <?php if ($p['gambar']): ?>
                                <img src="<?= BASE_URL ?><?= sanitize($p['gambar']) ?>"
                                     alt="<?= sanitize($p['nama_produk']) ?>"
                                     loading="lazy">
                            <?php else: ?>
                                <div class="pk-card-img-placeholder">
                                    <i class="bi bi-image"></i>
                                    <span><?= sanitize($p['kategori']) ?></span>
                                </div>
                            <?php endif; ?>
                            <span class="pk-card-category"><?= sanitize($p['kategori']) ?></span>
                        </div>

                        <!-- Body -->
                        <div class="pk-card-body">
                            <div class="pk-card-title"><?= sanitize($p['nama_produk']) ?></div>
                            <p class="pk-card-desc"><?= sanitize($p['deskripsi']) ?></p>
                        </div>

                        <!-- Footer Card: Harga & Tombol -->
                        <div class="pk-card-footer">
                            <div>
                                <div class="pk-price"><?= formatRupiah((float)$p['harga']) ?></div>
                                <div class="pk-price-satuan">/ <?= sanitize($p['satuan']) ?></div>
                            </div>
                            <button class="pk-btn-cart-add"
                                    data-id="<?= (int)$p['id'] ?>"
                                    data-nama="<?= sanitize($p['nama_produk']) ?>">
                                <i class="bi bi-cart-plus"></i>
                                <span class="d-none d-md-inline">Tambah</span>
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Pesan saat tidak ada hasil filter -->
        <div id="noProductMsg" class="pk-empty-state" style="display:none">
            <i class="bi bi-search"></i>
            <p>Tidak ada produk yang cocok dengan pencarian Anda.</p>
        </div>

    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
