// ===============================
// START BUTTON SESSION CHECK
// ===============================

document.addEventListener("DOMContentLoaded", () => {

    // إذا المستخدم مسجل في نفس الجلسة
    if (sessionStorage.getItem("isAuthenticated") === "true") {

        // تأكد أن الدالة موجودة
        if (typeof window.enableStartButton === "function") {
            window.enableStartButton();
        }
    }
});
