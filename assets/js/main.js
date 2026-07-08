/**
 * main.js — PrintKita Custom JavaScript (ES6+)
 * Menggunakan jQuery (via CDN) untuk AJAX & DOM manipulation
 * dan Vanilla JS untuk Intersection Observer & utilitas
 */

'use strict';

/* ============================================================
   1. INTERSECTION OBSERVER — Scroll-Triggered Animations
   ============================================================ */
const observerOptions = {
    threshold: 0.12,
    rootMargin: '0px 0px -40px 0px'
};

const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            revealObserver.unobserve(entry.target); // Fire once
        }
    });
}, observerOptions);

// Observe semua elemen dengan class pk-reveal*
document.querySelectorAll('.pk-reveal, .pk-reveal-left, .pk-reveal-right')
        .forEach(el => revealObserver.observe(el));


/* ============================================================
   2. NAVBAR — Scrolled Class & Sticky Behavior
   ============================================================ */
const $navbar = $('#mainNavbar');
$(window).on('scroll', function () {
    if ($(this).scrollTop() > 50) {
        $navbar.addClass('scrolled');
    } else {
        $navbar.removeClass('scrolled');
    }
});


/* ============================================================
   3. TOAST NOTIFICATION SYSTEM
   ============================================================ */
/**
 * showToast(message, type)
 * type: 'success' | 'danger' | 'warning' | 'info'
 */
function showToast(message, type = 'success') {
    const icons = {
        success: 'bi-check-circle-fill',
        danger:  'bi-x-circle-fill',
        warning: 'bi-exclamation-triangle-fill',
        info:    'bi-info-circle-fill'
    };

    const $toast = $(`
        <div class="pk-toast pk-toast-${type} mb-2" role="alert">
            <i class="bi ${icons[type] || icons.info} pk-toast-icon"></i>
            <span class="pk-toast-msg">${message}</span>
        </div>
    `);

    $('#toastContainer').prepend($toast);

    // Auto-dismiss setelah 3.5 detik
    setTimeout(() => {
        $toast.addClass('hide');
        setTimeout(() => $toast.remove(), 350);
    }, 3500);
}

// Export ke window agar bisa dipanggil dari halaman lain
window.showToast = showToast;


/* ============================================================
   4. CART BADGE — Update jumlah item di navbar
   ============================================================ */
/**
 * updateCartBadge(count)
 * Animasi bounce singkat saat badge diperbarui
 */
function updateCartBadge(count) {
    const $badge = $('#cartBadge');
    $badge.text(count);

    if (count > 0) {
        $badge.show();
        $badge.removeClass('bounce');
        // Trigger reflow untuk re-trigger animation
        void $badge[0].offsetWidth;
        $badge.addClass('bounce');
    } else {
        $badge.hide();
    }
}

window.updateCartBadge = updateCartBadge;


/* ============================================================
   5. TAMBAH KE KERANJANG — AJAX via jQuery
   ============================================================ */
$(document).on('click', '.pk-btn-cart-add', function () {
    const $btn     = $(this);
    const produkId = $btn.data('id');
    const nama     = $btn.data('nama');

    // Visual feedback: loading state
    const originalHtml = $btn.html();
    $btn.addClass('loading').html('<i class="bi bi-arrow-repeat spin"></i>');

    const ajaxUrl = (typeof BASE_URL !== 'undefined' ? BASE_URL : '/') + 'ajax/cart.php';
    $.ajax({
        url: ajaxUrl,
        method: 'POST',
        data: { action: 'add', produk_id: produkId },
        dataType: 'json',
        success: function (res) {
            if (res.success) {
                updateCartBadge(res.cart_count);
                showToast(`<strong>${nama}</strong> ditambahkan ke keranjang!`, 'success');
            } else {
                showToast(res.message || 'Gagal menambahkan produk.', 'danger');
            }
        },
        error: function () {
            showToast('Terjadi kesalahan. Coba lagi.', 'danger');
        },
        complete: function () {
            $btn.removeClass('loading').html(originalHtml);
        }
    });
});


/* ============================================================
   6. KERANJANG — Ubah Qty & Hapus (via AJAX)
   ============================================================ */

// Klik tombol + qty
$(document).on('click', '.pk-qty-plus', function () {
    const $row  = $(this).closest('[data-cart-row]');
    const id    = $row.data('cart-row');
    const $inp  = $row.find('.pk-qty-input');
    const newQty = parseInt($inp.val()) + 1;
    updateCartQty(id, newQty, $row);
});

// Klik tombol - qty
$(document).on('click', '.pk-qty-minus', function () {
    const $row  = $(this).closest('[data-cart-row]');
    const id    = $row.data('cart-row');
    const $inp  = $row.find('.pk-qty-input');
    const newQty = Math.max(1, parseInt($inp.val()) - 1);
    updateCartQty(id, newQty, $row);
});

// Input manual qty (saat blur)
$(document).on('change', '.pk-qty-input', function () {
    const $row  = $(this).closest('[data-cart-row]');
    const id    = $row.data('cart-row');
    const newQty = Math.max(1, parseInt($(this).val()) || 1);
    $(this).val(newQty);
    updateCartQty(id, newQty, $row);
});

/**
 * updateCartQty(produkId, qty, $row)
 * Kirim request ke server, lalu update subtotal & total di DOM
 */
function updateCartQty(produkId, qty, $row) {
    const ajaxUrl = (typeof BASE_URL !== 'undefined' ? BASE_URL : '/') + 'ajax/cart.php';
    $.ajax({
        url: ajaxUrl,
        method: 'POST',
        data: { action: 'update', produk_id: produkId, qty: qty },
        dataType: 'json',
        success: function (res) {
            if (res.success) {
                $row.find('.pk-qty-input').val(qty);
                $row.find('.pk-item-subtotal').text(res.subtotal_fmt);
                $('#cartTotal').text(res.total_fmt);
                updateCartBadge(res.cart_count);
            } else {
                showToast(res.message || 'Gagal update qty.', 'warning');
            }
        },
        error: function () {
            showToast('Terjadi kesalahan saat update.', 'danger');
        }
    });
}

// Hapus item dari keranjang
$(document).on('click', '.pk-btn-hapus-cart', function () {
    const $row  = $(this).closest('[data-cart-row]');
    const id    = $row.data('cart-row');
    const nama  = $row.find('.pk-cart-nama').text();

    if (!confirm(`Hapus "${nama}" dari keranjang?`)) return;

    const ajaxUrl = (typeof BASE_URL !== 'undefined' ? BASE_URL : '/') + 'ajax/cart.php';
    $.ajax({
        url: ajaxUrl,
        method: 'POST',
        data: { action: 'remove', produk_id: id },
        dataType: 'json',
        success: function (res) {
            if (res.success) {
                $row.fadeOut(300, function () {
                    $(this).remove();
                    $('#cartTotal').text(res.total_fmt);
                    updateCartBadge(res.cart_count);
                    if (res.cart_count === 0) {
                        $('#cartTableWrap').hide();
                        $('#cartEmpty').show();
                    }
                });
                showToast(`"${nama}" dihapus dari keranjang.`, 'info');
            } else {
                showToast(res.message || 'Gagal hapus item.', 'danger');
            }
        },
        error: function () {
            showToast('Terjadi kesalahan.', 'danger');
        }
    });
});


/* ============================================================
   7. KATALOG — Filter Kategori & Search (jQuery, tanpa reload)
   ============================================================ */
$(document).ready(function () {

    // Filter Kategori Tab
    $(document).on('click', '.pk-filter-tab', function () {
        $('.pk-filter-tab').removeClass('active');
        $(this).addClass('active');
        filterKatalog();
    });

    // Live Search
    $('#searchInput').on('input', function () {
        filterKatalog();
    });

    function filterKatalog() {
        const kategori = $('.pk-filter-tab.active').data('kategori') || 'semua';
        const keyword  = $('#searchInput').val().toLowerCase().trim();
        let visibleCount = 0;

        $('.pk-produk-item').each(function () {
            const itemKat  = $(this).data('kategori') || '';
            const itemNama = ($(this).data('nama') || '').toLowerCase();
            const itemDesc = ($(this).data('desc') || '').toLowerCase();

            const matchKat  = (kategori === 'semua' || itemKat === kategori);
            const matchKey  = (!keyword || itemNama.includes(keyword) || itemDesc.includes(keyword));

            if (matchKat && matchKey) {
                $(this).show();
                visibleCount++;
            } else {
                $(this).hide();
            }
        });

        // Tampilkan pesan jika tidak ada hasil
        if (visibleCount === 0) {
            $('#noProductMsg').show();
        } else {
            $('#noProductMsg').hide();
        }
    }

    // Sinkronisasi filter tab dari URL param (saat link katalog diklik dari footer)
    const urlParams = new URLSearchParams(window.location.search);
    const katParam  = urlParams.get('kategori');
    if (katParam) {
        const $tab = $(`.pk-filter-tab[data-kategori="${katParam}"]`);
        if ($tab.length) {
            $('.pk-filter-tab').removeClass('active');
            $tab.addClass('active');
            filterKatalog();
        }
    }


    /* ============================================================
       8. CHECKOUT FORM VALIDATION
       ============================================================ */
    $('#checkoutForm').on('submit', function (e) {
        e.preventDefault();
        let valid = true;

        // Helper: tampilkan/sembunyikan error
        function setError($field, $errEl, msg) {
            if (msg) {
                $field.addClass('is-invalid').removeClass('is-valid');
                $errEl.addClass('show').text(msg);
                valid = false;
            } else {
                $field.removeClass('is-invalid').addClass('is-valid');
                $errEl.removeClass('show').text('');
            }
        }

        const $nama = $('#checkoutNama');
        const $wa   = $('#checkoutWa');

        setError($nama, $('#errNama'),
            !$nama.val().trim() ? 'Nama lengkap wajib diisi.' :
            $nama.val().trim().length < 3 ? 'Nama minimal 3 karakter.' : '');

        setError($wa, $('#errWa'),
            !$wa.val().trim() ? 'Nomor WhatsApp wajib diisi.' :
            !/^[0-9+\-\s]{8,20}$/.test($wa.val().trim()) ? 'Format nomor WA tidak valid.' : '');

        if (valid) {
            // Submit form secara normal ke server
            this.submit();
        }
    });

    // Real-time validation (bersihkan error saat diketik)
    $('#checkoutNama, #checkoutWa').on('input', function () {
        $(this).removeClass('is-invalid is-valid');
        $('#err' + $(this).attr('id').replace('checkout', '')).removeClass('show');
    });


    /* ============================================================
       9. COUNTER ANIMATION (Admin Dashboard)
       ============================================================ */
    function animateCounter($el) {
        const target  = parseInt($el.data('target')) || 0;
        const duration = 1200; // ms
        const step     = Math.ceil(duration / Math.max(target, 1));
        let current    = 0;

        const interval = setInterval(() => {
            current += Math.ceil(target / 30);
            if (current >= target) {
                current = target;
                clearInterval(interval);
            }
            $el.text(current.toLocaleString('id-ID'));
        }, step);
    }

    // Trigger counter saat masuk viewport
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && !entry.target.dataset.counted) {
                entry.target.dataset.counted = 'true';
                animateCounter($(entry.target));
                counterObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    document.querySelectorAll('.pk-counter').forEach(el => counterObserver.observe(el));


    /* ============================================================
       10. ADMIN — AJAX Delete Produk (konfirmasi dulu)
       ============================================================ */
    $(document).on('click', '.pk-admin-delete-produk', function () {
        const id   = $(this).data('id');
        const nama = $(this).data('nama');
        if (!confirm(`Hapus produk "${nama}"? Tindakan ini tidak dapat dibatalkan.`)) return;

        const ajaxUrl = (typeof BASE_URL !== 'undefined' ? BASE_URL : '/') + 'admin/ajax/produk.php';
        $.ajax({
            url: ajaxUrl,
            method: 'POST',
            data: { action: 'delete', id: id },
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    $(`#produk-row-${id}`).fadeOut(300, function () { $(this).remove(); });
                    showToast(res.message || 'Produk berhasil dihapus.', 'success');
                } else {
                    showToast(res.message || 'Gagal menghapus produk.', 'danger');
                }
            },
            error: function () { showToast('Terjadi kesalahan server.', 'danger'); }
        });
    });

    $(document).on('change', '.pk-status-select', function () {
        const $select = $(this);
        const id      = $select.data('id');
        const status  = $select.val();

        const ajaxUrl = (typeof BASE_URL !== 'undefined' ? BASE_URL : '/') + 'admin/ajax/pesanan.php';
        $.ajax({
            url: ajaxUrl,
            method: 'POST',
            data: { action: 'update_status', id: id, status: status },
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    showToast('Status pesanan diperbarui.', 'success');
                    $select.closest('tr').attr('data-status', status);
                } else {
                    showToast(res.message || 'Gagal update status.', 'danger');
                }
            },
            error: function () { showToast('Terjadi kesalahan server.', 'danger'); }
        });
    });

    /* ============================================================
       12. ADMIN — Delete Pesanan via AJAX
       ============================================================ */
    $(document).on('click', '.pk-admin-delete-pesanan', function () {
        const id   = $(this).data('id');
        const kode = $(this).data('kode');
        if (!confirm(`Hapus pesanan "${kode}"? Semua detail item akan ikut terhapus.`)) return;

        const ajaxUrl = (typeof BASE_URL !== 'undefined' ? BASE_URL : '/') + 'admin/ajax/pesanan.php';
        $.ajax({
            url: ajaxUrl,
            method: 'POST',
            data: { action: 'delete', id: id },
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    $(`#pesanan-row-${id}`).fadeOut(300, function () { $(this).remove(); });
                    showToast(res.message || 'Pesanan berhasil dihapus.', 'success');
                } else {
                    showToast(res.message || 'Gagal menghapus pesanan.', 'danger');
                }
            },
            error: function () { showToast('Terjadi kesalahan server.', 'danger'); }
        });
    });

    /* ============================================================
       13. ADMIN — AJAX Tambah/Edit Produk via Modal
       ============================================================ */
    $('#formProduk').on('submit', function (e) {
        e.preventDefault();
        const $form = $(this);
        const $btn  = $form.find('[type=submit]');
        const originalText = $btn.html();

        $btn.html('<i class="bi bi-arrow-repeat spin"></i> Menyimpan...').prop('disabled', true);

        const ajaxUrl = (typeof BASE_URL !== 'undefined' ? BASE_URL : '/') + 'admin/ajax/produk.php';
        $.ajax({
            url: ajaxUrl,
            method: 'POST',
            data: new FormData($form[0]),
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    bootstrap.Modal.getInstance(document.getElementById('modalProduk'))?.hide();
                    showToast(res.message || 'Produk berhasil disimpan.', 'success');
                    setTimeout(() => location.reload(), 800);
                } else {
                    showToast(res.message || 'Gagal menyimpan produk.', 'danger');
                }
            },
            error: function () { showToast('Terjadi kesalahan server.', 'danger'); },
            complete: function () { $btn.html(originalText).prop('disabled', false); }
        });
    });

    // Reset form saat modal produk ditutup
    $('#modalProduk').on('hidden.bs.modal', function () {
        $('#formProduk')[0]?.reset();
        $('#formProduk #produkId').val('');
        $('#modalProdukLabel').text('Tambah Produk Baru');
        $('#gambarPreview').attr('src', '').closest('.mb-3').hide();
    });

    // Isi modal saat edit produk diklik
    $(document).on('click', '.pk-btn-edit-produk', function () {
        const data = $(this).data();
        const $form = $('#formProduk');
        $form.find('#produkId').val(data.id);
        $form.find('#produkNama').val(data.nama);
        $form.find('#produkKategori').val(data.kategori);
        $form.find('#produkDeskripsi').val(data.deskripsi);
        $form.find('#produkHarga').val(data.harga);
        $form.find('#produkSatuan').val(data.satuan);
        $form.find('#produkStok').prop('checked', data.stok == 1);
        $('#modalProdukLabel').text('Edit Produk');
        if (data.gambar) {
            $('#gambarPreview').attr('src', (typeof BASE_URL !== 'undefined' ? BASE_URL : '/') + data.gambar).closest('.mb-3').show();
        }
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalProduk')).show();
    });

    // Preview gambar saat file dipilih
    $('#produkGambar').on('change', function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = e => {
                $('#gambarPreview').attr('src', e.target.result).closest('.mb-3').show();
            };
            reader.readAsDataURL(file);
        }
    });

    // Tampilkan modal tambah produk baru
    $(document).on('click', '#btnTambahProduk', function () {
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalProduk')).show();
    });

    /* ============================================================
       14. LACAK PESANAN — Submit via AJAX
       ============================================================ */
    $('#lacakForm').on('submit', function (e) {
        e.preventDefault();
        const kode = $('#kode_pesanan').val().trim().toUpperCase();
        if (!kode) {
            showToast('Masukkan kode pesanan terlebih dahulu.', 'warning');
            return;
        }

        const ajaxUrl = (typeof BASE_URL !== 'undefined' ? BASE_URL : '/') + 'ajax/lacak.php';
        $.ajax({
            url: ajaxUrl,
            method: 'POST',
            data: { kode_pesanan: kode },
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    renderHasilLacak(res.data);
                } else {
                    $('#hasilLacak').html(`
                        <div class="alert alert-warning text-center mt-3">
                            <i class="bi bi-search me-2"></i>
                            Pesanan dengan kode <strong>${kode}</strong> tidak ditemukan.
                        </div>
                    `);
                }
            },
            error: function () { showToast('Terjadi kesalahan server.', 'danger'); }
        });
    });

    function renderHasilLacak(data) {
        const statusMap = {
            'Menunggu Konfirmasi': { step: 1, icon: 'bi-clock', badgeClass: 'pk-badge-warning' },
            'Diproses':            { step: 2, icon: 'bi-gear',  badgeClass: 'pk-badge-info' },
            'Selesai':             { step: 3, icon: 'bi-check-circle', badgeClass: 'pk-badge-success' },
            'Dibatalkan':          { step: 0, icon: 'bi-x-circle', badgeClass: 'pk-badge-danger' },
        };
        const sm    = statusMap[data.status] || statusMap['Menunggu Konfirmasi'];
        const steps = [
            { label: 'Menunggu Konfirmasi', icon: 'bi-clock' },
            { label: 'Diproses',            icon: 'bi-gear' },
            { label: 'Selesai',             icon: 'bi-check-circle' },
        ];

        let stepperHtml = '<div class="pk-stepper my-4">';
        if (data.status === 'Dibatalkan') {
            stepperHtml += `<div class="pk-step cancelled" style="flex:1;text-align:center">
                <div class="pk-step-dot"><i class="bi bi-x-circle"></i></div>
                <div class="pk-step-label text-danger">Dibatalkan</div></div>`;
        } else {
            steps.forEach((s, i) => {
                const stepNum = i + 1;
                let cls = stepNum < sm.step ? 'done' : (stepNum === sm.step ? 'active' : '');
                stepperHtml += `<div class="pk-step ${cls}">
                    <div class="pk-step-dot"><i class="bi ${s.icon}"></i></div>
                    <div class="pk-step-label">${s.label}</div></div>`;
            });
        }
        stepperHtml += '</div>';

        let itemsHtml = data.items.map(item => `
            <tr>
                <td>${item.nama_produk_snapshot}</td>
                <td class="text-center">${item.qty}</td>
                <td class="text-end">${item.subtotal_fmt}</td>
            </tr>
        `).join('');

        $('#hasilLacak').html(`
            <div class="pk-admin-card mt-4">
                <div class="pk-admin-card-header">
                    <h5><i class="bi bi-receipt me-2"></i>${data.kode_pesanan}</h5>
                    <span class="pk-badge ${sm.badgeClass}"><i class="bi ${sm.icon}"></i>${data.status}</span>
                </div>
                <div class="pk-admin-card-body">
                    ${stepperHtml}
                    <table class="table table-sm">
                        <thead><tr><th>Produk</th><th class="text-center">Qty</th><th class="text-end">Subtotal</th></tr></thead>
                        <tbody>${itemsHtml}</tbody>
                        <tfoot>
                            <tr class="fw-bold">
                                <td colspan="2">Total</td>
                                <td class="text-end pk-text-red">${data.total_fmt}</td>
                            </tr>
                        </tfoot>
                    </table>
                    <hr>
                    <p class="mb-1 small text-muted"><i class="bi bi-person me-1"></i>${data.nama_pelanggan}</p>
                    <p class="mb-0 small text-muted"><i class="bi bi-calendar me-1"></i>Order: ${data.created_at}</p>
                </div>
            </div>
        `);
    }

}); // end $(document).ready


/* ============================================================
   15. CSS Spin Utility (untuk loading spinner)
   ============================================================ */
const styleEl = document.createElement('style');
styleEl.textContent = `
  .spin { animation: pkSpin 0.8s linear infinite; display: inline-block; }
  @keyframes pkSpin { to { transform: rotate(360deg); } }
`;
document.head.appendChild(styleEl);
