<?php
// 
//   lacak-pesanan.php — Lacak Status Pesanan
//   Input kode pesanan → tampilkan status + detail item via AJAX jQuery
//   atau langsung query dari URL param (jika redirect dari sukses.php)
//  
require_once __DIR__ . '/config.php';

$pageTitle = 'Lacak Pesanan';

// Ambil kode dari URL param jika ada (redirect dari halaman sukses)
$kodeAwal = strtoupper(trim($_GET['kode'] ?? ''));

include __DIR__ . '/includes/header.php';
?>

<!-- Page Header -->
<div class="pk-page-header">
    <div class="container">
        <h1><i class="bi bi-search me-2"></i>Lacak Pesanan</h1>
        <div class="pk-breadcrumb">
            <a href="<?= BASE_URL ?>index.php">Beranda</a>
            <span><i class="bi bi-chevron-right" style="font-size:.7rem"></i></span>
            <span class="active">Lacak Pesanan</span>
        </div>
    </div>
</div>

<section class="pk-section pk-section-gray">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <!-- Form Lacak -->
                <div class="pk-admin-card mb-4 pk-reveal">
                    <div class="pk-admin-card-header">
                        <h5><i class="bi bi-receipt me-2"></i>Cek Status Pesanan</h5>
                    </div>
                    <div class="pk-admin-card-body">
                        <p class="text-muted mb-4" style="font-size:.9rem">
                            Masukkan kode pesanan yang Anda terima setelah checkout.<br>
                            Format: <code style="color:var(--pk-red)">PKT-YYYYMMDD-NNNNN</code>
                        </p>
                        <form id="lacakForm">
                            <div style="display:flex;gap:10px;flex-wrap:wrap">
                                <input type="text"
                                       id="kode_pesanan"
                                       name="kode_pesanan"
                                       class="pk-form-control"
                                       style="flex:1;text-transform:uppercase;letter-spacing:1px;font-family:'Outfit',monospace;font-weight:700"
                                       placeholder="PKT-20260708-00001"
                                       value="<?= sanitize($kodeAwal) ?>"
                                       maxlength="20"
                                       autocomplete="off">
                                <button type="submit" class="pk-btn-primary" style="width:auto;padding:11px 24px">
                                    <i class="bi bi-search"></i> Lacak
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Hasil Lacak (diisi oleh JavaScript) -->
                <div id="hasilLacak"></div>

            </div>
        </div>
    </div>
</section>

<?php if (!empty($kodeAwal)): ?>
<!-- Auto-trigger lacak jika ada kode dari URL param -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Trigger submit form setelah halaman dan jQuery siap
    setTimeout(function() {
        $('#lacakForm').trigger('submit');
    }, 300);
});
</script>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
