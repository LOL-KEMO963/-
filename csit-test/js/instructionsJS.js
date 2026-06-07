document.addEventListener('DOMContentLoaded', () => {
    // ===============================
    // زر Start Test Now
    // ===============================
    const startTestBtn = document.querySelector('.start-test-btn');
    if (startTestBtn) {
        startTestBtn.addEventListener('click', () => {
            const modal = document.getElementById('questionsModal');
            if (modal) {
                modal.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        });
    }

    // ===============================
    // إغلاق نافذة اختيار الأسئلة
    // ===============================
    ['closeQuestionsModal', 'cancelQuestions'].forEach(id => {
        const btn = document.getElementById(id);
        if (btn) {
            btn.addEventListener('click', () => {
                const modal = document.getElementById('questionsModal');
                if (modal) modal.classList.remove('active');
                document.body.style.overflow = 'auto';
            });
        }
    });

    // ===============================
    // اختيار عدد الأسئلة
    // ===============================
    document.querySelectorAll('.question-option').forEach(option => {
        option.addEventListener('click', () => {
            document.querySelectorAll('.question-option')
                .forEach(o => o.classList.remove('selected'));
            option.classList.add('selected');
        });
    });

    // ===============================
    // GO → الانتقال للاختبار
    // ===============================
    const startQuestionsBtn = document.getElementById('startQuestions');
    if (startQuestionsBtn) {
        startQuestionsBtn.addEventListener('click', () => {
            const selected = document.querySelector('.question-option.selected');
            if (!selected) {
                alert('Please select number of questions');
                return;
            }

            const count = selected.dataset.questions;
            window.location.href = `test.html?questions=${count}`;
        });
    }

});
