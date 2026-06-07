const result = JSON.parse(localStorage.getItem("test_result"));

if (!result) {
    window.location.href = "index.html";
}

// ==========================
// البيانات العامة
// ==========================
const totalQuestions = result.total;
const correctAnswers = result.correct;
const successRate = Math.round((correctAnswers / totalQuestions) * 100);

// الوقت
const minutes = Math.floor(result.time / 60);
const seconds = result.time % 60;

// عرض الإحصائيات
document.getElementById("totalQuestions").textContent = totalQuestions;
document.getElementById("correctAnswers").textContent = correctAnswers;
document.getElementById("successRate").textContent = successRate + "%";
document.getElementById("timeSpent").textContent =
    `${minutes}:${seconds.toString().padStart(2, "0")}`;

// ==========================
// حساب النسب لكل قسم
// ==========================
const sections = {
    "information-systems": { total: 0, correct: 0 },
    "computer-science": { total: 0, correct: 0 },
    "cybersecurity": { total: 0, correct: 0 },
    "medical-systems": { total: 0, correct: 0 }
};

// توزيع الأسئلة
result.questions.forEach(q => {
    const key =
        q.category === "is" ? "information-systems" :
        q.category === "cs" ? "computer-science" :
        q.category === "cyber" ? "cybersecurity" :
        "medical-systems";

    sections[key].total++;
});

// احتساب الصحيح
result.questions.forEach(q => {
    const isCorrect =
        q.correct === true ||
        q.isCorrect === true ||
        (q.selectedAnswer !== undefined && q.selectedAnswer === q.correctAnswer) ||
        (q.answer !== undefined && q.answer === q.correct);

    if (isCorrect) {
        const key =
            q.category === "is" ? "information-systems" :
            q.category === "cs" ? "computer-science" :
            q.category === "cyber" ? "cybersecurity" :
            "medical-systems";

        sections[key].correct++;
    }
});

// ==========================
// حساب النسبة
// ==========================
function calculatePercent(section) {
    return section.total === 0
        ? 0
        : Math.round((section.correct / section.total) * 100);
}

const infoPercent = calculatePercent(sections["information-systems"]);
const csPercent = calculatePercent(sections["computer-science"]);
const cyberPercent = calculatePercent(sections["cybersecurity"]);
const medicalPercent = calculatePercent(sections["medical-systems"]);

// ==========================
// تحديث النِسَب في الصفحة
// ==========================
document.getElementById("infoSystemsPercent").textContent = infoPercent + "%";
document.getElementById("csPercent").textContent = csPercent + "%";
document.getElementById("cyberPercent").textContent = cyberPercent + "%";
document.getElementById("medicalPercent").textContent = medicalPercent + "%";

document.getElementById("infoSystemsBtnPercent").textContent = infoPercent + "%";
document.getElementById("csBtnPercent").textContent = csPercent + "%";
document.getElementById("cyberBtnPercent").textContent = cyberPercent + "%";
document.getElementById("medicalBtnPercent").textContent = medicalPercent + "%";

// ==========================
// 🎨 خريطة ألوان موحدة (المفتاح للحل)
// ==========================
const COLORS = {
    "information-systems": "#9b5de5", // بنفسجي
    "computer-science": "#339af0",     // أزرق
    "cybersecurity": "#fa5252",        // أحمر
    "medical-systems": "#51cf66"       // أخضر
};

// ==========================
// رسم Pie Chart (ألوان مرتبطة صح ✅)
// ==========================
new Chart(document.getElementById("specializationChart"), {
    type: "pie",
    data: {
        labels: [
            "Information Systems",
            "Computer Science",
            "Cybersecurity",
            "Medical Systems"
        ],
        datasets: [{
            data: [
                infoPercent,
                csPercent,
                cyberPercent,
                medicalPercent
            ],
            backgroundColor: [
                COLORS["information-systems"],
                COLORS["computer-science"],
                COLORS["cybersecurity"],
                COLORS["medical-systems"]
            ],
            borderColor: "#ffffff",
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        }
    }
});

// ==========================
// إزالة أي Event Listeners قديمة
// ==========================
document.querySelectorAll(".specialization-btn").forEach(btn => {
    btn.replaceWith(btn.cloneNode(true));
});

// ==========================
// أزرار التخصص
// ==========================
const percentMap = {
    "information-systems": infoPercent,
    "computer-science": csPercent,
    "cybersecurity": cyberPercent,
    "medical-systems": medicalPercent
};

document.querySelectorAll(".specialization-btn").forEach(btn => {
    btn.addEventListener("click", () => {
        const spec = btn.dataset.specialization;
        const percentValue = percentMap[spec] ?? 0;

        window.location.href =
            `specialization-details.html?spec=${spec}&percentage=${percentValue}`;
    });
});

// ==========================
// حفظ النتيجة
// ==========================
fetch("api/save_result.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
        specialization: result.mainSpecialization,
        total_questions: totalQuestions,
        correct_answers: correctAnswers,
        score: successRate,
        time_spent: result.time,
        cs_percent: csPercent,
        is_percent: infoPercent,
        cyber_percent: cyberPercent,
        medical_percent: medicalPercent
    })
});
