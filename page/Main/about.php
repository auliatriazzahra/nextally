<?php
session_start();
?>
<?php include __DIR__ . '/../../Layouts/Main/header_main.php'; ?>

<main class="about container">

  <!-- HERO SECTION -->
  <section class="hero about-hero fade-up">
    <div class="hero-content">
      <h1 class="hero-title">
        Kenali Lebih Dekat <span>Nextally</span>
      </h1>
      <p class="hero-subtitle">
        Nextally adalah platform yang mempertemukan para gamer dari seluruh Indonesia untuk bermain,
        berkolaborasi, dan berkembang bersama. Kami percaya bahwa permainan terbaik berawal dari
        tim yang solid dan semangat yang sama.
      </p>
    </div>
  </section>

  <!-- ABOUT GRID -->
  <section class="about-grid fade-up">

    <article class="about-card hover-glow">
      <div class="icon">🎯</div>
      <h2>Misi Kami</h2>
      <p>
        Menghubungkan gamer dari berbagai daerah untuk menemukan rekan bermain yang tepat,
        membangun komunitas positif, dan berkembang menuju level permainan yang lebih tinggi.
      </p>
    </article>

    <article class="about-card hover-glow">
      <div class="icon">💡</div>
      <h2>Visi Kami</h2>
      <p>
        Mewujudkan ekosistem gaming yang sehat, kompetitif, dan solid. Nextally ingin menjadi
        wadah utama bagi gamer untuk bermain, berinteraksi, dan membangun hubungan baru.
      </p>
    </article>

    <article class="about-card hover-glow">
      <div class="icon">🤝</div>
      <h2>Nilai Kami</h2>
      <p>
        Kami menjunjung sportivitas, komunikasi yang baik, dan rasa saling menghargai.
        Bagi kami, kemenangan sesungguhnya adalah kebersamaan.
      </p>
    </article>

  </section>

<section class="about-cta center" style="margin-top:3.5rem; margin-bottom:4rem; border-radius:80px; padding:0.5rem; box-shadow:0 8px 12px;">
            <h3 class="hero-title" style="font-size:1.8rem; margin: bottom 1.5rem; margin-top: 2.5rem;">
    💬 Siap Bergabung dengan Komunitas Kami?</h3>
  <p class="small">Temukan partner bermain yang sefrekuensi dan mulai perjalanan kemenanganmu.</p>

  <div class="hero-buttons" style="margin-top:1.5rem; margin-bottom: 2.5rem;">
    <?php if (!isset($_SESSION['user_id'])): ?>
      <a href="register.php" class="btn primary">Gabung Sekarang</a>
      <a href="login.php" class="btn outline">Sudah Punya Akun</a>
    <?php else: ?>
      <a href="../Pages/Profile.php" class="btn primary">Masuk ke Profil</a>
    <?php endif; ?>
  </div>
</section>

</main>

<?php include __DIR__ . '/../../Layouts/Main/footer_main.php'; ?>
