<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS"); // Allow OPTIONS for preflight
header("Access-Control-Allow-Headers: Content-Type, Authorization"); // Allow necessary headers
header("Access-Control-Allow-Credentials: true");

require_once "./_utils.php";
require_once "../config/_db_conn.php";
global $conn;
$conn = get_conn();

function createItem($user_id, $item_name, $item_description, $item_category, $availability_status, $display_image, $image1 = null, $image2 = null, $image3 = null) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO items (user_id, item_name, item_description, item_category, availability_status, display_image, image1, image2, image3, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
    $stmt->bind_param("issssssss", $user_id, $item_name, $item_description, $item_category, $availability_status, base64_decode($display_image), base64_decode($image1), base64_decode($image2), base64_decode($image3));
    return $stmt->execute();
}

function updateItemName($item_id, $item_name) {
    global $conn;
    $stmt = $conn->prepare("UPDATE items SET item_name = ?, updated_at = NOW() WHERE item_id = ?");
    $stmt->bind_param("si", $item_name, $item_id);
    return $stmt->execute();
}

function updateItemDescription($item_id, $item_description) {
    global $conn;
    $stmt = $conn->prepare("UPDATE items SET item_description = ?, updated_at = NOW() WHERE item_id = ?");
    $stmt->bind_param("si", $item_description, $item_id);
    return $stmt->execute();
}

function updateItemStatus($item_id, $availability_status) {
    global $conn;
    $stmt = $conn->prepare("UPDATE items SET availability_status = ?, updated_at = NOW() WHERE item_id = ?");
    $stmt->bind_param("si", $availability_status, $item_id);
    return $stmt->execute();
}

function updateItemImages($item_id, $display_image, $image1 = null, $image2 = null, $image3 = null) {
    global $conn;
    $stmt = $conn->prepare("UPDATE items SET display_image = ?, image1 = ?, image2 = ?, image3 = ?, updated_at = NOW() WHERE item_id = ?");
    $stmt->bind_param("ssssi", base64_decode($display_image), base64_decode($image1), base64_decode($image2), base64_decode($image3), $item_id);
    return $stmt->execute();
}

function checkImage($item_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT display_image, image1, image2, image3 FROM items WHERE item_id = ?");
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $images = $result->fetch_assoc();
    return [
        'display_image' => base64_encode($images['display_image']),
        'image1' => base64_encode($images['image1']),
        'image2' => base64_encode($images['image2']),
        'image3' => base64_encode($images['image3'])
    ];
}



function get_items()
{
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM items where availability_status = 'available'");
    $stmt->execute();
    $result = $stmt->get_result();
    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
    return $items;

}



?>