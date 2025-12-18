/* ============================================================
   NEXTALLY — ESPORTS, FUN, FRIENDLY, FUTURISTIC EDITION ⚡
   (Gen Z vibes + smoother UX + game-like interactions)
============================================================ */

/* ------------------------------------------------------------
   1. THEME MODE (Light / Dark) — with smooth transition
------------------------------------------------------------ */
(function () {
    const saved = localStorage.getItem("theme-mode") || "dark";
    setMode(saved);

    const btn = document.getElementById("themeToggle");
    if (btn) {
        btn.addEventListener("click", () => {
            const next =
                document.body.classList.contains("light-mode") ? "dark" : "light";
            playUIClick();
            setMode(next);
        });
    }
})();

function setMode(mode) {
    document.body.style.transition = "0.35s ease";
    document.body.classList.toggle("light-mode", mode === "light");
    localStorage.setItem("theme-mode", mode);
}

/* Mini UI Sound */
function playUIClick() {
    const s = new Audio("/assets/Fitur/sound/ui-click.mp3");
    s.volume = 0.35;
    s.play().catch(() => {});
}

/* ------------------------------------------------------------
   2. CHARACTER THEME — Demon Slayer + smooth glow
------------------------------------------------------------ */
const DS_LIST = ["tanjiro", "zenitsu", "giyu", "rengoku", "shinobu"];

(function () {
    applyCharacterTheme(localStorage.getItem("ds-theme") || "tanjiro");
})();

function selectCharacter(character) {
    if (!DS_LIST.includes(character)) return;
    playUIClick();
    localStorage.setItem("ds-theme", character);
    applyCharacterTheme(character);
}

function applyCharacterTheme(character) {
    const body = document.body;
    DS_LIST.forEach((c) => body.classList.remove(c));

    body.classList.add("theme-demon-slayer");
    body.classList.add(character);

    body.style.setProperty("--theme-glow", "0 0 18px rgba(255,255,255,.25)");
}

/* ------------------------------------------------------------
   3. Fade-in Animasi — esports smooth intro
------------------------------------------------------------ */
document.addEventListener("DOMContentLoaded", () => {
    const items = document.querySelectorAll(".fitur-container, .box-fitur, .content-fitur");

    items.forEach((el, i) => {
        el.style.opacity = "0";
        el.style.transform = "translateY(12px)";
        setTimeout(() => {
            el.style.transition = "0.42s cubic-bezier(.21,.9,.22,1)";
            el.style.opacity = "1";
            el.style.transform = "translateY(0)";
        }, 100 * i);
    });
});

/* ------------------------------------------------------------
   4. Auto Scroll Chat
------------------------------------------------------------ */
function autoScrollChat() {
    const box = document.querySelector(".chat-box");
    if (box) box.scrollTop = box.scrollHeight;
}

/* ------------------------------------------------------------
   5. Chat Notification Sound
------------------------------------------------------------ */
const notifSound = new Audio("/assets/Fitur/sound/notif.mp3");
notifSound.volume = 0.5;

/* ------------------------------------------------------------
   6. Chat Auto Refresh
------------------------------------------------------------ */
let lastChatCount = 0;

function loadChat() {
    const box = document.querySelector(".chat-box");
    const loader = document.querySelector(".chat-loading");
    if (!box) return;

    if (loader) loader.style.display = "block";

    fetch("/page/Pages/ajax_chat.php")
        .then((r) => r.text())
        .then((html) => {
            const temp = document.createElement("div");
            temp.innerHTML = html;

            const count = temp.querySelectorAll(".chat-bubble").length;

            box.innerHTML = html;
            animateChatBubbles();

            if (count > lastChatCount) {
                notifSound.play().catch(() => {});
            }
            lastChatCount = count;

            autoScrollChat();
        })
        .finally(() => {
            if (loader) loader.style.display = "none";
        });
}

setInterval(loadChat, 2000);

/* ------------------------------------------------------------
   7. Smooth Chat Bubble Animation
------------------------------------------------------------ */
function animateChatBubbles() {
    const bubbles = document.querySelectorAll(".chat-bubble");
    let delay = 0;

    bubbles.forEach((b) => {
        b.style.opacity = "0";
        b.style.transform = "translateY(6px)";
        setTimeout(() => {
            b.style.transition = "0.28s cubic-bezier(.25,.93,.39,1)";
            b.style.opacity = "1";
            b.style.transform = "translateY(0)";
        }, delay);
        delay += 40;
    });
}

/* ------------------------------------------------------------
   8. Anti Spam Chat — cooldown 1.5s
------------------------------------------------------------ */
document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("chatForm");
    if (!form) return;

    let canSend = true;

    form.addEventListener("submit", (e) => {
        if (!canSend) {
            e.preventDefault();
            return;
        }
        canSend = false;
        setTimeout(() => (canSend = true), 1500);
    });
});

/* ------------------------------------------------------------
   9. Esports Reminder — announcer style ⚡
------------------------------------------------------------ */
document.addEventListener("DOMContentLoaded", () => {
    const KEY = "nextally_last_reminder";
    const FIVE = 5 * 60 * 1000;

    const quotes = {
        anime: [
            `"Hati yang kuat bikin langkahmu tajam." — Tanjiro`,
            `"Kecepatan datang buat yang gak pernah ragu." — Zenitsu`,
        ],
        health: [
            "Minum air, pro player juga butuh healing.",
            "Break dulu sebentar… biar fokus kayak final match.",
        ],
        esports: [
            `"Consistency beats talent — keep grinding."`,
            `"Aim may fade, mindset stays sharp."`,
        ],
    };

    function show(type, msg) {
        const box = document.createElement("div");
        box.className = "nextally-reminder neon-slide";
        box.innerHTML = `
            <div class="reminder-tag">${type.toUpperCase()}</div>
            <div class="reminder-text">${msg}</div>
        `;

        document.body.appendChild(box);

        setTimeout(() => (box.style.opacity = "1"), 40);
        setTimeout(() => {
            box.style.opacity = "0";
            setTimeout(() => box.remove(), 300);
        }, 6000);
    }

    function trigger() {
        const last = localStorage.getItem(KEY);
        const now = Date.now();
        if (last && now - last < FIVE) return;

        const keys = Object.keys(quotes);
        const type = keys[Math.floor(Math.random() * keys.length)];
        const msg = quotes[type][Math.floor(Math.random() * quotes[type].length)];

        show(type, msg);
        localStorage.setItem(KEY, now);
    }

    trigger();
    setInterval(trigger, FIVE);
});

/* ------------------------------------------------------------
   10. Player Search — smoother + esports highlight
------------------------------------------------------------ */
document.addEventListener("DOMContentLoaded", () => {
    const input = document.getElementById("playerSearch");
    if (!input) return;

    input.addEventListener("input", () => {
        const q = input.value.toLowerCase();

        document.querySelectorAll(".player-item").forEach((card) => {
            const name = card.dataset.name.toLowerCase();
            const role = card.dataset.role.toLowerCase();

            const visible = name.includes(q) || role.includes(q);
            card.style.display = visible ? "flex" : "none";

            if (visible) {
                card.classList.add("flash-highlight");
                setTimeout(() => card.classList.remove("flash-highlight"), 350);
            }
        });
    });
});

/* ------------------------------------------------------------
   11. Highlight Top Rank Players
------------------------------------------------------------ */
document.addEventListener("DOMContentLoaded", () => {
    const top = ["mythic", "immortal", "radiant", "ace", "conqueror"];

    document.querySelectorAll(".player-item").forEach((card) => {
        const rank = card.dataset.rank.toLowerCase();
        if (!top.includes(rank)) return;

        card.classList.add("top-rank-glow");

        const badge = document.createElement("div");
        badge.className = "top-rank-badge";
        badge.textContent = "⭐ Top Rank Player";
        card.appendChild(badge);
    });
});

/* ------------------------------------------------------------
   12. Popup Player — esports smoother modal
------------------------------------------------------------ */
window.showPopup = function (name, detail) {
    const o = document.getElementById("popupOverlay");
    playUIClick();
    o.style.display = "flex";
    o.style.opacity = "0";

    document.getElementById("popupName").textContent = name;
    document.getElementById("popupDetail").innerHTML = detail;

    setTimeout(() => (o.style.opacity = "1"), 10);
    document.body.style.overflow = "hidden";
};

window.hidePopup = function () {
    const o = document.getElementById("popupOverlay");
    o.style.opacity = "0";
    setTimeout(() => (o.style.display = "none"), 200);
    document.body.style.overflow = "";
};

document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") hidePopup();
});

/* ------------------------------------------------------------
   13. Player Recommendation (unchanged)
------------------------------------------------------------ */
function loadRecommendations(username) {
    fetch("fetch_players.php")
        .then((r) => r.json())
        .then((players) => {
            const origin = players.find((p) => p.name === username);
            if (!origin) return;

            const rec = players
                .filter((p) => p.name !== username && p.game === origin.game)
                .slice(0, 3);

            let html = "<hr><h4>Rekomendasi Pemain Mirip:</h4>";

            if (!rec.length) {
                html += "<p>Tidak ada pemain mirip.</p>";
            } else {
                rec.forEach((p) => {
                    html += `
                        <div class="rec-item">
                            <img src="${p.avatar}" class="rec-avatar">
                            <div><strong>${p.name}</strong><br>${p.game} • ${p.rank}</div>
                        </div>`;
                });
            }

            document.getElementById("popupDetail").innerHTML += html;
        });
}

/* ------------------------------------------------------------
   14. Realtime Status — ONLINE/OFFLINE ping
------------------------------------------------------------ */
function updateRealtimeStatus() {
    fetch("realtime_status.php")
        .then((r) => r.json())
        .then((data) => {
            document.querySelectorAll(".player-item").forEach((card) => {
                const name = card.dataset.name;
                const div = card.querySelector(".player-status");
                if (!div) return;

                const isOnline = data[name] === "Online";
                div.className = `player-status ${isOnline ? "online" : "offline"}`;
                div.textContent = isOnline ? "Online" : "Offline";
            });
        });
}

setInterval(updateRealtimeStatus, 10000);
updateRealtimeStatus();

/* ------------------------------------------------------------
   LAST: Chat Fetch + Send
------------------------------------------------------------ */
function loadChat() {
    $.ajax({
        url: "ajax_chat.php",
        method: "GET",
        data: { action: "fetch" },
        success: function (res) {
            console.log(res);
        }
    });
}

function sendChat() {
    let txt = $("#chatInput").val();
    $.ajax({
        url: "ajax_chat.php",
        method: "POST",
        data: {
            action: "send",
            message: txt
        },
        success: function (res) {
            console.log(res);
        }
    });
}

/* -----------------------------------------
   ELEMENT CHAT
----------------------------------------- */
const chatBox = document.querySelector(".chat-box");
const chatInput = document.getElementById("chatInput");
const chatForm = document.getElementById("chatForm");

let lastMsgId = 0;
let typingTimeout;
let isTypingSent = false;

/* -----------------------------------------
   1. SEND MESSAGE
----------------------------------------- */
function sendChat() {
    let txt = chatInput.value.trim();
    if (txt === "") return;

    $.ajax({
        url: "/page/Pages/ajax_chat.php",
        method: "POST",
        data: {
            action: "send",
            message: txt
        },
        success: function (res) {
            if (res.success) {
                chatInput.value = "";
                isTypingSent = false;
            }
        }
    });
}

/* Submit form */
if (chatForm) {
    chatForm.addEventListener("submit", function (e) {
        e.preventDefault();
        sendChat();
    });
}

/* -----------------------------------------
   2. FETCH CHAT (PSEUDO WEBSOCKET)
----------------------------------------- */
function fetchChat() {
    $.ajax({
        url: "/page/Pages/ajax_chat.php",
        method: "GET",
        data: { action: "fetch" },
        success: function (res) {
            if (!res.success) return;

            let html = "";

            res.messages.forEach((msg) => {
                html += `
                    <div class="chat-bubble ${msg.is_me ? "me" : ""}">
                        <img src="${msg.avatar}" class="chat-avatar">
                        <div class="chat-content">
                            <div class="chat-user">
                                <span class="chat-name">${msg.username}</span>
                                <span class="chat-badge">${msg.badge ?? ""}</span>
                                <span class="chat-level">Lv.${msg.level}</span>
                            </div>
                            <div class="chat-text">${msg.message}</div>
                            <div class="chat-time">${msg.created_at}</div>
                        </div>
                    </div>
                `;
            });

            chatBox.innerHTML = html;

            autoScrollChat();
            animateChatBubbles();
        }
    });
}

setInterval(fetchChat, 900); // 🔥 hampir realtime: 0.9 detik

/* -----------------------------------------
   3. TYPING INDICATOR
----------------------------------------- */
function sendTyping() {
    if (isTypingSent) return;
    isTypingSent = true;

    $.post("/page/Pages/ajax_chat.php", { action: "typing" });

    setTimeout(() => (isTypingSent = false), 1500);
}

if (chatInput) {
    chatInput.addEventListener("input", () => {
        clearTimeout(typingTimeout);
        sendTyping();
    });
}

/* Show typing indicator */
setInterval(() => {
    $.get("/page/Pages/ajax_chat.php", { action: "fetch" }, function (res) {
        if (res.typing) {
            $("#typingIndicator").show();
        } else {
            $("#typingIndicator").hide();
        }
    });
}, 1000);

/* -----------------------------------------
   4. CHAT BUBBLE ANIMATION
----------------------------------------- */
function animateChatBubbles() {
    const bubbles = document.querySelectorAll(".chat-bubble");
    bubbles.forEach((b, i) => {
        b.style.opacity = "0";
        b.style.transform = "translateY(6px)";
        setTimeout(() => {
            b.style.transition = "0.25s";
            b.style.opacity = "1";
            b.style.transform = "translateY(0)";
        }, i * 35);
    });
}