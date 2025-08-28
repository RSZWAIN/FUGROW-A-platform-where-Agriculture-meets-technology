<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS"); // Allow OPTIONS for preflight
header("Access-Control-Allow-Headers: Content-Type, Authorization"); // Allow necessary headers
header("Access-Control-Allow-Credentials: true");

require_once "../_utils.php";
require_once "../config/_db_conn.php";
global $conn;
$conn = get_conn();

function get_all_blogs()
{
    global $conn;

    $sql = "SELECT * FROM blogs ORDER BY post_date DESC";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $blogs = [];
        while ($row = $result->fetch_assoc()) {
            $post = [
                "post_id" => $row['post_id'],
                "post_title" => $row['post_title'],
                "post_content" => $row['post_content'],
                "post_author" => $row['post_author'],
                "post_date" => $row['post_date']
            ];
            array_push($blogs, $post);
        }
        return $blogs;
    } else {
        return false;
    }
}


function get_recent_blogs($range = 5)
{
    global $conn;

    $sql = "SELECT * FROM blogs ORDER BY post_date DESC LIMIT $range";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $blogs = [];
        while ($row = $result->fetch_assoc()) {
            $post = [
                "post_id" => $row['post_id'],
                "post_title" => $row['post_title'],
                "post_content" => $row['post_content'],
                "post_author" => $row['post_author'],
                "post_date" => $row['post_date']
            ];
            array_push($blogs, $post);
        }
        return $blogs;
    } else {
        return false;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['range'])) {
        $range = $_GET['range'];
        $blogs = get_recent_blogs($range);
        if ($blogs) {
            echo json_encode($blogs);
        } else {
            http_response_code(404);
            echo json_encode(["message" => "No blogs found"]);
        }
    } else {
        $blogs = get_all_blogs();
        if ($blogs) {
            echo json_encode($blogs);
        } else {
            http_response_code(404);
            echo json_encode(["message" => "No blogs found"]);
        }
    }
} else {
    http_response_code(405);
    echo json_encode(["message" => "Method not allowed"]);
}