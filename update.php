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
    $item_id = isset($_GET['item_id']) ? $_GET['item_id'] : null;

    if (!$item_id) {
        echo json_encode(["success" => false, "message" => "Missing item ID"]);
        exit;
    }

    $existingItem = checkImage($item_id);

    $updateFields = [];
    if (isset($data['user_id'])) $updateFields['user_id'] = $data['user_id'];
    if (isset($data['item_name'])) $updateFields['item_name'] = $data['item_name'];
    if (isset($data['item_description'])) $updateFields['item_description'] = $data['item_description'];
    if (isset($data['item_category'])) $updateFields['item_category'] = $data['item_category'];
    if (isset($data['availability_status'])) $updateFields['availability_status'] = $data['availability_status'];
    if (isset($data['display_image'])) $updateFields['display_image'] = $data['display_image'];
    if (isset($data['image1'])) $updateFields['image1'] = $data['image1'];
    if (isset($data['image2'])) $updateFields['image2'] = $data['image2'];
    if (isset($data['image3'])) $updateFields['image3'] = $data['image3'];

    if (empty($updateFields)) {
        echo json_encode(["success" => false, "message" => "No fields to update"]);
        exit;
    }

    $setClause = implode(", ", array_map(function ($key) {
        return "$key = ?";
    }, array_keys($updateFields)));
    $stmt = $conn->prepare("UPDATE items SET $setClause, updated_at = NOW() WHERE item_id = ?");
    $params = array_values($updateFields);
    $params[] = $item_id;
    $stmt->bind_param(str_repeat("s", count($updateFields)) . "i", ...$params);
    $result = $stmt->execute();

    if ($result) {
        echo json_encode(["success" => true, "message" => "Item updated successfully"]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to update item"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid request method"]);
}
?>
