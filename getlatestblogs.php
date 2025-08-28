<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS"); // Allow OPTIONS for preflight
header("Access-Control-Allow-Headers: Content-Type, Authorization"); // Allow necessary headers
header("Access-Control-Allow-Credentials: true");

require_once "./_utils.php";
require_once "../config/_db_conn.php";
require_once "../get_info/_utils.php";


global $conn;
$conn = get_conn();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $recived_data = json_decode(file_get_contents('php://input'), true);

    $limit = trim($recived_data['limit']);

}

$results = get_latest_blogs($limit);

if ($results) {
    echo json_encode([
        "success" => true,
        "message" => "Blogs fetched successfully",
        "data" => $results
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "No blogs found",
        "data" => []
    ]);
}