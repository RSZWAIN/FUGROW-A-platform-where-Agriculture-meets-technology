<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS"); // Allow OPTIONS for preflight
header("Access-Control-Allow-Headers: Content-Type, Authorization"); // Allow necessary headers
header("Access-Control-Allow-Credentials: true");

require_once "./_utils.php";
require_once "../config/_db_conn.php";
global $conn;
$conn = get_conn();
function get_messages($user_id, $friend_id)
{

    global $conn;
    $sql = "SELECT * FROM messages WHERE (sender_id = $user_id AND receiver_id = $friend_id) OR (sender_id = $friend_id AND receiver_id = $user_id) ORDER BY time ASC";

    $result = $conn->query($sql);
    $data = [];

    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

//    sending format:
//    {
//        "sender": "user_id",
//        "receiver": "friend_id",
//
//    }



    return $data;
}

function get_message_upto($user_id,$friend_id,$range=50)
{
    global $conn;
    $sql = "SELECT * FROM messages WHERE (sender_id = $user_id AND receiver_id = $friend_id) OR (sender_id = $friend_id AND receiver_id = $user_id) ORDER BY time DESC LIMIT $range";

    $result = $conn->query($sql);
    $data = [];

    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    return $data;

}

function get_message_range($user_id,$friend_id,$range_from=5,$range_to=50)
{
    global $conn;
    $sql = "SELECT * FROM messages WHERE (sender_id = $user_id AND receiver_id = $friend_id) OR (sender_id = $friend_id AND receiver_id = $user_id) ORDER BY time DESC LIMIT $range_from,$range_to";

    $result = $conn->query($sql);
    $data = [];

    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    return $data;

}


