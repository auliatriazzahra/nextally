<?php
session_start();
?>
<?php include __DIR__ . '/../../Layouts/Main/header_main.php'; ?>

<main class="services container">

    <!-- HERO -->
    <section class="hero fade-up">
        <div class="hero-content">
            <h1 class="hero-title">
                Layanan <span>Nextally</span>
            </h1>
            <p class="hero-subtitle">
                Kami hadir untuk menghubungkan gamer di seluruh Indonesia agar dapat membangun tim
                yang solid, komunikasi yang efektif, dan pengalaman bermain yang menyenangkan.
            </p>
        </div>
    </section>

    <section class="services-grid" style="grid-template-columns: repeat(2, 1fr);">

      <article class="service-card">
        <div class="icon">🎯</div>
        <h2>Berdasarkan Role</h2>
        <p>
          Temukan pemain sesuai role favoritmu seperti Tank, Support, atau DPS. Sistem pencarian ini membantu kamu membangun tim impian.
        </p>

        <?php if (isset($_SESSION['user_id'])): ?>
          <a href="../Pages/cari_pemain.php" class="cta-ghost">Coba Sekarang</a>
        <?php else: ?>
          <a href="../Main/login.php" class="cta-ghost">Login Untuk Mengakses</a>
        <?php endif; ?>
      </article>

      <article class="service-card">
        <div class="icon">⚙️</div>
        <h2>Filter Rank dan Region</h2>
        <p>
          Main lebih seru dengan pemain yang memiliki rank dan wilayah yang sama. Gunakan filter pintar untuk pengalaman kompetitif yang lebih seimbang.
        </p>

        <?php if (isset($_SESSION['user_id'])): ?>
          <a href="../Pages/filter.php" class="cta-ghost">Gunakan Filter</a>
        <?php else: ?>
          <a href="../Main/login.php" class="cta-ghost">Login Untuk Mengakses</a>
        <?php endif; ?>
      </article>

      <article class="service-card">
        <div class="icon">💬</div>
        <h2>Chat dan Jadwal</h2>
        <p>
          Komunikasi adalah kunci kemenangan. Gunakan fitur chat untuk diskusi strategi, atur jadwal, atau ngobrol santai.
        </p>

        <?php if (isset($_SESSION['user_id'])): ?>
          <a href="../Pages/chat.php" class="cta-ghost">Buka Chat</a>
        <?php else: ?>
          <a href="../Main/login.php" class="cta-ghost">Login Untuk Mengakses</a>
        <?php endif; ?>
      </article>

      <article class="service-card">
        <div class="icon">👤</div>
        <h2>Profil Pemain</h2>
        <p>
          Tampilkan gaya bermainmu melalui profil yang menarik. Pemain lain dapat melihat kemampuanmu dan mengajakmu bergabung ke dalam tim.
        </p>

        <?php if (isset($_SESSION['user_id'])): ?>
          <a href="../Pages/Profile.php" class="cta-ghost">Lihat Profil</a>
        <?php else: ?>
          <a href="../Main/login.php" class="cta-ghost">Login Untuk Mengakses</a>
        <?php endif; ?>
      </article>

    </section>

    <section class="services-cta center" style="margin-top:3.5rem; margin-bottom:4rem; border-radius: 80px; padding: 2.5rem; box-shadow:0 8px 12px ;">
      <h3 class="hero-title" style="font-size:1.9rem;">Siap Naik Level Dengan Tim Baru?</h3>
       <p class="small" style="margin-top:.5rem;">
         Semua fitur ini dirancang agar kamu dapat menemukan teman bermain yang cocok dan membuat pengalaman gaming lebih seru.
       </p>

     <div class="hero-buttons" style="margin-top:1.5rem; margin-bottom: .5rem;">
       <?php if (!isset($_SESSION['user_id'])): ?>
          <a href="../Main/register.php" class="btn primary">Daftar Sekarang</a>
           <a href="../Main/login.php" class="btn outline">Masuk</a>
     <?php else: ?>
          <a href="../Pages/cari_pemain.php" class="btn primary">Mulai Bermain</a>
     <?php endif; ?>
     </div>
   </section>


  </main>

  <!-- Footer -->
  <?php include __DIR__ . '/../../Layouts/Main/footer_main.php'; ?>

</body>
</html>
