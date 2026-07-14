<!-- ========== FOOTER ========== -->
<footer class="pk-footer">
    <div class="container">
        <div class="row g-4">
            <!-- Brand -->
            <div class="col-lg-4 col-md-6">
                <div class="pk-footer-brand">
                    <div class="pk-logo-icon" style="width:40px;height:40px;font-size:1.1rem">
                        <i class="bi bi-printer-fill"></i>
                    </div>
                    <span class="pk-logo-text" style="font-size:1.2rem">
                        Print<span class="pk-logo-accent">Kita</span>
                    </span>
                </div>
                <p class="pk-footer-desc">
                    Solusi percetakan digital terpercaya untuk UMKM Indonesia.
                    Kualitas premium, harga bersahabat, proses cepat.
                </p>
                <div class="pk-footer-social">
                    <a href="https://wa.me/<?= WHATSAPP_NUMBER ?>" target="_blank" rel="noopener" title="WhatsApp">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                    <a href="#" title="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" title="Facebook"><i class="bi bi-facebook"></i></a>
                </div>
            </div>

            <!-- Navigasi -->
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="pk-footer-title">Navigasi</h6>
                <ul class="pk-footer-links">
                    <li><a href="<?= BASE_URL ?>index.php">Beranda</a></li>
                    <li><a href="<?= BASE_URL ?>katalog.php">Katalog Produk</a></li>
                    <li><a href="<?= BASE_URL ?>keranjang.php">Keranjang</a></li>
                    <li><a href="<?= BASE_URL ?>lacak-pesanan.php">Lacak Pesanan</a></li>
                </ul>
            </div>

            <!-- Layanan -->
            <div class="col-lg-3 col-md-6 col-6">
                <h6 class="pk-footer-title">Layanan Cetak</h6>
                <ul class="pk-footer-links">
                    <li><a href="<?= BASE_URL ?>katalog.php?kategori=Kartu+Nama">Kartu Nama</a></li>
                    <li><a href="<?= BASE_URL ?>katalog.php?kategori=Banner+%26+Spanduk">Banner & Spanduk</a></li>
                    <li><a href="<?= BASE_URL ?>katalog.php?kategori=Stiker">Stiker</a></li>
                    <li><a href="<?= BASE_URL ?>katalog.php?kategori=Undangan">Undangan</a></li>
                    <li><a href="<?= BASE_URL ?>katalog.php?kategori=Merchandise">Merchandise</a></li>
                </ul>
            </div>

            <!-- Kontak -->
            <div class="col-lg-3 col-md-6">
                <h6 class="pk-footer-title">Hubungi Kami</h6>
                <ul class="pk-footer-links pk-footer-contact">
                    <li>
                        <i class="bi bi-whatsapp" style="color:#25D366"></i>
                        <a href="https://wa.me/<?= WHATSAPP_NUMBER ?>" target="_blank" rel="noopener">
                            +62 812-3456-7890
                        </a>
                    </li>
                    <li>
                        <i class="bi bi-envelope"></i>
                        <a href="mailto:halo@printkita.id">halo@printkita.id</a>
                    </li>
                    <li>
                        <i class="bi bi-geo-alt"></i>
                        <span>Jl. Percetakan No. 1, Surabaya</span>
                    </li>
                    <li>
                        <i class="bi bi-clock"></i>
                        <span>Sen–Sab, 08.00–17.00 WIB</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="pk-footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= SITE_NAME ?> — Percetakan Digital Terpercaya.</p>
            <p style="font-size:.75rem;color:var(--pk-gray-500)">
                Dibuat untuk tugas Internet Programming
            </p>
        </div>
    </div>
</footer>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="<?= BASE_URL ?>assets/js/main.js"></script>

<!-- Mobile Menu Toggle Script -->
<script>
$('#mobileToggle').on('click', function() {
    $('#mobileMenu').toggleClass('open');
    const $icon = $(this).find('i');
    if ($('#mobileMenu').hasClass('open')) {
        $icon.removeClass('bi-list').addClass('bi-x-lg');
    } else {
        $icon.removeClass('bi-x-lg').addClass('bi-list');
    }
});
</script>
</body>
</html>
