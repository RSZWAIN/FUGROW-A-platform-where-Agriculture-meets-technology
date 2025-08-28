<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Credentials: true");

require_once "./_utils.php";
require_once "../config/_db_conn.php";
global $conn;
$conn = get_conn();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data['user_id'], $data['item_name'], $data['item_description'], $data['item_category'], $data['availability_status'], $data['display_image'])) {
        echo json_encode(["success" => false, "message" => "Missing required fields"]);
        exit;
    }

    $user_id = $data['user_id'];
    $item_name = $data['item_name'];
    $item_description = $data['item_description'];
    $item_category = $data['item_category'];
    $availability_status = $data['availability_status'];
    $display_image = !empty($data['display_image']) ? $data['display_image'] : null;
    $image1 = !empty($data['image1']) ? $data['image1'] : null;
    $image2 = !empty($data['image2']) ? $data['image2'] : null;
    $image3 = !empty($data['image3']) ? $data['image3'] : null;

    $result = createItem($user_id, $item_name, $item_description, $item_category, $availability_status, $display_image, $image1, $image2, $image3);

    if ($result) {
        echo json_encode(["success" => true, "message" => "Item created successfully"]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to create item"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid request method"]);
}

