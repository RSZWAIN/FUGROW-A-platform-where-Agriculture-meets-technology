<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS"); // Allow OPTIONS for preflight
header("Access-Control-Allow-Headers: Content-Type, Authorization"); // Allow necessary headers
header("Access-Control-Allow-Credentials: true");

require_once "./_utils.php";
require_once "../config/_db_conn.php";
global $conn;
$conn = get_conn();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $recived_data = json_decode(file_get_contents('php://input'), true);

    $user_id = trim($recived_data['user_id']);
}

$status = get_public_info_by_id($user_id);

if ($status) {
    echo json_encode([
        "success" => true,
        "message" => "Info fetched successfully",
        "data" => $status
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "No info found for the given user ID",
        "data" => []
    ]);
}
