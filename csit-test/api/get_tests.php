<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

require_once 'config.php';

// Get user ID from query parameter
$user_id = isset($_GET['userId']) ? intval($_GET['userId']) : 0;

if ($user_id <= 0) {
    jsonResponse(false, 'Invalid user ID');
}

$conn = getDBConnection();

// Get user's tests
$query = "SELECT * FROM tests WHERE user_id = ? ORDER BY created_at DESC LIMIT 10";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$tests = [];
while ($row = $result->fetch_assoc()) {
    $tests[] = [
        'id' => $row['id'],
        'totalQuestions' => $row['total_questions'],
        'correctAnswers' => $row['correct_answers'],
        'percentage' => floatval($row['percentage']),
        'timeSpent' => $row['time_spent'],
        'specializationData' => json_decode($row['specialization_data'], true) ?? [],
        'answers' => json_decode($row['answers'], true) ?? [],
        'createdAt' => $row['created_at']
    ];
}

$stmt->close();
$conn->close();

jsonResponse(true, 'Tests retrieved successfully', $tests);
?>