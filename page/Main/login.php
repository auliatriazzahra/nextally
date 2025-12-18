<?php
// ============================
// 🔐 LOGIN PAGE — NEXTALLY
// ============================

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/functions.php';

// Jika user sudah login → langsung ke halaman fitur
if (isLoggedIn()) {
    header("Location: ../Fitur/cari_pemain.php");
    exit();
}

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email']);
    $password = sanitizeInput($_POST['password']);

    $login = loginUser($email, $password);

    if ($login['status']) {
        setFlash('success', 'Login berhasil! Selamat datang kembali 🎮');
        header("Location: ../Fitur/cari_pemain.php");
        exit();
    } else {
        setFlash('error', 'Email atau password salah!');
    }
}

?>

<?php include __DIR__ . '/../../Layouts/Main/header_main.php'; ?>

<!-- CSS -->
<link rel="stylesheet" href="../../assets/css/style.css" />
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
/* WRAPPER */
.auth-page {
  display: flex;
  justify-content: center;
  align-items: center;
}

/* CARD UTAMA */
.auth-card {
  display: flex;
  gap: 2rem;
  padding: 3rem 2.5rem;
  border-radius: 20px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
  width: 100%;
  max-width: 900px;
  align-items: center;
}

/* LEFT & RIGHT SECTION */
.auth-left,
.auth-right {
  flex: 1;
}

/* TEKS BAGIAN KIRI & KANAN */
.auth-left h1 {
  font-size: 2rem;
  font-weight: 700;
  margin-bottom: 1rem;
}

.auth-left p {
  font-size: 1rem;
  opacity: 0.8;
}

.auth-right h2 {
  font-size: 1.6rem;
  font-weight: 600;
  margin-bottom: 1.2rem;
}

/* INPUT FIELD */
.auth-form .form-group {
  margin-bottom: 1.2rem;
}

.auth-form label {
  display: block;
  font-weight: 500;
  margin-bottom: 0.4rem;
}

.auth-form input {
  width: 100%;
  padding: 0.8rem 1rem;
  border-radius: 10px;
  transition: border 0.3s;
}

.auth-form input:focus {
  border-color: #4a76ff;
  outline: none;
}

/* BUTTON */
.cta-ghost {
  width: 100%;
  padding: 0.9rem;
  background: #4a76ff;
  color: white;
  font-weight: 600;
  border: none;
  border-radius: 12px;
  cursor: pointer;
  transition: 0.3s;
}

.cta-ghost:hover {
  background: #3358cc;
}

/* FLASH MESSAGE */
.error-msg {
  color: #ff3b3b;
  background: rgba(255, 0, 0, 0.08);
  padding: 10px 14px;
  border-radius: 8px;
  margin-bottom: 1rem;
  font-weight: 600;
}

.success-msg {
  color: #2b8a3e;
  background: rgba(0, 128, 0, 0.1);
  padding: 10px 14px;
  border-radius: 8px;
  margin-bottom: 1rem;
  font-weight: 600;
}

/* FOOTER SMALL TEXT */
.auth-footer {
  margin-top: 1rem;
  font-size: 0.9rem;
  text-align: center;
}

.auth-footer a {
  color: #4a76ff;
  text-decoration: none;
  font-weight: 600;
}

/* RESPONSIVE */
@media (max-width: 750px) {
  .auth-card {
    flex-direction: column;
    text-align: center;
  }

  .auth-left, .auth-right {
    width: 100%;
  }
}
</style>

</head>

<body>

<main class="auth-page container">
  <section class="auth-wrapper" style="margin-bottom: 5rem; margin-top: 5rem;">

    <div class="auth-card">

      <!-- LOGIN SECTION -->
      <div class="auth-right">
        <h2>Masuk ke Akunmu 🎮</h2>

        <?php if ($msg = getFlash('error')): ?>
          <p class="error-msg"><?= $msg ?></p>
        <?php endif; ?>

        <?php if ($msg = getFlash('success')): ?>
          <p class="success-msg"><?= $msg ?></p>
        <?php endif; ?>

        <form class="auth-form" method="POST">
          <div class="form-group">
            <label for="email">Alamat Email</label>
            <input type="email" id="email" name="email" placeholder="nama@email.com" required>
          </div>

          <div class="form-group">
            <label for="password">Kata Sandi</label>
            <input type="password" id="password" name="password" placeholder="••••••••" required>
          </div>

          <button type="submit" class="cta-ghost">Masuk</button>
        </form>

        <p class="auth-footer">
          Belum punya akun?
          <a href="register.php">Daftar Sekarang</a>
        </p>
      </div>

      <!-- WELCOME TEXT -->
      <div class="auth-left">
        <h1>Selamat Datang Kembali 👋</h1>
        <p>
          Lanjutkan perjalanan gaming kamu bersama
          <strong>Nextally</strong> dan temukan partner bermain terbaikmu.
        </p>
      </div>

    </div>

  </section>
</main>

<?php include __DIR__ . '/../../Layouts/Main/footer_main.php'; ?>

</body>
</html>
