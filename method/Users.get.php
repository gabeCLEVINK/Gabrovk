<?php

require_once "../db.php";

$id = $_POST['user_ids'] ?? 0;

$stmt = $pdo->prepare("
SELECT *
FROM users
WHERE id = ?
LIMIT 1
");

$stmt->execute([$id]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo json_encode([
        "response" => []
    ]);
    exit;
}

echo json_encode([
    "response" => [[
        "id" => (int)$user['id'],
        "first_name" => (string)($user['first_name'] ?: $user['username']),
        "last_name" => (string)($user['last_name'] ?? ''),
        "photo_100" => (string)($user['avatar'] ?? '')
    ]]
]);