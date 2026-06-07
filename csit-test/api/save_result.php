<?php
session_start();

header("Content-Type: application/json; charset=UTF-8");

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "message" => "User not logged in"
    ]);
    exit;
}

require_once __DIR__ . "/../config.php"; 

$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid JSON payload"
    ]);
    exit;
}

try {
    $stmt = $conn->prepare("
        INSERT INTO tests (
            user_id,
            specialization,
            total_questions,
            correct_answers,
            score,
            cs_percent,
            is_percent,
            cyber_percent,
            medical_percent,
            time_spent_seconds
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $_SESSION['user_id'],
        $data['specialization'],
        $data['total_questions'],
        $data['correct_answers'],
        $data['score'],
        $data['cs_percent'],
        $data['is_percent'],
        $data['cyber_percent'],
        $data['medical_percent'],
        $data['time_spent']
    ]);

    echo json_encode([
        "success" => true
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Database error"
    ]);
}
