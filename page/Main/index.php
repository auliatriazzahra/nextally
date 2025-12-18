<?php
session_start();
?>
<?php include __DIR__ . '/../../Layouts/Main/header_main.php'; ?>

<main>

<!-- HERO SECTION -->
<section class="hero container fade-up">
    <div class="hero-content">
        <h1 class="hero-title">
            Cari Teman Mabar yang <span>‘Klik’</span>? Di Sini Tempatnya!
        </h1>

        <p class="hero-subtitle">
            Temukan koneksi yang presisi. Saring pencarian berdasarkan 
            <strong>game</strong>, <strong>role</strong>, dan <strong>rank</strong>.
            Bangun aliansi impianmu, atur jadwal scrim rutin, dan bentuk tim terbaikmu.
        </p>

        <div class="hero-buttons">
            <?php if (empty($_SESSION['user_id'])): ?>
                <a class="btn secondary" href="../Main/register.php">Gabung Sekarang</a>
                  <a class="btn secondary" href="../Main/login.php">Sudah Punya Akun</a>
              <?php else: ?>
                <a class="btn secondary" href="../Pages/Profile.php">Lihat Profil</a>
                <a class="btn secondary" href="../logout.php">Keluar</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- FITUR SECTION -->
<!-- FITUR SECTION -->
<section class="features-section container fade-up">
    <h2 class="section-title center">✨ Fitur Unggulan Nextally</h2>

    <div class="features">

        <!-- FITUR ROLE -->
        <article class="feature-card hover-glow fade-up">
            <h3>🎯 Berdasarkan Role</h3>
            <p>
                Tentukan spesialisasimu sebagai pelindung, mesin serang, atau pengatur strategi. 
                Temukan rekan yang sesuai gaya bermainmu.
            </p>
            <?php if (empty($_SESSION['user_id'])): ?>
                <a href="../Main/login.php" class="btn secondary">Login untuk Akses</a>
            <?php else: ?>
                <a href="../Pages/cari_pemain.php" class="btn secondary">Cari Role Pemain</a>
            <?php endif; ?>
        </article>

        <!-- FITUR FILTER -->
        <article class="feature-card hover-glow fade-up">
            <h3>⚙️ Filter Rank dan Region</h3>
            <p>
                Saring pemain berdasarkan peringkat dan wilayah agar permainan lebih stabil 
                dan kerja sama semakin optimal.
            </p>
            <?php if (empty($_SESSION['user_id'])): ?>
                <a href="../Main/login.php" class="btn secondary">Login untuk Akses</a>
            <?php else: ?>
                <a href="../Pages/filter.php" class="btn secondary">Filter Sekarang</a>
            <?php endif; ?>
        </article>

        <!-- FITUR CHAT -->
        <article class="feature-card hover-glow fade-up">
            <h3>💬 Chat dan Jadwal</h3>
            <p>
                Komunikasi dan penjadwalan lebih mudah. Atur scrim dan match dengan timmu 
                untuk hasil yang maksimal.
            </p>
            <?php if (empty($_SESSION['user_id'])): ?>
                <a href="../Main/login.php" class="btn secondary">Login untuk Akses</a>
            <?php else: ?>
                <a href="../Pages/chat.php" class="btn secondary">Buka Chat dan Jadwal</a>
            <?php endif; ?>
        </article>

        <!-- FITUR PROFIL -->
        <article class="feature-card hover-glow fade-up">
            <h3>👤 Profil Pemain</h3>
            <p>
                Kelola informasi permainanmu seperti game favorit, rank, dan role utama 
                agar pemain lain lebih mudah mengenalmu.
            </p>
            <?php if (empty($_SESSION['user_id'])): ?>
                <a href="../Main/login.php" class="btn secondary">Login untuk Akses</a>
            <?php else: ?>
                <a href="../Pages/Profile.php" class="btn secondary">Lihat Profil</a>
            <?php endif; ?>
        </article>

    </div>
</section>


    </div>
</section>

</main>

<?php include __DIR__ . '/../../Layouts/Main/footer_main.php'; ?>
