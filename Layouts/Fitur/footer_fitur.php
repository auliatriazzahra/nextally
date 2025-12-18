<?php
// Pastikan basePath selalu ada
if (!isset($basePath)) {
    $basePath = "../../";
}
?>

<footer class="fitur-footer">
    <div class="footer-container">

        <!-- BRAND -->
        <div class="footer-brand">
            <a href="<?= $basePath ?>page/Main/index.php" class="footer-logo">
                <img src="<?= $basePath ?>assets/img/Logo.png" alt="Logo">
                <span class="footer-logo-text">Nextally</span>
            </a>
        </div>

        <!-- DESKRIPSI -->
        <p class="footer-desc">
            Platform untuk menemukan partner gaming terbaikmu.
        </p>

        <!-- MENU -->
        <nav class="footer-menu">
            <a href="<?= $basePath ?>page/Fitur/cari_pemain.php">Cari Pemain</a>
            <a href="<?= $basePath ?>page/Fitur/chat.php">Chat</a>
            <a href="<?= $basePath ?>page/Fitur/filter.php">Filter</a>
            <a href="<?= $basePath ?>page/Fitur/profile.php">Profil</a>
        </nav>

        <div class="footer-legal">© 2025 Nextally — Kelompok 10.</div>

    </div>
</footer>

<!-- JS (Sudah Terhubung) -->
<script src="<?= $basePath ?>assets/fitur/js_fitur.js"></script>

</body>
</html>
