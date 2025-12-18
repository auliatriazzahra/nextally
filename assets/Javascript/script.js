// Nextally script.js — Punk Hazard Edition (Fixed Full)
// Magma (dark) & ES (light) theme support
// - Ambient effects (magma / ice) fixed
// - Theme icon animation fixed (uses icons present in DOM)
// - Preflight sets theme quickly to avoid flash
// - Non-destructive: keeps original features (popup, reminder, fade-in/up, ripple, etc.)

(() => {
  "use strict";

  /* ---------- Small helpers ---------- */
  const $ = s => document.querySelector(s);
  const $$ = s => Array.from(document.querySelectorAll(s));
  const now = () => {
    const d = new Date();
    return d.toLocaleTimeString("id-ID", { hour12: false });
  };
  const debounce = (fn, t = 50) => {
    let i;
    return (...a) => {
      clearTimeout(i);
      i = setTimeout(() => fn.apply(this, a), t);
    };
  };

  const onReady = cb =>
    document.readyState === "loading" ? document.addEventListener("DOMContentLoaded", cb) : cb();

  /* ============ THEME: ensure data-theme is set ASAP to avoid flash ============ */
  (function preflightTheme() {
    try {
      const KEY = "nextally_theme";
      const saved = localStorage.getItem(KEY);
      const prefersDark = window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches;
      const initial = saved || (prefersDark ? "dark" : "light");
      // Set immediately, even before DOM ready — this prevents flash
      document.documentElement.dataset.theme = initial;
    } catch (err) {
      // ignore (private mode, blocked storage, etc.)
    }
  })();

  /* ---------- Ambient CSS (injected) ---------- */
  const ensureAmbientStyles = () => {
    if ($("#nextally-ambient-styles")) return;
    const s = document.createElement("style");
    s.id = "nextally-ambient-styles";
    s.textContent = `
/* Ambient effects injected by script.js (Punk Hazard) */
.theme-ambient { position: fixed; inset: 0; pointer-events: none; z-index: 50; overflow: hidden; opacity:0; transition: opacity .45s ease; }
.theme-ambient.show { opacity: 1; }

/* Magma cracks */
.ambient-magma .lava-crack { position: absolute; background: linear-gradient(90deg, rgba(255,120,90,0.12), rgba(255,40,30,0.28)); box-shadow: 0 0 24px rgba(255,40,30,0.08); filter: blur(6px); mix-blend-mode: screen; border-radius: 4px; transform-origin: left center; opacity: 0.9; }
.ambient-magma .crack-anim { animation: crackPulse 3.8s infinite ease-in-out; }
@keyframes crackPulse { 0% { transform: scaleY(0.6) translateX(-10px); opacity: 0.7; } 50% { transform: scaleY(1) translateX(6px); opacity: 1; } 100% { transform: scaleY(0.7) translateX(-6px); opacity: 0.75; } }

/* Lava heat shimmer */
.ambient-magma .heat-shimmer { position: absolute; inset: 0; background: radial-gradient(600px 200px at 20% 25%, rgba(255,80,40,0.06), transparent 20%), radial-gradient(400px 140px at 75% 70%, rgba(255,30,10,0.04), transparent 18%); animation: heatShift 14s infinite linear; mix-blend-mode: overlay; }
@keyframes heatShift { 0% { transform: translate3d(0,0,0) } 100% { transform: translate3d(-60px,20px,0) } }

/* Ice shards */
.ambient-ice .ice-shard { position: absolute; background: linear-gradient(180deg, rgba(255,255,255,0.9), rgba(170,230,255,0.6)); transform-origin: center; box-shadow: 0 6px 22px rgba(7,91,187,0.06); opacity: 0.95; border-radius: 2px; mix-blend-mode: screen; }
.ambient-ice .shard-anim { animation: shardFloat 9s infinite ease-in-out; }
@keyframes shardFloat { 0% { transform: translateY(0) rotate(-6deg) } 50% { transform: translateY(-18px) rotate(6deg) } 100% { transform: translateY(0) rotate(-6deg) } }

/* Cold mist */
.ambient-ice .cold-mist { position: absolute; inset: 0; background: radial-gradient(1000px 420px at 70% 20%, rgba(120,200,255,0.07), transparent 20%), radial-gradient(800px 320px at 30% 70%, rgba(180,230,255,0.045), transparent 16%); animation: mistDrift 18s infinite linear; mix-blend-mode: screen; }
@keyframes mistDrift { 0% { transform: translate3d(0,0,0) } 100% { transform: translate3d(60px,-18px,0) } }

/* Theme toggle icon helpers */
.theme-toggle { position: relative; display:inline-flex; align-items:center; justify-content:center; gap:.4rem; transition: transform .35s ease; }
.theme-toggle.animating { transform: rotate(12deg) scale(1.04); }

/* Icon visibility (script toggles .icon-magma / .icon-es on button) */
.theme-toggle .sun-icon, .theme-toggle .moon-icon { transition: opacity .28s ease, transform .28s ease; display:inline-flex; align-items:center; justify-content:center; }
.theme-toggle.icon-magma .sun-icon { opacity: 0.0; transform: translateY(-6px) scale(.9); }
.theme-toggle.icon-magma .moon-icon { opacity: 1.0; transform: translateY(0) scale(1); }
.theme-toggle.icon-es .moon-icon { opacity: 0.0; transform: translateY(6px) scale(.9); }
.theme-toggle.icon-es .sun-icon { opacity: 1.0; transform: translateY(0) scale(1); }
`;
    document.head.appendChild(s);
  };

  /* ---------- Ambient DOM helper: create & toggle layers ---------- */
  const Ambient = (() => {
    let container = null;

    const ensure = () => {
      if (container) return container;
      container = document.createElement('div');
      container.className = 'theme-ambient';
      container.setAttribute('aria-hidden', 'true');
      // place near top of body so it can sit behind UI but above background
      document.body.appendChild(container);
      return container;
    };

    const clear = () => {
      if (!container) return;
      container.innerHTML = '';
      container.classList.remove('show');
    };

    const magma = (intensity = 0.6) => {
      ensureAmbientStyles();
      const c = ensure();
      c.innerHTML = '';
      const layer = document.createElement('div');
      layer.className = 'ambient-layer ambient-magma';

      // heat shimmer
      const shimmer = document.createElement('div');
      shimmer.className = 'heat-shimmer';
      shimmer.style.opacity = Math.min(1, 0.12 + intensity * 0.6);
      layer.appendChild(shimmer);

      // cracks: generate several cracks with randomized positions
      const crackCount = Math.max(2, Math.round(3 * intensity) + 1);
      for (let i = 0; i < crackCount; i++) {
        const crack = document.createElement('div');
        crack.className = 'lava-crack crack-anim';
        const h = 6 + Math.round(Math.random() * 22 * intensity);
        const w = 40 + Math.round(Math.random() * 240 * intensity);
        crack.style.height = h + 'px';
        crack.style.width = w + 'px';
        const top = Math.round(Math.random() * 85);
        const left = Math.round(Math.random() * 80);
        crack.style.top = top + '%';
        crack.style.left = left + '%';
        crack.style.transform = `rotate(${(-8 + Math.random()*16).toFixed(2)}deg)`;
        crack.style.opacity = (0.35 + Math.random() * 0.6).toFixed(2);
        layer.appendChild(crack);
      }

      c.appendChild(layer);
      // show with fade
      requestAnimationFrame(() => c.classList.add('show'));
    };

    const ice = (intensity = 0.6) => {
      ensureAmbientStyles();
      const c = ensure();
      c.innerHTML = '';
      const layer = document.createElement('div');
      layer.className = 'ambient-layer ambient-ice';

      // cold mist
      const mist = document.createElement('div');
      mist.className = 'cold-mist';
      mist.style.opacity = Math.min(1, 0.14 + intensity * 0.45);
      layer.appendChild(mist);

      // shards: generate several shards
      const shardCount = Math.max(3, Math.round(4 * intensity) + 2);
      for (let i = 0; i < shardCount; i++) {
        const s = document.createElement('div');
        s.className = 'ice-shard shard-anim';
        const h = 30 + Math.round(Math.random() * 110 * intensity);
        const w = Math.max(2, Math.round(h * (0.07 + Math.random() * 0.2)));
        s.style.height = h + 'px';
        s.style.width = w + 'px';
        s.style.top = Math.round(Math.random() * 88) + '%';
        s.style.left = Math.round(Math.random() * 94) + '%';
        s.style.transform = `rotate(${(-30 + Math.random()*60).toFixed(2)}deg)`;
        s.style.opacity = (0.45 + Math.random() * 0.5).toFixed(2);
        layer.appendChild(s);
      }

      c.appendChild(layer);
      requestAnimationFrame(() => c.classList.add('show'));
    };

    return { clear, magma, ice };
  })();

  /* ---------- Utils: spinner ---------- */
  const initSpinner = () => {
    const s = $(".loading-spinner, .loader");
    if (!s) return;
    setTimeout(() => {
      s.classList.add("hide");
      setTimeout(() => s.remove(), 450);
    }, 450);
  };

  /* ---------- Mobile Nav ---------- */
  const initNavToggle = () => {
    const btn = $(".nav-toggle");
    const menu = $(".nav-menu");
    if (!btn || !menu) return;

    btn.addEventListener("click", () => {
      btn.classList.toggle("active");
      menu.classList.toggle("active");
    });

    document.addEventListener(
      "click",
      e => {
        if (menu.classList.contains("active") && !menu.contains(e.target) && !btn.contains(e.target)) {
          btn.classList.remove("active");
          menu.classList.remove("active");
        }
      },
      true
    );
  };

  /* ---------- Live Clock (Nav) ---------- */
  const initLiveClock = () => {
    const el = $("#navClock, #live-clock, .clock");
    if (!el) return;
    el.textContent = now();
    setInterval(() => (el.textContent = now()), 1000);
  };

  /* ---------- Flash Auto-hide ---------- */
  const initFlashHide = () => {
    const el = $(".flash-message");
    if (!el) return;
    setTimeout(() => {
      el.classList.add("fade-out");
      setTimeout(() => el.remove(), 400);
    }, 2500);
  };

  /* ===================================================
     POPUP (unchanged, kept original behaviour)
     =================================================== */
  const rand = (arr) => arr[Math.floor(Math.random() * arr.length)];

  function showPopup(title, message) {
    const overlay = document.createElement("div");
    overlay.className = "popup show";

    overlay.innerHTML = `
      <div class="popup-box">
        <h2 class="popup-title">${title}</h2>
        <div class="popup-list">
          <p>${message}</p>
        </div>
        <div class="popup-meta">
          <small>Waktu: <span class="popup-time">${now()}</span></small>
        </div>
        <button class="btn popup-close">OK!</button>
      </div>
    `;

    document.body.appendChild(overlay);

    const timeEl = overlay.querySelector(".popup-time");
    const tick = setInterval(() => {
      if (timeEl) timeEl.textContent = now();
    }, 1000);

    const removePopup = () => {
      clearInterval(tick);
      overlay.classList.remove("show");
      setTimeout(() => {
        if (overlay.parentNode) overlay.remove();
      }, 200);
    };

    overlay.querySelector(".popup-close").addEventListener("click", removePopup);

    overlay.addEventListener("click", (e) => {
      if (!e.target.closest(".popup-box")) removePopup();
    });
  }

  function initReminder() {
    const KEY = "nextally_last_reminder";
    const FIVE_MIN = 5 * 60 * 1000;

    const data = {
      health: [
        "Istirahat tiap 45–60 menit biar mata nggak protes.",
        "Minum air, bukan cuma minum kemenangan.",
        "Jaga posisi duduk biar punggungmu nggak jadi korban.",
        "Stretching sebentar tiap jeda match.",
        "Batasi layar sebelum tidur biar otakmu bisa cooldown."
      ],
      manners: [
        "Jangan toxic, kata-kata itu skill yang harus dipakai bijak.",
        "Kalau salah bilang sorry. Kecil tapi berkelas.",
        "Jangan blame tim tiap kalah, evaluasi dulu.",
        "Hormati waktu orang, janji mabar ya hadir tepat.",
        "Jangan AFK sembarangan, dosa kecil tapi nyebelin."
      ],
      quotes: [
        "\"Kesuksesan bukan final; kegagalan bukan fatal.\" (Winston Churchill)",
        "\"Cara untuk memulai adalah berhenti berbicara dan mulai melakukan.\" (Walt Disney)",
        "\"Kau menjadi apa yang kau pikirkan.\" (Earl Nightingale)",
        "\"Disiplin adalah memilih apa yang kamu inginkan lebih daripada apa yang kamu inginkan sekarang.\" (Abraham Lincoln)",
        "\"Yang membuatmu hebat bukan bakat, tapi konsistensi.\" (James Clear)"
      ],
      anime: [
        "\"Kalau kamu nggak ambil risiko, kamu nggak bisa ciptakan masa depan.\" (Monkey D. Luffy)",
        "\"Kekuatan bukan soal otot besar tapi hati yang nggak nyerah.\" (Tanjiro Kamado)",
        "\"Kadang jatuh itu perlu biar kamu ingat cara berdiri.\" (Uzumaki Naruto)",
        "\"Dunia ini kejam tapi kita tetap bisa pilih jadi baik.\" (Armin Arlert)",
        "\"Batasan terbesarmu hanyalah dirimu sendiri.\" (Gojo Satoru)"
      ],
      esports: [
        "\"Focus on your game not the noise.\" (Faker)",
        "\"Consistency beats talent when talent is inconsistent.\" (s1mple)",
        "\"Grind dulu glory belakangan.\" (Oura)",
        "\"Kalau mau jadi yang terbaik latihannya harus lebih dari yang lain.\" (Lemon)",
        "\"Jangan takut kalah, takutlah kalau kamu berhenti belajar.\" (TenZ)"
      ]
    };

    const labels = {
      health: "KESEHATAN",
      manners: "TATA KRAMA",
      quotes: "KUTIPAN",
      anime: "ANIME",
      esports: "ESPORTS"
    };

    const tryShowReminder = () => {
      const last = +localStorage.getItem(KEY) || 0;
      if (Date.now() - last < FIVE_MIN) return;

      const cat = rand(Object.keys(data));
      const text = rand(data[cat]);
      const label = labels[cat] || cat.toUpperCase();

      showPopup(`Reminder Nextally 🎮`, `<strong>${label}:</strong><br>${text}`);
      localStorage.setItem(KEY, Date.now());
    };

    tryShowReminder();
    setInterval(tryShowReminder, FIVE_MIN);
  }

  function welcomePopup() {
    const welcomeTexts = [
      "✨ Selamat datang di Nextally! Siap jadi legenda hari ini? 🔥",
      "🎉 Hey gamer! Mari taklukkan hari ini dengan energi penuh!",
      "🔥 Nextally menyapamu! Ayo push rank tanpa panik!",
      "🚀 Selamat datang kembali! Hari ini saatnya jadi yang terbaik!",
      "🌟 Hey pejuang rank! Hari ini waktunya bersinar lebih terang!",
      "⚡ Yo gamer! Semoga aim kamu lebih stabil dari perasaan mantan!",
      "🌀 Nextally hadir lagi! Siapkan energi, karena hari ini bakal epic!",
      "💫 Welcome back! Semoga gameplay-mu halus kayak slide presentasi dosen favorit!"
    ];

    showPopup("Selamat Datang! 🎉", rand(welcomeTexts));
  }

  function popupUserEvent(type) {
    const messages = {
      login_success: "Login berhasil! Ayo taklukkan dunia game hari ini! ⚔️🔥",
      login_fail: "Login gagal! Coba lagi, kemenangan menanti di depan! 💪",
      register_success: "Akun berhasil dibuat! Selamat datang di keluarga Nextally! 🎉",
      register_fail: "Pendaftaran gagal! Jangan menyerah, coba lagi! 💫"
    };
    if (messages[type]) {
      showPopup("Informasi", messages[type]);
    } else {
      console.warn("popupUserEvent: unknown type", type);
    }
  }

  /* ---------- Form Validation ---------- */
  const initFormValidation = () => {
    $$("form").forEach(f => {
      f.addEventListener("submit", e => {
        const required = [...f.querySelectorAll("[required]")];

        for (const el of required) {
          if (!el.value.trim()) {
            e.preventDefault();
            sweetAlert("Harap isi semua field.", "warning");
            el.focus();
            return;
          }
        }

        const pass = f.querySelector("#password");
        const conf = f.querySelector("#confirm_password, #confirm-password");
        if (pass && conf && pass.value !== conf.value) {
          e.preventDefault();
          sweetAlert("Konfirmasi kata sandi tidak cocok.", "error");
          conf.focus();
          return;
        }

        const email = f.querySelector('input[type="email"]');
        if (email && !/^\S+@\S+\.\S+$/.test(email.value)) {
          e.preventDefault();
          sweetAlert("Email tidak valid.", "warning");
          email.focus();
        }
      });
    });
  };

  /* ---------- Smooth Scroll ---------- */
  const initSmoothScroll = () => {
    $$('a[href^="#"]').forEach(a => {
      const target = a.getAttribute("href");
      if (target?.length > 1)
        a.addEventListener("click", e => {
          const el = document.querySelector(target);
          if (!el) return;
          e.preventDefault();
          el.scrollIntoView({ behavior: "smooth", block: "start" });
        });
    });
  };

  /* ---------- Fade-in / Fade-up ---------- */
  const initFadeIn = () => {
    const els = $$(".fade-in");
    if (!els.length) return;

    if ("IntersectionObserver" in window) {
      const IO = new IntersectionObserver(
        es => es.forEach(e => e.isIntersecting && e.target.classList.add("visible")),
        { threshold: 0.12 }
      );
      els.forEach(el => IO.observe(el));
    } else els.forEach(el => el.classList.add("visible"));
  };

  const initFadeUp = () => {
    const els = $$(".fade-up");
    if (!els.length) return;

    const show = () => {
      els.forEach(el => {
        if (el.getBoundingClientRect().top < innerHeight - 80) el.classList.add("visible");
      });
    };
    show();
    addEventListener("scroll", show, { passive: true });
  };

  /* ---------- Theme Toggle (upgraded & fixed) ---------- */
  const initTheme = () => {
    const KEY = "nextally_theme";
    // Prefer id, fallback to class
    const btn = $("#themeToggle") || $(".theme-toggle");
    const root = document.documentElement;
    const body = document.body;

    // get saved or default (matchMedia fallback)
    const saved = (() => {
      try { return localStorage.getItem(KEY); } catch(e){ return null; }
    })();
    const prefersDark = window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches;
    const initial = saved || (prefersDark ? "dark" : "light");

    // apply initial immediately (preflight sets dataset.theme earlier; this is defensive)
    root.dataset.theme = initial;

    // mark theme-ready so CSS transitions are allowed (prevents initial transitions)
    requestAnimationFrame(() => {
      root.classList.add("theme-ready");
      body.classList.add("theme-ready");
    });

    // grab icon nodes and preserve their initial glyphs (so script won't force-change user's markup)
    let sunEl = btn ? btn.querySelector(".sun-icon") : null;
    let moonEl = btn ? btn.querySelector(".moon-icon") : null;
    const initialSunText = sunEl ? sunEl.textContent.trim() : "🔥";
    const initialMoonText = moonEl ? moonEl.textContent.trim() : "❄️";

    // helper to ensure icons exist
    const ensureIconNodes = () => {
      if (!btn) return;
      if (!sunEl) {
        sunEl = document.createElement("span");
        sunEl.className = "sun-icon";
        sunEl.textContent = initialSunText;
        btn.appendChild(sunEl);
      }
      if (!moonEl) {
        moonEl = document.createElement("span");
        moonEl.className = "moon-icon";
        moonEl.textContent = initialMoonText;
        btn.appendChild(moonEl);
      }
    };

    // icon update w/ animation — uses classes; we also set aria-pressed
    const updateIcon = (mode) => {
      if (!btn) return;
      ensureIconNodes();

      // remove both classes & force reflow
      btn.classList.remove("icon-magma", "icon-es", "animating");
      void btn.offsetWidth;

      // add target class
      btn.classList.add(mode === "dark" ? "icon-magma" : "icon-es");

      // ensure text/glyphs are consistent with DOM initial values (do not overwrite user content)
      // we keep their original glyphs, so no forced replacement here.

      // animate briefly
      btn.classList.add("animating");
      setTimeout(() => btn.classList.remove("animating"), 520);

      // update aria state
      try { btn.setAttribute("aria-pressed", mode === "dark"); } catch (e) {}
    };

    // Ambient effects intensity mapping (0.0 - 1.0)
    const intensityFor = (mode) => (mode === 'dark' ? 0.78 : 0.55);

    // apply theme with smooth transition and ambient updates
    const applyTheme = (mode) => {
      // safety: only accept 'dark' or 'light'
      mode = mode === 'dark' ? 'dark' : 'light';

      // add temporary classes to smooth transition
      root.classList.add("theme-transition");
      body.classList.add("theme-transition");

      // set dataset quickly so CSS variables updated
      root.dataset.theme = mode;
      try { localStorage.setItem(KEY, mode); } catch(e){ /* ignore storage errors */ }

      // icon
      updateIcon(mode);

      // ambient
      const intensity = intensityFor(mode);
      Ambient.clear();
      if (mode === 'dark') Ambient.magma(intensity);
      else Ambient.ice(intensity);

      // cleanup after animations
      setTimeout(() => {
        root.classList.remove("theme-transition");
        body.classList.remove("theme-transition");
      }, 640);
    };

    // initialize icon + ambient based on initial state
    updateIcon(initial);
    (() => {
      const intensity = intensityFor(initial);
      if (initial === 'dark') Ambient.magma(intensity);
      else Ambient.ice(intensity);
    })();

    // click handler
    if (btn) {
      btn.addEventListener("click", () => {
        const cur = root.dataset.theme;
        applyTheme(cur === "dark" ? "light" : "dark");
      });
    } else {
      // no toggle button — still ensure ambient reflects theme
      // nothing to attach
    }

    // expose programmatic setter
    window.NextallyTheme = {
      set: (m) => applyTheme(m === 'dark' ? 'dark' : 'light')
    };
  };

  /* ---------- Custom Alert (unchanged) ---------- */
  const sweetAlert = (msg = "", type = "info") => {
    const id = "nextally_alert";
    $("#" + id)?.remove();

    const box = document.createElement("div");
    box.id = id;
    box.className = `custom-alert ${type}`;
    box.innerHTML = `
      <div class="alert-inner">
        <div class="alert-message">${msg}</div>
        <button class="alert-close">OK</button>
      </div>
    `;
    document.body.appendChild(box);

    requestAnimationFrame(() => box.classList.add("show"));

    const close = () => {
      box.classList.remove("show");
      setTimeout(() => box.remove(), 200);
    };

    box.querySelector(".alert-close").addEventListener("click", close);
    setTimeout(close, 3000);
  };

  /* ---------- Ripple ---------- */
  const initRipple = () => {
    document.addEventListener(
      "pointerdown",
      e => {
        const btn = e.target.closest("button, .btn, .cta-ghost, a.btn");
        if (!btn) return;

        const r = document.createElement("span");
        r.className = "ripple";

        const rect = btn.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        r.style.width = r.style.height = size + "px";
        r.style.left = e.clientX - rect.left - size / 2 + "px";
        r.style.top = e.clientY - rect.top - size / 2 + "px";

        btn.querySelector(".ripple")?.remove();
        btn.appendChild(r);
        setTimeout(() => r.remove(), 550);
      },
      { passive: true }
    );
  };

  /* ---------- Sticky Header ---------- */
  const initStickyHeader = () => {
    const h = $("header");
    if (!h) return;
    const detect = () => h.classList.toggle("sticky", scrollY > 50);
    detect();
    addEventListener("scroll", debounce(detect, 50), { passive: true });
  };

  /* ---------- Button Loading ---------- */
  const initLoadingButtons = () => {
    $$('[data-loading], .btn-loading').forEach(btn =>
      btn.addEventListener("click", () => {
        btn.classList.add("loading");
        btn.disabled = true;
        setTimeout(() => {
          btn.classList.remove("loading");
          btn.disabled = false;
        }, 3500);
      })
    );
  };

  /* ---------- INIT ALL ---------- */
  onReady(() => {
    ensureAmbientStyles(); // inject ambient CSS early
    initSpinner();
    initNavToggle();
    initLiveClock();
    initFlashHide();
    initReminder();
    initFormValidation();
    initSmoothScroll();
    initFadeIn();
    initFadeUp();
    initTheme();
    initRipple();
    initStickyHeader();
    initLoadingButtons();
  });

  /* Expose global helper for debugging & triggers */
  window.Nextally = Object.assign(window.Nextally || {}, {
    sweetAlert,
    showPopupNow: () => initReminder(),
    time: now
  });

})();
