// ===============================
// REGISTER LOGIC (MODAL ONLY)
// ===============================
document.addEventListener("DOMContentLoaded", () => {

    const form = document.getElementById("loginForm");
    if (!form) return;

    // ===============================
    // CLOSE REGISTER MODAL
    // ===============================
    const loginModal = document.getElementById("loginModal");
    const closeModal = document.getElementById("closeModal");
    const cancelLogin = document.getElementById("cancelLogin");

    if (closeModal) {
        closeModal.addEventListener("click", () => {
            loginModal.classList.remove("active");
        });
    }

    if (cancelLogin) {
        cancelLogin.addEventListener("click", () => {
            loginModal.classList.remove("active");
        });
    }

    // ===============================
    // REGISTER SUBMIT
    // ===============================
    form.addEventListener("submit", async (e) => {
        e.preventDefault();

        const username = document.getElementById("modalUsername").value.trim();
        const password = document.getElementById("modalPassword").value.trim();
        const confirm = document.getElementById("confirmPassword").value.trim();

        const errorAlert = document.getElementById("errorAlert");
        const successAlert = document.getElementById("successAlert");

        errorAlert.style.display = "none";
        successAlert.style.display = "none";

        if (!username || !password || !confirm) {
            errorAlert.innerText = "Please fill all fields";
            errorAlert.style.display = "block";
            return;
        }

        if (password !== confirm) {
            errorAlert.innerText = "Passwords do not match";
            errorAlert.style.display = "block";
            return;
        }

        const email = `${username}@test.com`;

        try {
            const res = await fetch("/csit-test/api/register.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
                    full_name: username,
                    email,
                    password
                })
            });

            const text = await res.text();

            let data;
            try {
                data = JSON.parse(text);
            } catch (e) {
                throw new Error("Server error during registration");
            }

            if (!data.success) {
                throw new Error(data.message || "Registration failed");
            }


            // ✅ Auth after register
            sessionStorage.setItem("isAuthenticated", "true");
            sessionStorage.setItem("username", username);

            if (typeof enableStartButton === "function") {
                enableStartButton();
            }

            successAlert.innerText = "Registration successful!";
            successAlert.style.display = "block";

            setTimeout(() => {
                document.getElementById("loginModal")?.classList.remove("active");
            }, 1000);

        } catch (err) {
            errorAlert.innerText = err.message || "Registration failed";
            errorAlert.style.display = "block";
        }
    });
});
