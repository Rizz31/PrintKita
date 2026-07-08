<?php
/**
 * header.php - Header halaman publik SinarFC
 */
require_once __DIR__ . '/../config.php';

// Inisialisasi jumlah item di keranjang
$cartCount = 0;
if (isset($_SESSION['cart'])) {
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
    <title><?= isset($pageTitle) ? $pageTitle . ' — ' : '' ?><?= SITE_NAME ?> — <?= SITE_TAGLINE ?></title>
    <!-- Bootstrap 5 CSS via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- CSS Internal Template / Custom Variables & Reset -->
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
            background-color: #fff;
        }

        .pk-font-outfit {
            font-family: 'Outfit', sans-serif;
        }

        /* Navbar & Header */
        .pk-navbar {
            background-color: var(--pk-dark);
            border-bottom: 3px solid var(--pk-red);
            transition: var(--pk-transition);
        }
        .pk-navbar.scrolled {
            box-shadow: var(--pk-shadow-lg);
        }
        .pk-navbar .navbar-brand {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1.5rem;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        .pk-navbar .navbar-brand span {
            color: var(--pk-red);
        }
        .pk-navbar .nav-link {
            color: rgba(255, 255, 255, 0.85);
            font-weight: 500;
            font-size: 0.95rem;
            padding: 8px 16px !important;
            transition: var(--pk-transition);
        }
        .pk-navbar .nav-link:hover, 
        .pk-navbar .nav-link.active {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.05);
            border-radius: var(--pk-radius-sm);
        }

        /* Badge Keranjang */
        .cart-badge-wrap {
            position: relative;
        }
        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: var(--pk-red);
            color: white;
            font-size: 0.7rem;
            font-weight: 700;
            border-radius: 50%;
            padding: 2px 6px;
            min-width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Button styles */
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

        /* Hero section styling */
        .pk-hero {
            background: linear-gradient(135deg, #1f1f1f 0%, #0d0d0d 100%);
            color: #fff;
            padding: 100px 0;
            position: relative;
            overflow: hidden;
        }
        .pk-hero h1 {
            font-family: 'Outfit', sans-serif;
            font-weight: 900;
            font-size: clamp(2.5rem, 5vw, 4rem);
            line-height: 1.1;
        }
        .pk-hero h1 .accent {
            color: var(--pk-red);
        }
        .pk-btn-hero-primary {
            background: var(--pk-red);
            color: #fff;
            font-weight: 700;
            border: none;
            border-radius: 50px;
            padding: 14px 32px;
            transition: var(--pk-transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .pk-btn-hero-primary:hover {
            background-color: #b81015;
            color: #fff;
            transform: translateY(-2px);
        }
        .pk-btn-hero-outline {
            border: 2px solid rgba(255,255,255,0.4);
            color: #fff;
            font-weight: 700;
            border-radius: 50px;
            padding: 14px 32px;
            transition: var(--pk-transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .pk-btn-hero-outline:hover {
            border-color: #fff;
            background: rgba(255,255,255,0.1);
            color: #fff;
            transform: translateY(-2px);
        }

        /* Section layout styling */
        .pk-section {
            padding: 80px 0;
        }
        .pk-section-white {
            background-color: #fff;
        }
        .pk-section-gray {
            background-color: var(--pk-gray-100);
        }
        .pk-section-eyebrow {
            color: var(--pk-red);
            font-weight: 700;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .pk-section-title {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 2rem;
            color: var(--pk-dark);
        }
        .pk-divider {
            width: 60px;
            height: 4px;
            background-color: var(--pk-red);
            margin: 16px auto;
            border-radius: 2px;
        }

        /* Category Card */
        .pk-cat-card {
            background: #fff;
            border-radius: var(--pk-radius);
            padding: 24px 16px;
            text-align: center;
            box-shadow: var(--pk-shadow);
            border: 1px solid var(--pk-gray-200);
            display: block;
            text-decoration: none;
            color: var(--pk-dark);
            transition: var(--pk-transition);
        }
        .pk-cat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--pk-shadow-lg);
            border-color: var(--pk-red);
        }
        .pk-cat-icon {
            font-size: 2.2rem;
            color: var(--pk-red);
            margin-bottom: 12px;
            display: inline-block;
        }
        .pk-cat-title {
            font-weight: 700;
            font-size: 0.95rem;
            margin-bottom: 4px;
        }
        .pk-cat-count {
            font-size: 0.8rem;
            color: var(--pk-gray-600);
        }

        /* Product Card */
        .pk-card {
            background: #fff;
            border-radius: var(--pk-radius);
            box-shadow: var(--pk-shadow);
            border: 1px solid var(--pk-gray-200);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: var(--pk-transition);
        }
        .pk-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--pk-shadow-lg);
        }
        .pk-card-img {
            height: 200px;
            overflow: hidden;
            position: relative;
            background-color: var(--pk-gray-200);
        }
        .pk-card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--pk-transition);
        }
        .pk-card:hover .pk-card-img img {
            transform: scale(1.05);
        }
        .pk-card-img-placeholder {
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: var(--pk-gray-600);
            gap: 8px;
            padding: 20px;
            text-align: center;
        }
        .pk-card-img-placeholder i {
            font-size: 2.5rem;
        }
        .pk-card-category {
            position: absolute;
            top: 12px;
            left: 12px;
            background-color: var(--pk-dark);
            color: #fff;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 50px;
        }
        .pk-card-body {
            padding: 20px;
            flex-grow: 1;
        }
        .pk-card-title {
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 8px;
            color: var(--pk-dark);
        }
        .pk-card-desc {
            font-size: 0.85rem;
            color: var(--pk-gray-600);
            margin-bottom: 0;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .pk-card-footer {
            padding: 16px 20px;
            background-color: var(--pk-gray-100);
            border-top: 1px solid var(--pk-gray-200);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .pk-price {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1.15rem;
            color: var(--pk-red);
        }
        .pk-price-satuan {
            font-size: 0.75rem;
            color: var(--pk-gray-600);
        }
        .pk-btn-cart-add {
            background-color: var(--pk-red);
            color: white;
            border: none;
            border-radius: var(--pk-radius-sm);
            padding: 8px 14px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: var(--pk-transition);
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .pk-btn-cart-add:hover {
            background-color: #b81015;
        }

        /* Feature Card */
        .pk-feature-card {
            background: #fff;
            border-radius: var(--pk-radius);
            padding: 32px 24px;
            box-shadow: var(--pk-shadow);
            border: 1px solid var(--pk-gray-200);
            height: 100%;
            transition: var(--pk-transition);
        }
        .pk-feature-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--pk-shadow-lg);
            border-color: var(--pk-red);
        }
        .pk-feature-icon {
            width: 56px;
            height: 56px;
            background-color: var(--pk-red-pale);
            color: var(--pk-red);
            border-radius: var(--pk-radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 20px;
        }
        .pk-feature-title {
            font-weight: 700;
            font-size: 1.15rem;
            margin-bottom: 10px;
        }
        .pk-feature-desc {
            font-size: 0.88rem;
            color: var(--pk-gray-600);
            margin-bottom: 0;
            line-height: 1.6;
        }

        /* Step Item */
        .pk-steps {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }
        .pk-step-item {
            display: flex;
            gap: 20px;
            background: #fff;
            padding: 20px;
            border-radius: var(--pk-radius);
            box-shadow: var(--pk-shadow);
            border: 1px solid var(--pk-gray-200);
            transition: var(--pk-transition);
        }
        .pk-step-item:hover {
            transform: translateY(-2px);
            box-shadow: var(--pk-shadow-lg);
        }
        .pk-step-num {
            width: 42px;
            height: 42px;
            background-color: var(--pk-red);
            color: #fff;
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1.2rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .pk-step-title {
            font-weight: 700;
            font-size: 1.05rem;
            margin-bottom: 6px;
        }
        .pk-step-desc {
            font-size: 0.85rem;
            color: var(--pk-gray-600);
            margin-bottom: 0;
            line-height: 1.5;
        }

        /* Page Header */
        .pk-page-header {
            background: linear-gradient(135deg, var(--pk-dark) 0%, #2a2a2a 100%);
            color: #fff;
            padding: 40px 0;
            border-bottom: 3px solid var(--pk-red);
        }
        .pk-page-header h1 {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1.8rem;
            margin-bottom: 8px;
        }
        .pk-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
        }
        .pk-breadcrumb a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: var(--pk-transition);
        }
        .pk-breadcrumb a:hover {
            color: #fff;
        }
        .pk-breadcrumb span.active {
            color: var(--pk-red);
            font-weight: 600;
        }

        /* Filter Tabs */
        .pk-filter-tabs {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            gap: 10px;
            overflow-x: auto;
            padding-bottom: 8px;
        }
        .pk-filter-tab {
            background-color: #fff;
            border: 1px solid var(--pk-gray-200);
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.88rem;
            cursor: pointer;
            transition: var(--pk-transition);
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 6px;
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

        /* Search Box */
        .pk-search-wrap {
            position: relative;
        }
        .pk-search-wrap i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--pk-gray-600);
        }
        .pk-search-input {
            width: 100%;
            padding: 12px 16px 12px 42px;
            border: 1.5px solid var(--pk-gray-200);
            border-radius: var(--pk-radius-sm);
            font-size: 0.9rem;
            outline: none;
            transition: var(--pk-transition);
        }
        .pk-search-input:focus {
            border-color: var(--pk-red);
            box-shadow: 0 0 0 3px rgba(228, 20, 27, 0.1);
        }

        /* Empty State */
        .pk-empty-state {
            text-align: center;
            padding: 40px 20px;
            background: #fff;
            border-radius: var(--pk-radius);
            box-shadow: var(--pk-shadow);
            border: 1px solid var(--pk-gray-200);
        }
        .pk-empty-state i {
            font-size: 3.5rem;
            color: var(--pk-gray-400);
            margin-bottom: 16px;
            display: inline-block;
        }
        .pk-empty-state p {
            color: var(--pk-gray-600);
            margin-bottom: 20px;
            font-size: 0.95rem;
        }

        /* Form Control Custom */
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
        .pk-form-control.is-invalid {
            border-color: var(--pk-danger);
        }
        .pk-field-error {
            color: var(--pk-danger);
            font-size: 0.78rem;
            margin-top: 4px;
            display: none;
        }
        .pk-field-error.show {
            display: block;
        }

        /* Cart & Order summary layouts */
        .pk-qty-control {
            border: 1.5px solid var(--pk-gray-200);
            border-radius: var(--pk-radius-sm);
            background: #fff;
            overflow: hidden;
        }
        .pk-qty-btn {
            border: none;
            background: transparent;
            width: 32px;
            height: 32px;
            font-weight: 700;
            transition: var(--pk-transition);
        }
        .pk-qty-btn:hover {
            background-color: var(--pk-gray-100);
        }
        .pk-qty-input {
            width: 45px;
            border: none;
            border-left: 1.5px solid var(--pk-gray-200);
            border-right: 1.5px solid var(--pk-gray-200);
            text-align: center;
            font-size: 0.88rem;
            font-weight: 600;
            outline: none;
            -moz-appearance: textfield;
        }
        .pk-qty-input::-webkit-outer-spin-button,
        .pk-qty-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .pk-text-red {
            color: var(--pk-red);
        }
        .pk-order-summary {
            background: #fff;
            border-radius: var(--pk-radius);
            box-shadow: var(--pk-shadow);
            border: 1px solid var(--pk-gray-200);
            padding: 24px;
        }
        .pk-order-summary-title {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1.25rem;
            margin-bottom: 20px;
            border-bottom: 1.5px solid var(--pk-gray-200);
            padding-bottom: 12px;
        }
        .pk-summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px dashed var(--pk-gray-200);
        }
        .pk-summary-row.total {
            border-bottom: none;
            border-top: 2px solid var(--pk-dark);
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1.2rem;
            padding-top: 16px;
            margin-top: 10px;
        }
        .pk-summary-row.total span:last-child {
            color: var(--pk-red);
        }

        /* Success Card */
        .pk-success-card {
            background: #fff;
            border-radius: var(--pk-radius);
            box-shadow: var(--pk-shadow-lg);
            border: 1px solid var(--pk-gray-200);
            padding: 40px;
            text-align: center;
            max-width: 600px;
            margin: 0 auto;
        }
        .pk-success-icon {
            width: 72px;
            height: 72px;
            background-color: #d1e7dd;
            color: var(--pk-success);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            margin: 0 auto 24px;
        }
        .pk-kode-pesanan {
            font-family: 'Outfit', monospace;
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--pk-red);
            background-color: var(--pk-red-pale);
            border: 1px dashed var(--pk-red);
            border-radius: var(--pk-radius-sm);
            padding: 12px 24px;
            display: inline-block;
            letter-spacing: 1px;
        }

        /* Stepper Lacak */
        .pk-stepper {
            display: flex;
            justify-content: space-between;
            position: relative;
        }
        .pk-stepper::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 10%;
            right: 10%;
            height: 3px;
            background-color: var(--pk-gray-200);
            z-index: 1;
        }
        .pk-step {
            position: relative;
            z-index: 2;
            text-align: center;
            flex: 1;
        }
        .pk-step-dot {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background-color: #fff;
            border: 3px solid var(--pk-gray-400);
            color: var(--pk-gray-600);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-size: 1rem;
            transition: var(--pk-transition);
        }
        .pk-step-label {
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--pk-gray-600);
        }
        .pk-step.done .pk-step-dot {
            border-color: var(--pk-success);
            background-color: var(--pk-success);
            color: #fff;
        }
        .pk-step.done .pk-step-label {
            color: var(--pk-success);
        }
        .pk-step.active .pk-step-dot {
            border-color: var(--pk-red);
            background-color: var(--pk-red);
            color: #fff;
            box-shadow: 0 0 0 5px rgba(228, 20, 27, 0.15);
        }
        .pk-step.active .pk-step-label {
            color: var(--pk-red);
            font-weight: 700;
        }
    </style>
</head>
<body>
    <script>
        const BASE_URL = '<?= BASE_URL ?>';
    </script>

    <!-- Main Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark pk-navbar sticky-top" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand" href="<?= BASE_URL ?>index.php">
                <i class="bi bi-printer-fill text-white"></i>
                <span><?= SITE_NAME ?></span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContent" aria-controls="navContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                    <li class="nav-item">
                        <a class="nav-link <?= (basename($_SERVER['PHP_SELF']) === 'index.php') ? 'active' : '' ?>" href="<?= BASE_URL ?>index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (basename($_SERVER['PHP_SELF']) === 'katalog.php') ? 'active' : '' ?>" href="<?= BASE_URL ?>katalog.php">Katalog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (basename($_SERVER['PHP_SELF']) === 'lacak-pesanan.php') ? 'active' : '' ?>" href="<?= BASE_URL ?>lacak-pesanan.php">Lacak Pesanan</a>
                    </li>
                    
                    <li class="nav-item ms-lg-3">
                        <a class="nav-link cart-badge-wrap" href="<?= BASE_URL ?>keranjang.php" aria-label="Keranjang Belanja">
                            <i class="bi bi-cart3 fs-5"></i>
                            <span class="cart-badge" id="cartBadge" style="<?= ($cartCount > 0) ? '' : 'display: none;' ?>">
                                <?= $cartCount ?>
                            </span>
                        </a>
                    </li>
                    
                    <li class="nav-item ms-lg-3">
                        <a class="pk-btn-primary py-2 px-3 fs-7" href="<?= BASE_URL ?>admin/login.php">
                            <i class="bi bi-person-fill-lock"></i> Admin Area
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
