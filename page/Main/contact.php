<?php
session_start();
?>

<?php 
  // Header Utama
  include __DIR__ . '/../../Layouts/Main/header_main.php'; 
?>

<main class="contact-page">

  <!-- ================= HERO SECTION ================= -->
  <section class="hero container" style="margin-top: .5rem; margin-bottom: .5rem;">
    <div class="hero-content">
      <h1 class="hero-title">Hubungi <span>Nextally</span></h1>
      <p>
        Punya pertanyaan, ide keren, atau ingin bekerja sama?
        Kami selalu senang menerima pesanmu 💌
      </p>
    </div>
  </section>

  <!-- ================= CONTACT GRID ================= -->
  <section class="contact-content container" style="margin-bottom: 2.5rem; margin-top: 1.5rem;">
    <div class="contact-grid">

      <!-- ========== FORM KONTAK ========== -->
      <form class="contact-form" id="contactForm">
        <h2>✉️ Kirimkan Pesanmu</h2>

        <div class="form-group">
          <label for="name">Nama Lengkap</label>
          <input type="text" id="name" name="name" placeholder="Masukkan nama kamu" required data-validate="text" />
        </div>

        <div class="form-group">
          <label for="email">Alamat Email</label>
          <input type="email" id="email" name="email" placeholder="contoh@email.com" required data-validate="email" />
        </div>

        <div class="form-group">
          <label for="message">Pesan</label>
          <textarea id="message" name="message" rows="5" placeholder="Tulis pesanmu di sini..." required data-validate="text"></textarea>
        </div>

        <button type="submit" class="cta-ghost">Kirim Pesan</button>
      </form>

      <!-- ========== INFORMASI KONTAK ========== -->
      <div class="contact-info">
        <h2>📍 Hubungi Kami Langsung</h2>
        <p>Kami siap bantu kamu dengan cepat 👇</p>

        <ul class="contact-links">
          <li>📧 <strong>Email:</strong> <a href="mailto:support@nextally.com">support@nextally.com</a></li>
          <li>📸 <strong>Instagram:</strong> <a href="https://instagram.com/nextally.id" target="_blank">@nextally.id</a></li>
          <li>💬 <strong>Discord:</strong> <a href="#">Nextally Community</a></li>
        </ul>

        <div class="contact-quote">
          💡 “Setiap pesanmu sangat berarti bagi kami”
        </div>
      </div>

    </div>
  </section>

  <!-- ================= MAP SECTION ================= -->
  <section class="contact-map container" style="margin-bottom: 5rem; margin-top: .5rem;">
    <h2 class="section-title">Lokasi Kami</h2>

    <p class="map-desc">
      Kunjungi kampus kami untuk informasi lebih lanjut.
    </p>

    <div class="map-wrapper">
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3972.3326595266044!2d105.24383957503116!3d-5.366125594612654!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e40c56e339d6055%3A0x276e94b93e7edaa9!2sPendidikan%20Teknologi%20Informasi%20FKIP%20Unila!5e0!3m2!1sid!2sid!4v1763189282415!5m2!1sid!2sid"
        loading="lazy"
        allowfullscreen=""
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>
  </section>

</main>

<?php 
  // Footer Utama
  include __DIR__ . '/../../Layouts/Main/footer_main.php'; 
?>
