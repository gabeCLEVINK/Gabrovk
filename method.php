<?php

$method = $_GET['method'] ?? '';

$file = __DIR__ .
        "/method/" .
        $method .
        ".php";

if (!file_exists($file)) {

    echo json_encode([
        "error" => [
            "error_code" => 3,
            "error_msg" => "Unknown method"
        ]
    ]);

    exit;
}

require $file;