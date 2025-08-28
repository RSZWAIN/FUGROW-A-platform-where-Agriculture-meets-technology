<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS"); // Allow OPTIONS for preflight
header("Access-Control-Allow-Headers: Content-Type, Authorization"); // Allow necessary headers
header("Access-Control-Allow-Credentials: true");





require_once "../config/_db_conn.php";
require_once "./_utils.php";
global $conn;
$conn = get_conn();

//{
//  "success": false,
//    "message": "Email is already registered!",
//    "data":{
//      "userid":""
//        "email":"",
//}
//}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $recived_data = json_decode(file_get_contents('php://input'), true);



    $email = trim($recived_data['email']);
    $password = trim($recived_data['password']);

//    $email = trim(['email']);
//    $password = trim($_POST['password']);

    echo verify_and_login($email, $password);
}




?>