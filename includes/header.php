<?php
/**
 * includes/header.php — Header Public (Navbar)
 * Digunakan oleh semua halaman public (index, katalog, keranjang, checkout, sukses, lacak)
 */

// Hitung jumlah item di keranjang untuk badge
$cartCount = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += (int)$item['qty'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="PrintKita — Percetakan Digital #1 untuk UMKM Indonesia. Cetak kartu nama, banner, stiker, undangan, dan merchandise dengan kualitas terbaik dan harga terjangkau.">
    <title><?= sanitize($pageTitle ?? 'Beranda') ?> — <?= SITE_NAME ?></title>

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@700;800;900&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
    <script>
        window.BASE_URL = '<?= BASE_URL ?>';
    </script>
</head>
<body>

<!-- ========== NAVBAR ========== -->
<nav class="pk-navbar" id="mainNavbar">
    <div class="container">
        <div class="pk-navbar-inner">
            <!-- Logo -->
            <a href="<?= BASE_URL ?>index.php" class="pk-navbar-brand">
                <div class="pk-logo-icon">
                    <i class="bi bi-printer-fill"></i>
                </div>
                <span class="pk-logo-text">
                    Print<span class="pk-logo-accent">Kita</span>
                </span>
            </a>

            <!-- Nav Links (Desktop) -->
            <ul class="pk-nav-links d-none d-lg-flex">
                <li><a href="<?= BASE_URL ?>index.php" class="<?= ($pageTitle ?? '') === 'Beranda' ? 'active' : '' ?>">Beranda</a></li>
                <li><a href="<?= BASE_URL ?>katalog.php" class="<?= ($pageTitle ?? '') === 'Katalog Produk' ? 'active' : '' ?>">Katalog</a></li>
                <li><a href="<?= BASE_URL ?>lacak-pesanan.php" class="<?= ($pageTitle ?? '') === 'Lacak Pesanan' ? 'active' : '' ?>">Lacak Pesanan</a></li>
            </ul>

            <!-- Right Side: Cart + Mobile Toggle -->
            <div class="pk-navbar-right">
                <!-- Cart Button -->
                <a href="<?= BASE_URL ?>keranjang.php" class="pk-cart-btn" title="Keranjang Belanja">
                    <i class="bi bi-cart3"></i>
                    <span class="pk-cart-badge" id="cartBadge" style="<?= $cartCount > 0 ? '' : 'display:none' ?>">
                        <?= $cartCount ?>
                    </span>
                </a>

                <!-- Mobile Toggle -->
                <button class="pk-mobile-toggle d-lg-none" id="mobileToggle" aria-label="Toggle menu">
                    <i class="bi bi-list"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div class="pk-mobile-menu d-lg-none" id="mobileMenu">
            <a href="<?= BASE_URL ?>index.php" class="<?= ($pageTitle ?? '') === 'Beranda' ? 'active' : '' ?>">
                <i class="bi bi-house me-2"></i>Beranda
            </a>
            <a href="<?= BASE_URL ?>katalog.php" class="<?= ($pageTitle ?? '') === 'Katalog Produk' ? 'active' : '' ?>">
                <i class="bi bi-grid-3x3-gap me-2"></i>Katalog
            </a>
            <a href="<?= BASE_URL ?>keranjang.php" class="<?= ($pageTitle ?? '') === 'Keranjang Belanja' ? 'active' : '' ?>">
                <i class="bi bi-cart3 me-2"></i>Keranjang
                <?php if ($cartCount > 0): ?>
                <span class="badge bg-danger ms-1"><?= $cartCount ?></span>
                <?php endif; ?>
            </a>
            <a href="<?= BASE_URL ?>lacak-pesanan.php" class="<?= ($pageTitle ?? '') === 'Lacak Pesanan' ? 'active' : '' ?>">
                <i class="bi bi-search me-2"></i>Lacak Pesanan
            </a>
            <a href="<?= BASE_URL ?>admin/login.php">
                <i class="bi bi-shield-lock me-2"></i>Admin
            </a>
        </div>
    </div>
</nav>

<!-- Toast Container (untuk notifikasi) -->
<div id="toastContainer" style="position:fixed;top:80px;right:20px;z-index:9999;max-width:380px;width:100%;"></div>
