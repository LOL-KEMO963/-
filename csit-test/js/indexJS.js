console.log("INDEX JS LOADED ✅");

// ===============================
// INDEX JS - UI & AUTH LOGIC
// ===============================

// ===============================
// Application State
// ===============================
const AppState = {
    isAuthenticated: false
};

// ===============================
// DOM Elements
// ===============================
const DOM = {
    loginBtn: null,
    signInBtn: null,   // ✅ زر جديد
    startBtn: null,
    usernameInput: null,
    passwordInput: null
};

// ===============================
// Utilities
// ===============================
const Utils = {
    showNotification(message, type = 'info') {
        const old = document.querySelector('.notification');
        if (old) old.remove();

        const div = document.createElement('div');
        div.textContent = message;

        div.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 14px 20px;
            background: ${
                type === 'error'
                    ? '#ff6b6b'
                    : type === 'success'
                    ? '#51cf66'
                    : '#6c5ce7'
            };
            color: #fff;
            border-radius: 8px;
            z-index: 9999;
            font-weight: 600;
        `;

        document.body.appendChild(div);
        setTimeout(() => div.remove(), 4000);
    }
};

// ===============================
// Enable Start Button (GLOBAL)
// ===============================
window.enableStartButton = function () {
    if (!DOM.startBtn) return;

    DOM.startBtn.disabled = false;
    DOM.startBtn.style.opacity = "1";

    AppState.isAuthenticated = true;
    sessionStorage.setItem("isAuthenticated", "true");
};

// ===============================
// Init DOM
// ===============================
function initDOM() {
    DOM.loginBtn = document.getElementById('loginBtn');
    DOM.signInBtn = document.getElementById('signInBtn'); // ✅
    DOM.startBtn = document.getElementById('startBtn');
    DOM.usernameInput = document.getElementById('username');
    DOM.passwordInput = document.getElementById('password');
}

// ===============================
// LOGIN HANDLER (تحقق فقط)
// ===============================
async function handleLogin() {
    const username = DOM.usernameInput.value.trim();
    const password = DOM.passwordInput.value.trim();

    // ❌ لا فتح مودل هنا بعد الآن
    if (!username || !password) {
        Utils.showNotification("Enter username and password", "error");
        return;
    }

    try {
        const res = await fetch("/csit-test/api/login.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ username, password })
        });

        const data = await res.json();

        // ✅ تسجيل دخول ناجح
        if (data.success) {
            sessionStorage.setItem("isAuthenticated", "true");
            sessionStorage.setItem("user_id", data.user.id);
            sessionStorage.setItem("username", data.user.username);

            enableStartButton();

            Utils.showNotification(
                `Welcome ${data.user.username}`,
                "success"
            );
            return;
        }

        // ❌ فشل
        Utils.showNotification(data.message || "Login failed", "error");

    } catch (err) {
        console.error(err);
        Utils.showNotification("Server error during login", "error");
    }
}

// ===============================
// App Init
// ===============================
function initApp() {

    // ❌ لا تسجيل تلقائي
    AppState.isAuthenticated = false;
    sessionStorage.removeItem("isAuthenticated");

    initDOM();

    // START مغلق افتراضيًا
    if (DOM.startBtn) {
        DOM.startBtn.disabled = true;
        DOM.startBtn.style.opacity = '0.5';
    }

    // ===============================
    // LOGIN BUTTON (تحقق فقط)
    // ===============================
    if (DOM.loginBtn) {
        DOM.loginBtn.addEventListener('click', handleLogin);
    }

    // Enter key
    if (DOM.passwordInput) {
        DOM.passwordInput.addEventListener("keydown", e => {
            if (e.key === "Enter") {
                handleLogin();
            }
        });
    }

    // ===============================
    // SIGN IN BUTTON (تسجيل جديد)
    // ===============================
    if (DOM.signInBtn) {
        DOM.signInBtn.addEventListener("click", () => {
            document.getElementById("loginModal")?.classList.add("active");
            document.body.style.overflow = "hidden";
        });
    }

    // ===============================
    // START TEST BUTTON
    // ===============================
    if (DOM.startBtn) {
        DOM.startBtn.addEventListener('click', () => {

            const isAuth =
                AppState.isAuthenticated ||
                sessionStorage.getItem("isAuthenticated") === "true";

            if (!isAuth) {
                Utils.showNotification('Please login first', 'error');
                return;
            }

            const modal = document.getElementById('startTestModal');
            if (modal) {
                modal.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        });
    }

    // ===============================
    // MODALS NAVIGATION
    // ===============================
    ['closeStartModal', 'cancelStart'].forEach(id => {
        const btn = document.getElementById(id);
        if (btn) {
            btn.addEventListener('click', () => {
                document.getElementById('startTestModal')?.classList.remove('active');
                document.body.style.overflow = 'auto';
            });
        }
    });

    const questionsOption = document.getElementById('questionsOption');
    if (questionsOption) {
        questionsOption.addEventListener('click', () => {
            document.getElementById('startTestModal')?.classList.remove('active');
            document.getElementById('questionsModal')?.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    }

    const instructionsOption = document.getElementById('instructionsOption');
    if (instructionsOption) {
        instructionsOption.addEventListener('click', () => {
            document.getElementById('startTestModal')?.classList.remove('active');
            document.body.style.overflow = 'auto';
            window.location.href = 'instructions.html';
        });
    }

    document.querySelectorAll('.question-option').forEach(option => {
        option.addEventListener('click', () => {
            document.querySelectorAll('.question-option')
                .forEach(o => o.classList.remove('selected'));
            option.classList.add('selected');
        });
    });

    const startQuestionsBtn = document.getElementById('startQuestions');
    if (startQuestionsBtn) {
        startQuestionsBtn.addEventListener('click', () => {
            const selected = document.querySelector('.question-option.selected');
            if (!selected) {
                Utils.showNotification('Please select number of questions', 'error');
                return;
            }
            window.location.href = `test.html?questions=${selected.dataset.questions}`;
        });
    }

    ['closeQuestionsModal', 'cancelQuestions'].forEach(id => {
        const btn = document.getElementById(id);
        if (btn) {
            btn.addEventListener('click', () => {
                document.getElementById('questionsModal')?.classList.remove('active');
                document.body.style.overflow = 'auto';
            });
        }
    });
}

document.addEventListener('DOMContentLoaded', initApp);
