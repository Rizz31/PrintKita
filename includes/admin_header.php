<?php
/**
 * admin_header.php - Header & Sidebar Admin Panel SinarFC
 */
require_once __DIR__ . '/../config.php';

// Cek apakah admin sudah login, jika belum arahkan ke halaman login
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
    <title><?= isset($pageTitle) ? $pageTitle . ' — ' : '' ?>Panel Admin <?= SITE_NAME ?></title>
    <!-- Bootstrap 5 CSS via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@700;800;900&display=swap" rel="stylesheet">
    
    <!-- CSS Internal Template / Custom Styles (Reused from header.php to keep uniformity) -->
    <style>
        :root {
            --pk-red: #E4141B;
            --pk-red-pale: #fff0f0;
            --pk-dark: #1A1A1A;
            --pk-gray-100: #f8f9fa;
            --pk-gray-200: #e9ecef;
            --pk-gray-400: #ced4da;
            --pk-gray-600: #6c757d;
            --pk-gray-700: #495057;
            --pk-success: #198754;
            --pk-info: #0dcaf0;
            --pk-warning: #ffc107;
            --pk-danger: #dc3545;
            --pk-radius: 12px;
            --pk-radius-sm: 8px;
            --pk-shadow: 0 4px 16px rgba(0,0,0,0.06);
            --pk-shadow-lg: 0 8px 30px rgba(0,0,0,0.12);
            --pk-transition: all 0.3s ease;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--pk-dark);
            background-color: var(--pk-gray-100);
            margin: 0;
            padding: 0;
        }

        .pk-font-outfit {
            font-family: 'Outfit', sans-serif;
        }

        /* Toast system */
        #toastContainer {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 1060;
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-width: 350px;
            width: calc(100% - 48px);
        }
        .pk-toast {
            background-color: #fff;
            border-radius: var(--pk-radius-sm);
            box-shadow: var(--pk-shadow-lg);
            padding: 14px 18px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-left: 4px solid var(--pk-info);
            animation: pkToastIn 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
            transition: var(--pk-transition);
        }
        .pk-toast.hide {
            animation: pkToastOut 0.3s ease forwards;
        }
        .pk-toast-icon {
            font-size: 1.2rem;
        }
        .pk-toast-msg {
            font-size: 0.85rem;
            color: var(--pk-gray-700);
            line-height: 1.4;
        }
        .pk-toast-success { border-left-color: var(--pk-success); }
        .pk-toast-success .pk-toast-icon { color: var(--pk-success); }
        .pk-toast-danger { border-left-color: var(--pk-danger); }
        .pk-toast-danger .pk-toast-icon { color: var(--pk-danger); }
        .pk-toast-warning { border-left-color: var(--pk-warning); }
        .pk-toast-warning .pk-toast-icon { color: var(--pk-warning); }

        @keyframes pkToastIn {
            from { transform: translateX(100%) translateY(0); opacity: 0; }
            to { transform: translateX(0) translateY(0); opacity: 1; }
        }
        @keyframes pkToastOut {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }

        /* Sidebar & Admin Styles */
        .pk-admin-wrapper {
            display: flex;
            min-height: 100vh;
        }
        .pk-admin-sidebar {
            width: 260px;
            background-color: var(--pk-dark);
            border-right: 3px solid var(--pk-red);
            flex-shrink: 0;
            color: rgba(255,255,255,0.7);
            display: flex;
            flex-direction: column;
        }
        .pk-admin-sidebar-header {
            padding: 24px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1.3rem;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .pk-admin-sidebar-header span {
            color: var(--pk-red);
        }
        .pk-admin-menu {
            list-style: none;
            padding: 20px 0;
            margin: 0;
            flex-grow: 1;
        }
        .pk-admin-menu-item {
            margin-bottom: 4px;
        }
        .pk-admin-menu-item a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 24px;
            color: rgba(255,255,255,0.75);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: var(--pk-transition);
            border-left: 4px solid transparent;
        }
        .pk-admin-menu-item a:hover,
        .pk-admin-menu-item.active a {
            color: #fff;
            background-color: rgba(255,255,255,0.05);
            border-left-color: var(--pk-red);
        }
        .pk-admin-main {
            flex-grow: 1;
            padding: 40px;
            overflow-y: auto;
        }
        .pk-admin-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border-bottom: 2px solid var(--pk-gray-200);
            padding-bottom: 16px;
        }
        .pk-admin-title {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1.6rem;
            color: var(--pk-dark);
            margin-bottom: 0;
        }
        .pk-admin-card {
            background: #fff;
            border-radius: var(--pk-radius);
            box-shadow: var(--pk-shadow);
            border: 1px solid var(--pk-gray-200);
            margin-bottom: 24px;
            overflow: hidden;
        }
        .pk-admin-card-header {
            padding: 18px 24px;
            border-bottom: 1.5px solid var(--pk-gray-200);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .pk-admin-card-header h5 {
            margin: 0;
            font-weight: 700;
            font-size: 1.05rem;
            font-family: 'Outfit', sans-serif;
        }
        .pk-admin-card-body {
            padding: 24px;
        }
        .pk-admin-table {
            width: 100%;
            border-collapse: collapse;
        }
        .pk-admin-table th {
            background-color: var(--pk-gray-100);
            font-weight: 700;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--pk-gray-600);
            padding: 14px 20px;
            border-bottom: 2px solid var(--pk-gray-200);
            text-align: left;
        }
        .pk-admin-table td {
            padding: 14px 20px;
            border-bottom: 1px solid var(--pk-gray-200);
            font-size: 0.88rem;
            color: var(--pk-gray-700);
            vertical-align: middle;
        }
        .pk-admin-table tbody tr:hover {
            background-color: rgba(0,0,0,0.01);
        }
        
        /* Badges */
        .pk-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 700;
        }
        .pk-badge-warning { background-color: #fff3cd; color: #856404; }
        .pk-badge-info { background-color: #cff4fc; color: #087990; }
        .pk-badge-success { background-color: #d1e7dd; color: #0f5132; }
        .pk-badge-danger { background-color: #f8d7da; color: #842029; }

        /* Stat Cards */
        .pk-admin-stat {
            background: #fff;
            border-radius: var(--pk-radius);
            box-shadow: var(--pk-shadow);
            border: 1px solid var(--pk-gray-200);
            border-top: 4px solid var(--pk-red);
            padding: 20px;
            height: 100%;
            transition: var(--pk-transition);
        }
        .pk-admin-stat:hover {
            transform: translateY(-3px);
            box-shadow: var(--pk-shadow-lg);
        }
        .pk-admin-stat-label {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--pk-gray-600);
            margin-bottom: 4px;
        }
        .pk-admin-stat-num {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1.8rem;
        }
        .pk-admin-stat-icon {
            width: 44px;
            height: 44px;
            border-radius: var(--pk-radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        /* Buttons in admin */
        .pk-btn-primary {
            background: linear-gradient(135deg, var(--pk-red) 0%, #b81015 100%);
            color: #fff;
            font-weight: 700;
            border: none;
            border-radius: var(--pk-radius-sm);
            padding: 10px 24px;
            transition: var(--pk-transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .pk-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(228, 20, 27, 0.3);
            color: #fff;
        }

        .pk-btn-outline-red {
            border: 2px solid var(--pk-red);
            background: transparent;
            color: var(--pk-red);
            font-weight: 700;
            border-radius: var(--pk-radius-sm);
            padding: 10px 24px;
            transition: var(--pk-transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .pk-btn-outline-red:hover {
            background-color: var(--pk-red);
            color: #fff;
            transform: translateY(-2px);
        }

        /* Filter Tab Styles */
        .pk-filter-tab {
            background-color: #fff;
            border: 1.5px solid var(--pk-gray-200);
            padding: 8px 18px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            transition: var(--pk-transition);
            white-space: nowrap;
        }
        .pk-filter-tab:hover {
            border-color: var(--pk-red);
            color: var(--pk-red);
        }
        .pk-filter-tab.active {
            background-color: var(--pk-red);
            color: #fff;
            border-color: var(--pk-red);
        }

        .pk-search-input {
            width: 100%;
            padding: 8px 14px;
            border: 1.5px solid var(--pk-gray-200);
            border-radius: var(--pk-radius-sm);
            font-size: 0.88rem;
            outline: none;
            transition: var(--pk-transition);
        }
        .pk-search-input:focus {
            border-color: var(--pk-red);
        }

        .pk-form-label {
            font-weight: 600;
            font-size: 0.88rem;
            margin-bottom: 8px;
            color: var(--pk-gray-700);
        }
        .pk-form-control {
            width: 100%;
            padding: 11px 16px;
            border: 1.5px solid var(--pk-gray-200);
            border-radius: var(--pk-radius-sm);
            font-size: 0.9rem;
            outline: none;
            transition: var(--pk-transition);
        }
        .pk-form-control:focus {
            border-color: var(--pk-red);
            box-shadow: 0 0 0 3px rgba(228, 20, 27, 0.1);
        }
    </style>
</head>
<body>
<script>
    const BASE_URL = '<?= BASE_URL ?>';
</script>

<div class="pk-admin-wrapper">
    <!-- Sidebar -->
    <aside class="pk-admin-sidebar">
        <div class="pk-admin-sidebar-header">
            <i class="bi bi-printer-fill text-white"></i>
            <span><?= SITE_NAME ?></span> <small class="text-muted fs-6 ms-auto">v1.0</small>
        </div>
        
        <ul class="pk-admin-menu">
            <li class="pk-admin-menu-item <?= (basename($_SERVER['PHP_SELF']) === 'dashboard.php') ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>admin/dashboard.php">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="pk-admin-menu-item <?= (basename($_SERVER['PHP_SELF']) === 'produk.php') ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>admin/produk.php">
                    <i class="bi bi-box-seam"></i>
                    <span>Kelola Produk</span>
                </a>
            </li>
            <li class="pk-admin-menu-item <?= (basename($_SERVER['PHP_SELF']) === 'pesanan.php') ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>admin/pesanan.php">
                    <i class="bi bi-receipt"></i>
                    <span>Kelola Pesanan</span>
                </a>
            </li>
            
            <li class="pk-admin-menu-item mt-5">
                <a href="<?= BASE_URL ?>index.php" target="_blank">
                    <i class="bi bi-globe"></i>
                    <span>Lihat Website</span>
                </a>
            </li>
            
            <li class="pk-admin-menu-item">
                <a href="<?= BASE_URL ?>admin/logout.php" style="color: #ff8e91;">
                    <i class="bi bi-box-arrow-left"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </aside>
    
    <!-- Main Content Area -->
    <main class="pk-admin-main">
