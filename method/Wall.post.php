<?php

require_once "../auth.php";

$user = auth();

if (!$user) {
    exit;
}

$text = $_POST['message'] ?? '';

$stmt = $pdo->prepare("
INSERT INTO posts(
    user_id,
    text
)
VALUES(
    ?,
    ?
)
");

$stmt->execute([
    $user['id'],
    $text
]);

echo json_encode([
    "response" => 1
]);