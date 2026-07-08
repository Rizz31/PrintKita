<?php
/**
 * footer.php - Footer halaman publik SinarFC
 */
require_once __DIR__ . '/../config.php';
?>

    <!-- Toast Container untuk Sistem Notifikasi Toast -->
    <div id="toastContainer"></div>

    <!-- ========== FOOTER ========== -->
    <footer style="background-color: var(--pk-dark); color: rgba(255,255,255,0.7); padding: 60px 0 20px; border-top: 5px solid var(--pk-red)">
        <div class="container">
            <div class="row g-4">
                <!-- Info Bisnis -->
                <div class="col-lg-4 col-md-6">
                    <h5 class="pk-font-outfit fw-800 text-white mb-3" style="letter-spacing: 0.5px;">
                        <i class="bi bi-printer-fill me-2" style="color:var(--pk-red)"></i><?= SITE_NAME ?>
                    </h5>
                    <p style="font-size: 0.88rem; line-height: 1.6; margin-bottom: 20px;">
                        <?= SITE_TAGLINE ?>. Kami menyediakan jasa cetak digital berkualitas premium dengan proses yang cepat dan harga bersahabat untuk menunjang bisnis UMKM Anda.
                    </p>
                    <div style="display: flex; gap: 10px;">
                        <a href="https://wa.me/<?= WHATSAPP_NUMBER ?>?text=<?= urlencode(WHATSAPP_TEXT) ?>" target="_blank" style="width: 36px; height: 36px; border-radius: 50%; background-color: rgba(255,255,255,0.08); display: flex; align-items: center; justify-content: center; color: #fff; transition: var(--pk-transition)" onmouseover="this.style.backgroundColor='var(--pk-red)'" onmouseout="this.style.backgroundColor='rgba(255,255,255,0.08)'">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                        <a href="mailto:<?= SITE_EMAIL ?>" style="width: 36px; height: 36px; border-radius: 50%; background-color: rgba(255,255,255,0.08); display: flex; align-items: center; justify-content: center; color: #fff; transition: var(--pk-transition)" onmouseover="this.style.backgroundColor='var(--pk-red)'" onmouseout="this.style.backgroundColor='rgba(255,255,255,0.08)'">
                            <i class="bi bi-envelope"></i>
                        </a>
                    </div>
                </div>

                <!-- Link Cepat -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="pk-font-outfit fw-700 text-white mb-3" style="font-size: 1.05rem;">Layanan</h5>
                    <ul class="list-unstyled" style="font-size: 0.88rem; display: flex; flex-direction: column; gap: 8px;">
                        <li><a href="<?= BASE_URL ?>katalog.php" style="color: rgba(255,255,255,0.7); text-decoration: none; transition: var(--pk-transition)" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,0.7)'">Katalog Produk</a></li>
                        <li><a href="<?= BASE_URL ?>keranjang.php" style="color: rgba(255,255,255,0.7); text-decoration: none; transition: var(--pk-transition)" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,0.7)'">Keranjang Belanja</a></li>
                        <li><a href="<?= BASE_URL ?>lacak-pesanan.php" style="color: rgba(255,255,255,0.7); text-decoration: none; transition: var(--pk-transition)" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,0.7)'">Lacak Pesanan</a></li>
                    </ul>
                </div>

                <!-- Kategori Populer -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="pk-font-outfit fw-700 text-white mb-3" style="font-size: 1.05rem;">Kategori</h5>
                    <ul class="list-unstyled" style="font-size: 0.88rem; display: flex; flex-direction: column; gap: 8px;">
                        <li><a href="<?= BASE_URL ?>katalog.php?kategori=Kartu+Nama" style="color: rgba(255,255,255,0.7); text-decoration: none; transition: var(--pk-transition)" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,0.7)'">Kartu Nama</a></li>
                        <li><a href="<?= BASE_URL ?>katalog.php?kategori=Banner+%26+Spanduk" style="color: rgba(255,255,255,0.7); text-decoration: none; transition: var(--pk-transition)" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,0.7)'">Banner & Spanduk</a></li>
                        <li><a href="<?= BASE_URL ?>katalog.php?kategori=Stiker" style="color: rgba(255,255,255,0.7); text-decoration: none; transition: var(--pk-transition)" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,0.7)'">Stiker Cetak</a></li>
                        <li><a href="<?= BASE_URL ?>katalog.php?kategori=Undangan" style="color: rgba(255,255,255,0.7); text-decoration: none; transition: var(--pk-transition)" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,0.7)'">Undangan</a></li>
                    </ul>
                </div>

                <!-- Hubungi Kami -->
                <div class="col-lg-4 col-md-6">
                    <h5 class="pk-font-outfit fw-700 text-white mb-3" style="font-size: 1.05rem;">Hubungi Kami</h5>
                    <ul class="list-unstyled" style="font-size: 0.88rem; display: flex; flex-direction: column; gap: 12px; color: rgba(255,255,255,0.7);">
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-geo-alt-fill text-white mt-1"></i>
                            <span><?= SITE_ADDRESS ?></span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-whatsapp text-white"></i>
                            <a href="https://wa.me/<?= WHATSAPP_NUMBER ?>" target="_blank" style="color: rgba(255,255,255,0.7); text-decoration: none; transition: var(--pk-transition)" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,0.7)'">
                                +<?= WHATSAPP_NUMBER ?>
                            </a>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-envelope-fill text-white"></i>
                            <a href="mailto:<?= SITE_EMAIL ?>" style="color: rgba(255,255,255,0.7); text-decoration: none; transition: var(--pk-transition)" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,0.7)'">
                                <?= SITE_EMAIL ?>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <hr style="border-color: rgba(255,255,255,0.15); margin: 40px 0 20px;">

            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start" style="font-size: 0.8rem;">
                    &copy; <?= date('Y') ?> <?= SITE_NAME ?>. Hak Cipta Dilindungi.
                </div>
                <div class="col-md-6 text-center text-md-end mt-2 mt-md-0" style="font-size: 0.8rem;">
                    Dibuat untuk Tugas Internet Programming
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap Bundle JS via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery via CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Custom Main JS -->
    <script src="<?= BASE_URL ?>assets/js/main.js"></script>
</body>
</html>
