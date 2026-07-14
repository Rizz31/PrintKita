<?php
/**
 * index.php — Halaman Beranda PrintKita
 * Menampilkan: hero, kategori, fitur unggulan, cara order, footer
 */
require_once __DIR__ . '/config.php';

$pageTitle = 'Beranda';

// Ambil jumlah produk per kategori untuk ditampilkan di kartu kategori
$db = getDB();
$stmt = $db->query("SELECT kategori, COUNT(*) as total FROM produk WHERE stok_aktif = TRUE GROUP BY kategori ORDER BY kategori");
$kategoriStats = $stmt->fetchAll();
$katMap = [];
foreach ($kategoriStats as $row) {
    $katMap[$row['kategori']] = $row['total'];
}

// Ambil 6 produk terbaru/unggulan untuk preview
$stmt2 = $db->query("SELECT * FROM produk WHERE stok_aktif = TRUE ORDER BY created_at DESC LIMIT 6");
$produkUnggulan = $stmt2->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<!-- ========== HERO ========== -->
<section class="pk-hero" id="hero">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <!-- Konten kiri -->
            <div class="col-lg-6 pk-hero-content">
                <div class="pk-hero-badge">
                    <i class="bi bi-star-fill text-warning"></i>
                    Percetakan Digital #1 Pilihan UMKM Indonesia
                </div>

                <h1 class="mb-4">
                    Cetak Impianmu<br>
                    dengan <span class="accent">Kualitas</span><br>
                    Terbaik
                </h1>

                <p class="lead mb-4">
                    Dari kartu nama elegan hingga banner megah — semua kami cetak
                    dengan presisi tinggi, bahan premium, dan harga yang bersahabat.
                    Pesan mudah, terima cepat!
                </p>

                <div class="d-flex gap-3 flex-wrap mb-4">
                    <a href="<?= BASE_URL ?>katalog.php" class="pk-btn-hero-primary">
                        <i class="bi bi-grid-3x3-gap-fill"></i> Lihat Katalog
                    </a>
                    <a href="https://wa.me/<?= WHATSAPP_NUMBER ?>?text=<?= urlencode('Halo PrintKita, saya ingin konsultasi produk cetak.') ?>"
                       target="_blank" class="pk-btn-hero-outline">
                        <i class="bi bi-whatsapp"></i> Konsultasi Gratis
                    </a>
                </div>

                <!-- Stats -->
                <div class="pk-hero-stats">
                    <div class="pk-stat-item">
                        <span class="pk-stat-num">500+</span>
                        <span class="pk-stat-label">Pelanggan Puas</span>
                    </div>
                    <div class="pk-stat-item" style="border-left:1px solid rgba(255,255,255,0.2);padding-left:24px">
                        <span class="pk-stat-num"><?= count($produkUnggulan) > 0 ? '14' : '10' ?>+</span>
                        <span class="pk-stat-label">Jenis Produk</span>
                    </div>
                    <div class="pk-stat-item" style="border-left:1px solid rgba(255,255,255,0.2);padding-left:24px">
                        <span class="pk-stat-num">1-3</span>
                        <span class="pk-stat-label">Hari Proses</span>
                    </div>
                </div>
            </div>

            <!-- Gambar / ilustrasi kanan -->
            <div class="col-lg-6 pk-hero-img-wrap text-center d-none d-lg-block">
                <div style="position:relative;z-index:2">
                    <!-- Ilustrasi SVG sederhana sebagai pengganti gambar -->
                    <div style="background:rgba(255,255,255,0.08);border-radius:24px;padding:32px;backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,0.15)">
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                            <?php
                            $heroIcons = [
                                ['bi-person-badge','Kartu Nama','bg:#fff0f0'],
                                ['bi-image','Banner','bg:#fff0f0'],
                                ['bi-tags','Stiker','bg:#fff0f0'],
                                ['bi-envelope-heart','Undangan','bg:#fff0f0'],
                            ];
                            foreach ($heroIcons as $icon): ?>
                            <div style="background:white;border-radius:16px;padding:20px;text-align:center;box-shadow:0 4px 16px rgba(0,0,0,0.12)">
                                <i class="bi <?= $icon[0] ?>" style="font-size:2.2rem;color:var(--pk-red);display:block;margin-bottom:8px"></i>
                                <span style="font-weight:700;color:#1A1A1A;font-size:.85rem"><?= $icon[1] ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div style="background:var(--pk-red);border-radius:12px;padding:14px;margin-top:12px;text-align:center;color:white">
                            <i class="bi bi-printer-fill" style="font-size:1.5rem;margin-right:8px"></i>
                            <span style="font-weight:700">PrintKita — Cetak Cepat &amp; Berkualitas</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== KATEGORI PRODUK ========== -->
<section class="pk-section pk-section-white">
    <div class="container">
        <div class="text-center mb-5">
            <p class="pk-section-eyebrow">Produk Kami</p>
            <h2 class="pk-section-title mt-2 pk-reveal">Kategori Layanan Cetak</h2>
            <div class="pk-divider"></div>
            <p class="pk-section-subtitle mt-3 pk-reveal">
                Temukan semua kebutuhan cetak Anda dalam satu tempat
            </p>
        </div>

        <?php
        $kategoriList = [
            ['nama' => 'Kartu Nama',       'icon' => 'bi-person-badge',     'warna' => '#E4141B'],
            ['nama' => 'Banner & Spanduk', 'icon' => 'bi-image',            'warna' => '#b81015'],
            ['nama' => 'Stiker',           'icon' => 'bi-tags',             'warna' => '#E4141B'],
            ['nama' => 'Undangan',         'icon' => 'bi-envelope-heart',   'warna' => '#b81015'],
            ['nama' => 'Dokumen & Fotocopy','icon'=> 'bi-file-earmark-text','warna' => '#E4141B'],
            ['nama' => 'Merchandise',      'icon' => 'bi-gift',             'warna' => '#b81015'],
        ];
        ?>
        <div class="row g-3">
            <?php foreach ($kategoriList as $i => $kat): ?>
            <div class="col-6 col-md-4 col-lg-2 pk-reveal pk-reveal-delay-<?= min($i+1, 4) ?>">
                <a href="<?= BASE_URL ?>katalog.php?kategori=<?= urlencode($kat['nama']) ?>" class="pk-cat-card">
                    <i class="bi <?= $kat['icon'] ?> pk-cat-icon"></i>
                    <div class="pk-cat-title"><?= $kat['nama'] ?></div>
                    <div class="pk-cat-count">
                        <?= isset($katMap[$kat['nama']]) ? $katMap[$kat['nama']] . ' produk' : '—' ?>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ========== PRODUK UNGGULAN ========== -->
<?php if (!empty($produkUnggulan)): ?>
<section class="pk-section pk-section-gray">
    <div class="container">
        <div class="text-center mb-5">
            <p class="pk-section-eyebrow">Terlaris</p>
            <h2 class="pk-section-title mt-2 pk-reveal">Produk Unggulan</h2>
            <div class="pk-divider"></div>
        </div>
        <div class="row g-3">
            <?php foreach ($produkUnggulan as $i => $p): ?>
            <div class="col-sm-6 col-md-4 col-lg-3 pk-reveal pk-reveal-delay-<?= min($i+1, 4) ?>">
                <div class="pk-card h-100">
                    <div class="pk-card-img">
                        <?php if ($p['gambar']): ?>
                            <img src="<?= BASE_URL ?><?= sanitize($p['gambar']) ?>" alt="<?= sanitize($p['nama_produk']) ?>" loading="lazy">
                        <?php else: ?>
                            <div class="pk-card-img-placeholder">
                                <i class="bi bi-image"></i>
                                <span><?= sanitize($p['kategori']) ?></span>
                            </div>
                        <?php endif; ?>
                        <span class="pk-card-category"><?= sanitize($p['kategori']) ?></span>
                    </div>
                    <div class="pk-card-body">
                        <div class="pk-card-title"><?= sanitize($p['nama_produk']) ?></div>
                        <p class="pk-card-desc"><?= sanitize($p['deskripsi']) ?></p>
                    </div>
                    <div class="pk-card-footer">
                        <div>
                            <div class="pk-price"><?= formatRupiah($p['harga']) ?></div>
                            <div class="pk-price-satuan">/ <?= sanitize($p['satuan']) ?></div>
                        </div>
                        <button class="pk-btn-cart-add"
                                data-id="<?= $p['id'] ?>"
                                data-nama="<?= sanitize($p['nama_produk']) ?>">
                            <i class="bi bi-cart-plus"></i> Tambah
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5">
            <a href="<?= BASE_URL ?>katalog.php" class="pk-btn-outline-red">
                <i class="bi bi-arrow-right-circle"></i> Lihat Semua Produk
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ========== KENAPA PILIH KAMI ========== -->
<section class="pk-section pk-section-white">
    <div class="container">
        <div class="text-center mb-5">
            <p class="pk-section-eyebrow">Keunggulan</p>
            <h2 class="pk-section-title mt-2 pk-reveal">Kenapa Pilih PrintKita?</h2>
            <div class="pk-divider"></div>
        </div>
        <?php
        $fitur = [
            ['icon' => 'bi-shield-check',    'title' => 'Kualitas Terjamin',    'desc' => 'Bahan baku pilihan dan mesin cetak modern untuk hasil yang konsisten dan tahan lama.'],
            ['icon' => 'bi-lightning-fill',   'title' => 'Proses Cepat',         'desc' => 'Estimasi produksi 1–3 hari kerja. Pengiriman same-day tersedia untuk area tertentu.'],
            ['icon' => 'bi-currency-dollar',  'title' => 'Harga Terjangkau',     'desc' => 'Harga kompetitif tanpa mengorbankan kualitas. Semakin banyak order, semakin hemat.'],
            ['icon' => 'bi-palette2',         'title' => 'Desain Gratis',        'desc' => 'Konsultasi desain gratis untuk setiap order. Tim kami siap bantu wujudkan ide Anda.'],
            ['icon' => 'bi-whatsapp',         'title' => 'CS Responsif',         'desc' => 'Layanan pelanggan via WhatsApp aktif Senin–Sabtu, 08.00–17.00 WIB.'],
            ['icon' => 'bi-award-fill',       'title' => 'Garansi Cetakan',      'desc' => 'Jika hasil cetak tidak sesuai proof yang disetujui, kami cetak ulang tanpa biaya tambahan.'],
        ];
        ?>
        <div class="row g-3">
            <?php foreach ($fitur as $i => $f): ?>
            <div class="col-sm-6 col-lg-4 pk-reveal pk-reveal-delay-<?= min($i % 3 + 1, 4) ?>">
                <div class="pk-feature-card">
                    <div class="pk-feature-icon">
                        <i class="bi <?= $f['icon'] ?>"></i>
                    </div>
                    <div class="pk-feature-title"><?= $f['title'] ?></div>
                    <p class="pk-feature-desc"><?= $f['desc'] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ========== CARA ORDER ========== -->
<section class="pk-section pk-section-gray">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5 pk-reveal-left">
                <p class="pk-section-eyebrow justify-content-start">
                    <span style="flex:unset;margin-right:8px"></span>Cara Order
                </p>
                <h2 class="pk-section-title mt-2 mb-3">4 Langkah Mudah Memesan</h2>
                <div class="pk-divider" style="margin:0 0 16px"></div>
                <p style="color:var(--pk-gray-600);line-height:1.75;margin-bottom:24px">
                    Pesan produk cetak impian Anda hanya dalam 4 langkah mudah.
                    Tidak perlu ribet, tidak perlu antre. Semua bisa dilakukan dari rumah!
                </p>
                <a href="<?= BASE_URL ?>katalog.php" class="pk-btn-primary" style="width:auto;display:inline-flex">
                    <i class="bi bi-cart3"></i> Mulai Belanja Sekarang
                </a>
            </div>

            <div class="col-lg-7 pk-reveal-right">
                <div class="pk-steps">
                    <?php
                    $steps = [
                        ['num' => '1', 'title' => 'Pilih Produk',         'desc' => 'Jelajahi katalog kami, pilih produk yang Anda butuhkan, dan tambahkan ke keranjang belanja.'],
                        ['num' => '2', 'title' => 'Isi Data Pesanan',     'desc' => 'Masukkan nama, nomor WhatsApp, dan catatan pesanan Anda di halaman checkout.'],
                        ['num' => '3', 'title' => 'Konfirmasi & Bayar',   'desc' => 'Tim kami akan menghubungi Anda via WhatsApp untuk konfirmasi desain dan detail pembayaran.'],
                        ['num' => '4', 'title' => 'Terima Pesanan Anda',  'desc' => 'Pesanan diproses dan dikirim sesuai alamat. Lacak status pesanan kapan saja di website kami.'],
                    ];
                    foreach ($steps as $i => $s): ?>
                    <div class="pk-step-item pk-reveal pk-reveal-delay-<?= $i + 1 ?>">
                        <div class="pk-step-num"><?= $s['num'] ?></div>
                        <div>
                            <div class="pk-step-title"><?= $s['title'] ?></div>
                            <p class="pk-step-desc"><?= $s['desc'] ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== CTA WHATSAPP ========== -->
<section class="pk-section-sm" style="background:linear-gradient(135deg,#E4141B,#b81015)">
    <div class="container text-center">
        <h2 class="text-white fw-800 pk-font-outfit mb-3" style="font-size:clamp(1.4rem,3vw,2rem)">
            Ada pertanyaan? Hubungi kami sekarang!
        </h2>
        <p class="mb-4" style="color:rgba(255,255,255,0.85)">
            Tim kami siap membantu Anda Senin–Sabtu, 08.00–17.00 WIB.
        </p>
        <a href="https://wa.me/<?= WHATSAPP_NUMBER ?>?text=<?= urlencode('Halo PrintKita, saya ingin tanya tentang layanan cetak Anda.') ?>"
           target="_blank" rel="noopener"
           style="background:white;color:var(--pk-red);border:none;border-radius:var(--pk-radius-sm);padding:14px 32px;font-weight:800;font-size:1rem;display:inline-flex;align-items:center;gap:8px;text-decoration:none;transition:var(--pk-transition)"
           onmouseover="this.style.transform='translateY(-2px)'"
           onmouseout="this.style.transform=''">
            <i class="bi bi-whatsapp" style="font-size:1.2rem;color:#25D366"></i>
            Chat WhatsApp Sekarang
        </a>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
