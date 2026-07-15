<?php
/**
 * config.php — Konfigurasi Utama PrintKita (Disamakan dengan data GitHub & ditambahkan Helper lokal)
 * Koneksi PDO PostgreSQL, session management, helper functions
 */

// ===== SESSION =====
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ===== KONFIGURASI DATABASE =====
define('DB_HOST', '127.0.0.1');      // Gunakan 127.0.0.1, bukan localhost
define('DB_PORT', '5432');           // Port PostgreSQL default
define('DB_NAME', 'printkita');      // Nama database
define('DB_USER', 'postgres');       // Username PostgreSQL
define('DB_PASS', 'postgres');       // Password PostgreSQL

// --- Deteksi BASE_URL secara dinamis (Sesuai GitHub) ---
if (!defined('BASE_URL')) {
    $docRoot = strtolower(str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '')));
    $configPath = strtolower(str_replace('\\', '/', realpath(__DIR__)));
    $basePath = str_replace($docRoot, '', $configPath);
    $basePath = '/' . trim($basePath, '/') . '/';
    if ($basePath === '//' || $basePath === '/') {
        define('BASE_URL', '/');
    } else {
        define('BASE_URL', $basePath);
    }
}

// ===== KONFIGURASI WEBSITE (Sesuai GitHub) =====
define('SITE_NAME',       'PrintKita');
define('SITE_TAGLINE',    'Cetak Cepat, Kualitas Tepat');
define('WHATSAPP_NUMBER', '6285641564617');
define('WHATSAPP_TEXT',   'Halo PrintKita, saya ingin bertanya tentang pesanan saya.');
define('SITE_EMAIL',      'rizkyoctakabani@gmail.com');
define('SITE_ADDRESS',    'Jl. Raya Percetakan No. 88, Jakarta Selatan');

// ===== KONEKSI DATABASE (PDO Singleton) =====
function getDB(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        $dsn = "pgsql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME;

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die('<div style="font-family:monospace;padding:40px;color:#E4141B;">'
              . '<h2>⚠️ Koneksi Database Gagal</h2>'
              . '<p>' . htmlspecialchars($e->getMessage()) . '</p>'
              . '<p style="color:#666;">Pastikan PostgreSQL berjalan dan database "printkita" sudah dibuat.</p>'
              . '</div>');
        }
    }
    return $pdo;
}

// ===== HELPER FUNCTIONS =====

/**
 * Sanitasi output HTML untuk mencegah XSS
 */
function sanitize(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Format angka ke mata uang Rupiah
 * Contoh: 45000 → "Rp 45.000"
 */
function formatRupiah(float $amount): string {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

// 
//  Generate kode pesanan unik
//  Format: PKT-YYYYMMDD-NNNNN
//  Contoh: PKT-20260708-04821
//  
function generateKodePesanan(): string {
    $date = date('Ymd');
    $rand = str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
    return 'PKT-' . $date . '-' . $rand;
}

// ===== GLOBAL VARIABLES =====
// Username admin untuk ditampilkan di halaman admin
$adminUsername = $_SESSION['admin_username'] ?? 'Admin';
