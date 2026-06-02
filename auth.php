<?php

require_once "db.php";

function auth()
{
    global $pdo;

    $token = $_POST['access_token'] ?? '';

    $stmt = $pdo->prepare("
        SELECT *
        FROM users
        WHERE access_token = ?
        LIMIT 1
    ");

    $stmt->execute([$token]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}