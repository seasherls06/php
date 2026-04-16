<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);

if (empty($data['name']) || empty($data['email'])) {
    echo json_encode([
        "message" => "Name and email are required."
    ]);
} else {
    echo json_encode([
        "message" => "Thank you " . $data['name'] . "! Your message has been received."
    ]);
}
?>