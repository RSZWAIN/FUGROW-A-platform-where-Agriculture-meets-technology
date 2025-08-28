<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS"); // Allow OPTIONS for preflight
header("Access-Control-Allow-Headers: Content-Type, Authorization"); // Allow necessary headers
header("Access-Control-Allow-Credentials: true");

require_once "./_utils.php";
require_once "../config/_db_conn.php";
global $conn;
$conn = get_conn();


function get_available_mentors()
{
    global $conn;

    $sql = "SELECT * FROM mentors WHERE availability = 1";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $mentors = [];
        while ($row = $result->fetch_assoc()) {
            $mentor = [
                "mentor_id" => $row['mentor_id'],
                "mentor_name" => $row['mentor_name'],
                "mentor_email" => $row['mentor_email'],
                "mentor_phone" => $row['mentor_phone'],
                "mentor_specialization" => $row['mentor_specialization'],
                "is_available" => $row['is_available']
            ];
            array_push($mentors, $mentor);
        }
        return $mentors;
    } else {
        return false;
    }

}