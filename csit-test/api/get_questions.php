<?php
session_start();
header("Content-Type: application/json");

// عدد الأسئلة
$totalQuestions = isset($_GET['total']) ? (int)$_GET['total'] : 40;

// التوزيع الثابت
$distributionMap = [
    40 => 10,
    60 => 15,
    80 => 20
];

if (!isset($distributionMap[$totalQuestions])) {
    echo json_encode(["status" => "error", "message" => "Invalid total"]);
    exit;
}

$perCategory = $distributionMap[$totalQuestions];

// ملفات الأقسام
$categories = [
    "cs" => "../questions_data/computer_science.csv",
    "is" => "../questions_data/information_systems.csv",
    "cyber" => "../questions_data/cybersecurity.csv",
    "medical" => "../questions_data/medical_systems.csv"
];

$finalQuestions = [];

/**
 * قراءة CSV وتحويله لمصفوفة
 */
function readCSV($filePath, $category) {
    $questions = [];
    if (($handle = fopen($filePath, "r")) !== FALSE) {
        $header = fgetcsv($handle); // skip header
        while (($data = fgetcsv($handle)) !== FALSE) {
            $questions[] = [
    "question" => $data[1],
    "option_a" => $data[2],
    "option_b" => $data[3],
    "option_c" => $data[4],
    "option_d" => $data[5],
    "correct_answer" => strtolower($data[6]),
    "category" => $category
];

        }
        fclose($handle);
    }
    return $questions;
}

// سحب الأسئلة من كل قسم
foreach ($categories as $key => $file) {
    $questions = readCSV($file, $key);
    shuffle($questions);
    $finalQuestions = array_merge(
        $finalQuestions,
        array_slice($questions, 0, $perCategory)
    );
}

// خلط جميع الأسئلة
shuffle($finalQuestions);

// حفظ بالجلسة
$_SESSION['test_questions'] = $finalQuestions;
$_SESSION['total_questions'] = $totalQuestions;
$_SESSION['current_question'] = 0;
$_SESSION['answers'] = [];
$_SESSION['start_time'] = time();

echo json_encode([
    "status" => "success",
    "total" => $totalQuestions,
    "questions" => $finalQuestions
]);
