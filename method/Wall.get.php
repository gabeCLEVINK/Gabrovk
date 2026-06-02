<?php

require_once "../db.php";

$userID = $_POST['owner_id'] ?? 0;

$stmt = $pdo->prepare("
SELECT *
FROM posts
WHERE user_id=?
ORDER BY id DESC
");

$stmt->execute([$userID]);

$items = [];

while($row = $stmt->fetch(PDO::FETCH_ASSOC))
{
    $items[] = $row;
}

echo json_encode([
    "response" => [
        "count" => count($items),
        "items" => $items
    ]
]);