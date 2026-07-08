<?php
/**
 * admin/login.php — Halaman Login Admin
 * Verifikasi username + password dengan password_verify() (bcrypt).
 */
require_once __DIR__ . '/../config.php';

// Jika sudah login, redirect ke dashboard
if (!empty($_SESSION['admin_id'])) {
    header('Location: ' . BASE_URL . 'admin/dashboard.php');
    exit;
}

$error = '';

// Proses form login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = 'Username dan password wajib diisi.';
    } else {
        $db   = getDB();
        // Cari admin berdasarkan username
        $stmt = $db->prepare("SELECT id, username, password FROM admin WHERE username = :username");
        $stmt->execute([':username' => $username]);
        $admin = $stmt->fetch();

        // Verifikasi password dengan bcrypt
        if ($admin && password_verify($password, $admin['password'])) {
            // Login berhasil — simpan ke session
            $_SESSION['admin_id']       = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            header('Location: ' . BASE_URL . 'admin/dashboard.php');
            exit;
        } else {
            $error = 'Username atau password salah. Silakan coba lagi.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
<div class="pk-admin-login-bg">
    <div class="pk-login-card">

        <!-- Logo -->
        <div class="text-center mb-4">
            <div class="pk-logo-icon mx-auto mb-3" style="width:56px;height:56px;font-size:1.5rem">
                <i class="bi bi-printer-fill"></i>
            </div>
            <h1 class="pk-font-outfit fw-800" style="font-size:1.6rem;color:var(--pk-dark)">
                Admin <span style="color:var(--pk-red)">PrintKita</span>
            </h1>
            <p class="text-muted" style="font-size:.875rem">Masuk untuk mengelola produk &amp; pesanan</p>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-danger mb-4 d-flex align-items-center gap-2" style="font-size:.875rem;border-radius:var(--pk-radius-sm)">
            <i class="bi bi-exclamation-circle-fill"></i>
            <?= sanitize($error) ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>admin/login.php">
            <!-- Username -->
            <div class="mb-3">
                <label for="loginUsername" class="pk-form-label">Username</label>
                <div style="position:relative">
                    <i class="bi bi-person" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--pk-gray-400)"></i>
                    <input type="text" id="loginUsername" name="username"
                           class="pk-form-control" style="padding-left:38px"
                           placeholder="admin"
                           value="<?= sanitize($_POST['username'] ?? '') ?>"
                           required autocomplete="username">
                </div>
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label for="loginPassword" class="pk-form-label">Password</label>
                <div style="position:relative">
                    <i class="bi bi-lock" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--pk-gray-400)"></i>
                    <input type="password" id="loginPassword" name="password"
                           class="pk-form-control" style="padding-left:38px"
                           placeholder="••••••••"
                           required autocomplete="current-password">
                    <!-- Toggle show/hide password -->
                    <button type="button" id="togglePass"
                            style="position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--pk-gray-400);cursor:pointer;padding:0">
                        <i class="bi bi-eye" id="togglePassIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="pk-btn-primary">
                <i class="bi bi-box-arrow-in-right"></i> Masuk ke Panel Admin
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="<?= BASE_URL ?>index.php" style="color:var(--pk-gray-400);font-size:.82rem">
                <i class="bi bi-arrow-left me-1"></i>Kembali ke Website
            </a>
        </div>

        <div class="text-center mt-3" style="color:var(--pk-gray-400);font-size:.78rem">
            Default: <code>antok</code> / <code>antookedeh</code>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
// Toggle show/hide password
$('#togglePass').on('click', function() {
    const $input = $('#loginPassword');
    const $icon  = $('#togglePassIcon');
    if ($input.attr('type') === 'password') {
        $input.attr('type', 'text');
        $icon.removeClass('bi-eye').addClass('bi-eye-slash');
    } else {
        $input.attr('type', 'password');
        $icon.removeClass('bi-eye-slash').addClass('bi-eye');
    }
});
</script>
</body>
</html>
