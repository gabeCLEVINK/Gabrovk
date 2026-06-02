<?php

require_once "../db.php";

$items = [];
$profiles = [];

$stmt = $pdo->query("
    SELECT
        posts.*,
        users.username,
        users.avatar
    FROM posts
    LEFT JOIN users ON users.id = posts.user_id
    ORDER BY posts.id DESC
    LIMIT 15
");

while ($post = $stmt->fetch(PDO::FETCH_ASSOC))
{
    $items[] = [
        "type" => "post",
        "from_id" => (int)$post['user_id'],
        "post_id" => (int)$post['id'],
        "text" => $post['text'] ?? "",
        "date" => time()
    ];

    $profiles[$post['user_id']] = [
        "id" => (int)$post['user_id'],
        "first_name" => $post['username'] ?? "",
        "last_name" => "",
        "photo_100" => $post['avatar'] ?? ""
    ];
}

echo json_encode([
    "response" => [
        "items" => array_values($items),
        "profiles" => array_values($profiles),
        "groups" => [],
        "next_from" => ""
    ]
]);