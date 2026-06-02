<?php

require_once "db.php";

header('Content-Type: application/json');

$username = $_GET['username'] ?? '';
$password = $_GET['password'] ?? '';

$stmt = $pdo->prepare("
SELECT *
FROM users
WHERE username = ?
   OR email = ?
LIMIT 1
");

$stmt->execute([$username,$username]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {

    http_response_code(401);

    echo json_encode([
        "error" => "invalid_password"
    ]);

    exit;
}

if (!password_verify(
        $password,
        $user['password']
)) {
    http_response_code(401);

    echo json_encode([
        "error" => "invalid_password"
    ]);

    exit;
}

$token = bin2hex(random_bytes(32));

$pdo->prepare("
UPDATE users
SET access_token=?
WHERE id=?
")->execute([
    $token,
    $user['id']
]);

echo json_encode([
    "access_token" => $token,
    "user_id" => $user['id']
]);