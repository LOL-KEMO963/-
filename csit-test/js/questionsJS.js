// Preload Questions Before Entering Test Page

document.addEventListener('DOMContentLoaded', () => {

    const startBtn = document.getElementById('startQuestions');
    if (!startBtn) return;

    startBtn.addEventListener('click', async () => {
        const selected = document.querySelector('.question-option.selected');
        if (!selected) {
            alert('Please select number of questions');
            return;
        }

        const count = selected.dataset.questions;

        // شاشة تحميل واضحة
        startBtn.textContent = 'Loading Questions...';
        startBtn.disabled = true;

        try {
            const res = await fetch(`get_questions.php?count=${count}`);
            const data = await res.json();

            if (!data.success || !data.questions.length) {
                throw new Error('Failed to load questions');
            }

            // تخزين الأسئلة مؤقتًا
            sessionStorage.setItem('examQuestions', JSON.stringify(data.questions));
            sessionStorage.setItem('examCount', count);

            // الانتقال للاختبار
            window.location.href = 'test.html';

        } catch (e) {
            console.error(e);
            alert('Error loading questions. Please try again.');
            startBtn.disabled = false;
            startBtn.textContent = 'GO';
        }
    });

});
