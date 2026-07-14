<?php
/**
 * includes/admin_header.php — Header Admin (Sidebar + Session Check)
 * Proteksi halaman admin: redirect ke login jika belum login.
 */

// Cek session admin — redirect ke login jika belum login
if (empty($_SESSION['admin_id'])) {
    header('Location: ' . BASE_URL . 'admin/login.php');
    exit;
}

$adminUsername = $_SESSION['admin_username'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= sanitize($pageTitle ?? 'Admin') ?> — Admin <?= SITE_NAME ?></title>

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
<body class="pk-admin-body">

<!-- Toast Container -->
<div id="toastContainer" style="position:fixed;top:20px;right:20px;z-index:9999;max-width:380px;width:100%;"></div>

<!-- ========== ADMIN SIDEBAR ========== -->
<aside class="pk-admin-sidebar" id="adminSidebar">
    <!-- Logo -->
    <div class="pk-sidebar-brand">
        <a href="<?= BASE_URL ?>admin/dashboard.php">
            <div class="pk-logo-icon" style="width:36px;height:36px;font-size:1rem">
                <i class="bi bi-printer-fill"></i>
            </div>
            <span class="pk-logo-text" style="font-size:1.05rem">
                Print<span class="pk-logo-accent">Kita</span>
            </span>
        </a>
        <span class="pk-sidebar-label">ADMIN PANEL</span>
    </div>

    <!-- Nav Links -->
    <nav class="pk-sidebar-nav">
        <a href="<?= BASE_URL ?>admin/dashboard.php"
           class="pk-sidebar-link <?= ($pageTitle ?? '') === 'Dashboard' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>
        <a href="<?= BASE_URL ?>admin/produk.php"
           class="pk-sidebar-link <?= ($pageTitle ?? '') === 'Kelola Produk' ? 'active' : '' ?>">
            <i class="bi bi-box-seam"></i>
            <span>Produk</span>
        </a>
        <a href="<?= BASE_URL ?>admin/pesanan.php"
           class="pk-sidebar-link <?= ($pageTitle ?? '') === 'Kelola Pesanan' ? 'active' : '' ?>">
            <i class="bi bi-receipt"></i>
            <span>Pesanan</span>
        </a>
    </nav>

    <!-- Bottom -->
    <div class="pk-sidebar-bottom">
        <div class="pk-sidebar-divider"></div>
        <a href="<?= BASE_URL ?>index.php" target="_blank" class="pk-sidebar-link">
            <i class="bi bi-globe"></i>
            <span>Lihat Website</span>
        </a>
        <a href="<?= BASE_URL ?>admin/logout.php" class="pk-sidebar-link pk-sidebar-logout">
            <i class="bi bi-box-arrow-left"></i>
            <span>Logout</span>
        </a>
        <div class="pk-sidebar-user">
            <div class="pk-sidebar-avatar">
                <i class="bi bi-person-fill"></i>
            </div>
            <div>
                <div style="font-weight:700;font-size:.82rem"><?= sanitize($adminUsername) ?></div>
                <div style="font-size:.72rem;color:var(--pk-gray-400)">Administrator</div>
            </div>
        </div>
    </div>
</aside>

<!-- ========== ADMIN CONTENT AREA ========== -->
<main class="pk-admin-content">
    <!-- Mobile Topbar -->
    <div class="pk-admin-mobile-topbar d-lg-none">
        <button class="pk-admin-sidebar-toggle" id="sidebarToggle">
            <i class="bi bi-list"></i>
        </button>
        <span class="pk-font-outfit fw-700" style="font-size:.95rem">
            Admin <span style="color:var(--pk-red)">PrintKita</span>
        </span>
    </div>
