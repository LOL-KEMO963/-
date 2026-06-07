// ===============================
// Variables
// ===============================
let questions = [];
let answeredQuestions = [];
let currentIndex = 0;
let selectedAnswer = null;
let correctCount = 0;

let timerInterval;
let totalTime = 0;
let initialTime = 0;

// ===============================
// Elements
// ===============================
const currentQuestionEl = document.getElementById("currentQuestion");
const totalQuestionsEl = document.getElementById("totalQuestions");
const timeLeftEl = document.getElementById("timeLeft");

const questionTextEl = document.getElementById("questionText");
const optionsContainer = document.getElementById("optionsContainer");

const confirmBtn = document.getElementById("confirmBtn");
const nextBtn = document.getElementById("nextBtn");

const progressText = document.getElementById("progressText");
const progressFill = document.getElementById("progressFill");

const completionModal = document.getElementById("completionModal");

// ===============================
// Get total questions from URL
// ===============================
const params = new URLSearchParams(window.location.search);
const totalQuestions = parseInt(params.get("questions")) || 40;
totalQuestionsEl.textContent = totalQuestions;

// ===============================
// Set time
// ===============================
if (totalQuestions === 40) totalTime = 30 * 60;
else if (totalQuestions === 60) totalTime = 45 * 60;
else totalTime = 60 * 60;

initialTime = totalTime;

// ===============================
// Timer
// ===============================
function startTimer() {
    timerInterval = setInterval(() => {
        let m = Math.floor(totalTime / 60);
        let s = totalTime % 60;

        timeLeftEl.textContent = `${m}:${s.toString().padStart(2, "0")}`;

        if (totalTime <= 0) finishTest();
        totalTime--;
    }, 1000);
}

// ===============================
// Fetch questions
// ===============================
fetch(`api/get_questions.php?total=${totalQuestions}`)
    .then(res => res.json())
    .then(data => {
        questions = data.questions;
        startTimer();
        showQuestion();
    });

// ===============================
// Show Question
// ===============================
function showQuestion() {
    selectedAnswer = null;
    confirmBtn.disabled = true;
    nextBtn.disabled = true;

    optionsContainer.innerHTML = "";

    const q = questions[currentIndex];

    currentQuestionEl.textContent = currentIndex + 1;
    questionTextEl.textContent = q.question;

    updateProgress();

    nextBtn.textContent =
        currentIndex === questions.length - 1
            ? "Finish Exam"
            : "Next Question ›";

    const optionsArray = [
        { key: "a", text: q.option_a },
        { key: "b", text: q.option_b },
        { key: "c", text: q.option_c },
        { key: "d", text: q.option_d }
    ];

    optionsArray.sort(() => Math.random() - 0.5);

    optionsArray.forEach(opt => {
        const div = document.createElement("div");
        div.className = "option";
        div.dataset.value = opt.key;
        div.textContent = opt.text;
        div.onclick = () => selectOption(div);
        optionsContainer.appendChild(div);
    });
}

// ===============================
// Select Option
// ===============================
function selectOption(el) {
    document.querySelectorAll(".option").forEach(opt =>
        opt.classList.remove("selected")
    );

    el.classList.add("selected");
    selectedAnswer = el.dataset.value;
    confirmBtn.disabled = false;
}

// ===============================
// Confirm Answer (✔ الربط الصحيح)
// ===============================
confirmBtn.onclick = () => {
    if (!selectedAnswer) return;

    const q = questions[currentIndex];
    const correct = q.correct_answer.toLowerCase();

    q.selectedAnswer = selectedAnswer;
    q.isCorrect = selectedAnswer === correct;

    document.querySelectorAll(".option").forEach(opt => {
        opt.onclick = null;
        const value = opt.dataset.value;

        // إزالة أي ألوان سابقة
        opt.classList.remove("correct", "incorrect");

        // 🟢 الإجابة الصحيحة
        if (value === correct) {
            opt.classList.add("correct");
        }

        // 🔴 الإجابة الخاطئة المختارة
        if (value === selectedAnswer && value !== correct) {
            opt.classList.add("incorrect");
        }
    });

    if (q.isCorrect) correctCount++;

    confirmBtn.disabled = true;
    nextBtn.disabled = false;
};

// ===============================
// Next / Finish
// ===============================
nextBtn.onclick = () => {
    if (currentIndex === questions.length - 1) {
        finishTest();
    } else {
        currentIndex++;
        showQuestion();
    }
};

// ===============================
// Progress
// ===============================
function updateProgress() {
    const percent = Math.round((currentIndex / questions.length) * 100);
    progressText.textContent = `${percent}%`;
    progressFill.style.width = `${percent}%`;
}

// ===============================
// Finish Test
// ===============================
function finishTest() {
    clearInterval(timerInterval);

    const timeSpent = initialTime - totalTime;

    localStorage.setItem("test_result", JSON.stringify({
        total: totalQuestions,
        correct: correctCount,
        time: timeSpent,
        questions: questions
    }));

    completionModal.classList.add("active");
}
