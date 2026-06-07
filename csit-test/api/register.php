<?php
declare(strict_types=1);

session_start();

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require_once __DIR__ . "/../config.php";

// قراءة JSON
$input = json_decode(file_get_contents("php://input"), true);

if (!is_array($input)) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid JSON payload"
    ]);
    exit;
}

// التحقق من الحقول
if (
    empty($input["full_name"]) ||
    empty($input["email"]) ||
    empty($input["password"])
) {
    echo json_encode([
        "success" => false,
        "message" => "Missing fields"
    ]);
    exit;
}

$full_name = trim($input["full_name"]);
$email     = trim($input["email"]);
$password  = $input["password"];

// التحقق من وجود الإيميل
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);

if ($stmt->fetch()) {
    echo json_encode([
        "success" => false,
        "message" => "Email already exists"
    ]);
    exit;
}

// تشفير كلمة المرور
$hashed = password_hash($password, PASSWORD_DEFAULT);

// إدخال المستخدم
$stmt = $conn->prepare("
    INSERT INTO users (full_name, email, password)
    VALUES (?, ?, ?)
");

if ($stmt->execute([$full_name, $email, $hashed])) {

    $userId = (int)$conn->lastInsertId();

    // إنشاء Session
    $_SESSION["user_id"]   = $userId;
    $_SESSION["full_name"] = $full_name;

    echo json_encode([
        "success" => true,
        "user" => [
            "id" => $userId,
            "username" => $full_name
        ]
    ]);
    exit;
}

echo json_encode([
    "success" => false,
    "message" => "Database error"
]);
