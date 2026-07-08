<?php
/**
 * config.php - Konfigurasi Koneksi Database PDO (PostgreSQL)
 * PrintKita - Digital Printing UMKM
 */

// --- Konfigurasi Database PostgreSQL ---
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '5432');
define('DB_NAME', 'printkita');
define('DB_USER', 'postgres');
define('DB_PASS', 'postgres');       // GANTI kalau password PostgreSQL kamu beda

// --- Deteksi BASE_URL secara dinamis ---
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

// --- Informasi Bisnis ---
define('SITE_NAME',       'PrintKita');
define('SITE_TAGLINE',    'Cetak Cepat, Kualitas Tepat');
define('WHATSAPP_NUMBER', '6285641564617');
define('WHATSAPP_TEXT',   'Halo PrintKita, saya ingin bertanya tentang pesanan saya.');
define('SITE_EMAIL',      'rizkyoctakabani@gmail.com');
define('SITE_ADDRESS',    'Jl. Raya Percetakan No. 88, Jakarta Selatan');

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
            $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
                      strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
            if ($isAjax) {
                header('Content-Type: application/json');
                die(json_encode([
                    'success' => false,
                    'message' => 'Koneksi database gagal. Cek konfigurasi config.php dan pastikan PostgreSQL berjalan.'
                ]));
            } else {
                die('<div style="font-family:sans-serif;padding:2rem;background:#fff0f0;border:2px solid red;border-radius:8px;max-width:600px;margin:2rem auto">'
                    . '<h2 style="color:red">&#9888; Koneksi Database Gagal</h2>'
                    . '<p>Tidak dapat terhubung ke PostgreSQL. Silakan periksa:</p>'
                    . '<ul><li>PostgreSQL sudah berjalan (port 5432)</li>'
                    . '<li>DB_USER dan DB_PASS di <code>config.php</code> sudah benar</li>'
                    . '<li>Database <code>' . DB_NAME . '</code> sudah dibuat</li>'
                    . '<li>Ekstensi <code>pdo_pgsql</code> aktif di php.ini</li></ul>'
                    . '<p style="color:#555;font-size:0.85rem">Error: ' . htmlspecialchars($e->getMessage()) . '</p>'
                    . '</div>');
            }
        }
    }

    return $pdo;
}

function generateKodePesanan(): string {
    $db     = getDB();
    $tanggal = date('Ymd');
    $prefix  = "PKT-{$tanggal}-";

    $stmt = $db->prepare("SELECT COUNT(*) FROM pesanan WHERE kode_pesanan LIKE :prefix");
    $stmt->execute([':prefix' => $prefix . '%']);
    $count = (int) $stmt->fetchColumn();

    return $prefix . str_pad($count + 1, 5, '0', STR_PAD_LEFT);
}

function formatRupiah(float $angka): string {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function sanitize(string $input): string {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}