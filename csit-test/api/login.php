<?php
declare(strict_types=1);

session_start();

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../config.php";

// تنظيف أي مخرجات
ob_clean();

// قراءة JSON
$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid JSON input"
    ]);
    exit;
}

$username = trim($data["username"] ?? "");
$password = $data["password"] ?? "";

if ($username === "" || $password === "") {
    echo json_encode([
        "success" => false,
        "message" => "Missing username or password"
    ]);
    exit;
}

// تحويل username إلى email
$email = $username . "@test.com";

try {
    $stmt = $conn->prepare(
        "SELECT id, full_name, password FROM users WHERE email = ? LIMIT 1"
    );
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo json_encode([
            "success" => false,
            "message" => "User not found"
        ]);
        exit;
    }

    if (!password_verify($password, $user["password"])) {
        echo json_encode([
            "success" => false,
            "message" => "Incorrect password"
        ]);
        exit;
    }

    // ✅ حفظ المستخدم في Session
    $_SESSION["user_id"] = $user["id"];
    $_SESSION["full_name"] = $user["full_name"];

    echo json_encode([
        "success" => true,
        "user" => [
            "id" => $user["id"],
            "username" => $user["full_name"]
        ]
    ]);
    exit;

} catch (Throwable $e) {
    echo json_encode([
        "success" => false,
        "message" => "Server error"
    ]);
    exit;
}
