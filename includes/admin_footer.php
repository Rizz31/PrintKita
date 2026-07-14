</main><!-- /.pk-admin-content -->

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="<?= BASE_URL ?>assets/js/main.js"></script>

<!-- Admin Sidebar Toggle (Mobile) -->
<script>
$(document).ready(function() {
    // Toggle sidebar di mobile
    $('#sidebarToggle').on('click', function() {
        $('#adminSidebar').toggleClass('open');
    });

    // Tutup sidebar saat klik di luar (mobile)
    $(document).on('click', function(e) {
        if ($(window).width() < 992) {
            if (!$(e.target).closest('#adminSidebar, #sidebarToggle').length) {
                $('#adminSidebar').removeClass('open');
            }
        }
    });
});
</script>
</body>
</html>
