<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS"); // Allow OPTIONS for preflight
header("Access-Control-Allow-Headers: Content-Type, Authorization"); // Allow necessary headers
header("Access-Control-Allow-Credentials: true");

require_once "../config/_db_conn.php";
require_once "./_utils.php";

global $conn;
$conn =get_conn();





if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $recived_data = json_decode(file_get_contents('php://input'), true);

    $username = trim($recived_data['name']);
    $email = trim($recived_data['email']);
    $password = trim($recived_data['password']);
    $role = $recived_data['role'];

    print_r($recived_data);

    if (user_exists($email)) {
        echo json_encode([
            "success" => false,
            "message" => "Email is already registered!",
            "data" => [
                "userid" => "",
                "email" => ""
            ]
        ]);
    } else {
        $status = register_user($username, $email, $password, $role);
        if ($status) {
            $user = verify_and_login($email, $password);
            if ($user) {
                echo json_encode([
                    "success" => true,
                    "message" => "Signup successful",
                    "data" => [
                        "userid" => $user['user_id'],
                        "email" => $user['email'],
                        "username" => $user['username']
                    ]
                ]);
            }
        } else {
            echo json_encode([
                "success" => false,
                "message" => "Signup failed! Please try again",
                "data" => [
                    "userid" => "",
                    "email" => "",
                    "username" => ""
                ]
            ]);
        }
    }
}