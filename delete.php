<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS"); // Allow OPTIONS for preflight
header("Access-Control-Allow-Headers: Content-Type, Authorization"); // Allow necessary headers
header("Access-Control-Allow-Credentials: true");

require_once "./_utils.php";
require_once "../config/_db_conn.php";
global $conn;
$conn = get_conn();


function delete_item($item_id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM items WHERE item_id = ?");
    $stmt->bind_param("i", $item_id);
    return $stmt->execute();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $recived_data = json_decode(file_get_contents('php://input'), true);

    $item_id = trim($recived_data['item_id']);
}

$result = delete_item($item_id);

if ($result) {
    echo json_encode([
        "success" => true,
        "message" => "Item deleted successfully",
        "data" => [
            "item_id" => $item_id
        ]
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Item deletion failed! Please try again",
        "data" => [
            "item_id" => ""
        ]
    ]);
}

