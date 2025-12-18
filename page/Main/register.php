<?php
// ============================
// 📝 REGISTER PAGE — NEXTALLY
// ============================

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/functions.php';

// Jika user sudah login → langsung arahkan ke fitur
if (isLoggedIn()) {
    header("Location: ../Fitur/cari_pemain.php");
    exit();
}

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nickname = sanitizeInput($_POST['nickname']);
    $email = sanitizeInput($_POST['email']);
    $password = sanitizeInput($_POST['password']);
    $confirm = sanitizeInput($_POST['confirm_password']);

    // CEK KONFIRMASI PASSWORD
    if ($password !== $confirm) {
        setFlash('error', 'Konfirmasi password tidak sesuai!');
    } else {
        // PROSES REGISTER
        $register = registerUser($nickname, $email, $password);

        if ($register['status']) {
            setFlash('success', 'Registrasi berhasil! Silakan login 🎉');
            header("Location: login.php");
            exit();
        } else {
            setFlash('error', $register['message']);
        }
    }
}
?>

<?php include __DIR__ . '/../../Layouts/Main/header_main.php'; ?>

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

    <div class="auth-card reverse">

      <div class="auth-right">
        <h2>Gabung Sekarang 🚀</h2>
        <p class="auth-subtext">
          Temukan teman mabar satu frekuensi di <strong>Nextally</strong>
        </p>

        <?php if ($msg = getFlash('error')): ?>
          <p class="error-msg"><?= $msg ?></p>
        <?php elseif ($msg = getFlash('success')): ?>
          <p class="success-msg"><?= $msg ?></p>
        <?php endif; ?>

        <form class="auth-form" method="POST">

          <div class="form-group">
            <label for="nickname">Nickname</label>
            <input
              id="nickname"
              name="nickname"
              type="text"
              placeholder="Nama panggilan kamu"
              required
            />
          </div>

          <div class="form-group">
            <label for="email">Alamat Email</label>
            <input
              id="email"
              name="email"
              type="email"
              placeholder="nama@email.com"
              required
            />
          </div>

          <div class="form-group">
            <label for="password">Kata Sandi</label>
            <input
              id="password"
              name="password"
              type="password"
              placeholder="••••••••"
              required
            />
          </div>

          <div class="form-group">
            <label for="confirm_password">Konfirmasi Kata Sandi</label>
            <input
              id="confirm_password"
              name="confirm_password"
              type="password"
              placeholder="Ulangi kata sandi"
              required
            />
          </div>

          <button type="submit" class="cta-ghost">✨ Daftar Sekarang</button>

        </form>

        <p class="auth-footer">
          Sudah punya akun?
          <a href="login.php">Masuk di sini</a>
        </p>
      </div>

      <div class="auth-left">
        <h1>Selamat Datang di Nextally 🎮</h1>
        <p>
          Kenalan dengan pemain baru, buat tim juara, dan mulai petualangan gaming kamu.
        </p>
      </div>

    </div>

  </section>
</main>

<?php include __DIR__ . '/../../Layouts/Main/footer_main.php'; ?>

</body>
</html>
