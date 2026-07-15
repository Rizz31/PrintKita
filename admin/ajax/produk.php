<?php
// Pada Posisi ini peran dari CRUD sangat berguna untuk mengelola produk dengan cara melakukan update status, hapus produk, dan get detail produk.
// yang diambil dari admin/produk.php via jQuery AJAX

require_once __DIR__ . '/../../config.php';

header('Content-Type: application/json; charset=UTF-8');

// Proses Proteksi: Jadi hanya admin yang sudah login yang bisa masuk ke halaman admin
if (empty($_SESSION['admin_id'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Akses ditolak. Silakan login ulang.']);
    exit;
}

// Proses Hanya POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

$action = $_POST['action'] ?? '';
$db     = getDB();

switch ($action) {

    // Menyimpan Produk (Tambah atau Edit)
    case 'save':
        $id          = (int)   ($_POST['id']           ?? 0);
        $namaProduk  = trim(         $_POST['nama_produk']  ?? '');
        $kategori    = trim(         $_POST['kategori']     ?? '');
        $deskripsi   = trim(         $_POST['deskripsi']    ?? '');
        $harga       = (float) ($_POST['harga']         ?? 0);
        $satuan      = trim(         $_POST['satuan']       ?? '');
        $stokAktif   = isset($_POST['stok_aktif']) ? true : false;

        // Men-Validasi dasar
        if (empty($namaProduk) || empty($kategori) || $harga <= 0 || empty($satuan)) {
            echo json_encode(['success' => false, 'message' => 'Data produk tidak lengkap.']);
            exit;
        }

        // Men-Validasi kategori dengan nilai yang diizinkan
        $allowedKat = ['Kartu Nama','Banner & Spanduk','Stiker','Undangan','Dokumen & Fotocopy','Merchandise'];
        if (!in_array($kategori, $allowedKat)) {
            echo json_encode(['success' => false, 'message' => 'Kategori tidak valid.']);
            exit;
        }

        // Proses upload gambar (jika ada file baru)
        $gambarPath = null;
        if (!empty($_FILES['gambar']['name'])) {
            $file     = $_FILES['gambar'];
            $maxSize  = 2 * 1024 * 1024; // 2MB
            $allowExt = ['jpg','jpeg','png','webp'];
            $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if ($file['size'] > $maxSize) {
                echo json_encode(['success' => false, 'message' => 'Ukuran gambar melebihi 2MB.']);
                exit;
            }
            if (!in_array($ext, $allowExt)) {
                echo json_encode(['success' => false, 'message' => 'Format gambar tidak valid (JPG, PNG, WEBP).']);
                exit;
            }

            // Simpan ke folder uploads
            $uploadDir = __DIR__ . '/../../assets/uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $fileName   = 'produk_' . time() . '_' . uniqid() . '.' . $ext;
            $uploadPath = $uploadDir . $fileName;

            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                $gambarPath = 'assets/uploads/' . $fileName;
            } else {
                echo json_encode(['success' => false, 'message' => 'Gagal menyimpan file gambar.']);
                exit;
            }
        }

        if ($id > 0) {
            // UPDATE produk yang sudah ada 
            if ($gambarPath) {
                // Hapus gambar lama jika ada dan ada gambar baru
                $stmtOld = $db->prepare("SELECT gambar FROM produk WHERE id = :id");
                $stmtOld->execute([':id' => $id]);
                $oldGambar = $stmtOld->fetchColumn();
                if ($oldGambar && file_exists(__DIR__ . '/../../' . $oldGambar)) {
                    @unlink(__DIR__ . '/../../' . $oldGambar);
                }

                $stmt = $db->prepare("
                    UPDATE produk
                    SET nama_produk = :nama, kategori = :kat, deskripsi = :desc,
                        harga = :harga, satuan = :satuan, stok_aktif = :stok,
                        gambar = :gambar, updated_at = CURRENT_TIMESTAMP
                    WHERE id = :id
                ");
                $stmt->execute([
                    ':nama'   => $namaProduk, ':kat'    => $kategori, ':desc' => $deskripsi,
                    ':harga'  => $harga,      ':satuan' => $satuan,   ':stok' => $stokAktif,
                    ':gambar' => $gambarPath, ':id'     => $id,
                ]);
            } else {
                $stmt = $db->prepare("
                    UPDATE produk
                    SET nama_produk = :nama, kategori = :kat, deskripsi = :desc,
                        harga = :harga, satuan = :satuan, stok_aktif = :stok,
                        updated_at = CURRENT_TIMESTAMP
                    WHERE id = :id
                ");
                $stmt->execute([
                    ':nama'   => $namaProduk, ':kat'    => $kategori, ':desc' => $deskripsi,
                    ':harga'  => $harga,      ':satuan' => $satuan,   ':stok' => $stokAktif,
                    ':id'     => $id,
                ]);
            }
            echo json_encode(['success' => true, 'message' => 'Produk berhasil diperbarui.']);

        } else {
            // INSERT produk baru
            $stmt = $db->prepare("
                INSERT INTO produk (nama_produk, kategori, deskripsi, harga, satuan, stok_aktif, gambar)
                VALUES (:nama, :kat, :desc, :harga, :satuan, :stok, :gambar)
            ");
            $stmt->execute([
                ':nama'   => $namaProduk, ':kat'    => $kategori, ':desc'  => $deskripsi,
                ':harga'  => $harga,      ':satuan' => $satuan,   ':stok'  => $stokAktif,
                ':gambar' => $gambarPath,
            ]);
            echo json_encode(['success' => true, 'message' => 'Produk baru berhasil ditambahkan.']);
        }
        break;

    //  HAPUS PRODUK 
    case 'delete':
        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) {
            echo json_encode(['success' => false, 'message' => 'ID tidak valid.']);
            exit;
        }

        // Hapus gambar file-nya juga
        $stmtGambar = $db->prepare("SELECT gambar FROM produk WHERE id = :id");
        $stmtGambar->execute([':id' => $id]);
        $gambar = $stmtGambar->fetchColumn();
        if ($gambar && file_exists(__DIR__ . '/../../' . $gambar)) {
            @unlink(__DIR__ . '/../../' . $gambar);
        }

        // Hapus dari database
        $stmt = $db->prepare("DELETE FROM produk WHERE id = :id");
        $stmt->execute([':id' => $id]);

        echo json_encode(['success' => true, 'message' => 'Produk berhasil dihapus.']);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Action tidak dikenal.']);
        break;
}
