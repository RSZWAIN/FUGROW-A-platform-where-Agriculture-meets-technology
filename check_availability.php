<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS"); // Allow OPTIONS for preflight
header("Access-Control-Allow-Headers: Content-Type, Authorization"); // Allow necessary headers
header("Access-Control-Allow-Credentials: true");

require_once "../_utils.php";
require_once "../config/_db_conn.php";
global $conn;
$conn = get_conn();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $recived_data = json_decode(file_get_contents('php://input'), true);

    $item_id = trim($recived_data['item_id']);
}

$status = check_availability($item_id);

if ($status) {
    echo json_encode([
        "success" => true,
        "message" => "Item availability checked successfully",
        "data" => [
            "item_id" => $item_id,
            "availability_status" => $status
        ]
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Item availability check failed! Please try again",
        "data" => [
            "item_id" => "",
            "availability_status" => ""
        ]
    ]);
}
