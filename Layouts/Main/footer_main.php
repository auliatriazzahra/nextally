<?php
// Hitung basePath hanya jika belum dihitung (jaga-jaga)
if (!isset($basePath)) {

    $path = dirname($_SERVER['PHP_SELF']);

    if (preg_match('#/page/(Main|Pages)#', $path)) {
        $basePath = '../..';
    } elseif (preg_match('#/Layouts/(Main|Page)#', $path)) {
        $basePath = '..';
    } else {
        $basePath = '.';
    }
}
?>

<footer class="footer">
  <div class="footer-container">

    <!-- Brand -->
    <div class="footer-brand">
      <a href="<?= $basePath ?>/page/Main/index.php" class="logo" aria-label="Nextally — Beranda">
        <img src="<?= $basePath ?>/assets/img/Logo.png" alt="Logo Nextally" />
        <span>Nextally</span>
      </a>
    </div>

    <!-- Desc (Punk Hazard Theme) -->
    <p class="footer-desc">
      Platform untuk menemukan partner gaming terbaikmu.
    </p>

    <!-- Menu -->
    <nav class="footer-menu">
      <a href="<?= $basePath ?>/page/Main/index.php">Beranda</a>
      <a href="<?= $basePath ?>/page/Main/about.php">Tentang</a>
      <a href="<?= $basePath ?>/page/Main/services.php">Layanan</a>
      <a href="<?= $basePath ?>/page/Main/contact.php">Kontak</a>
    </nav>

    <!-- Copyright -->
    <div class="footer-legal">
      © <?= date('Y') ?> <span class="brand">Nextally</span> — Dibuat oleh Kelompok 10.
    </div>

  </div>
</footer>

<!-- JavaScript Utama (dipanggil hanya sekali di akhir halaman) -->
<script src="<?= $basePath ?>/assets/Javascript/script.js"></script>


</body>
</html>
