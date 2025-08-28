<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS"); // Allow OPTIONS for preflight
header("Access-Control-Allow-Headers: Content-Type, Authorization"); // Allow necessary headers
header("Access-Control-Allow-Credentials: true");

require_once "./_utils.php";
require_once "../config/_db_conn.php";
global $conn;
$conn = get_conn();

$items = get_items();

$html_code = <<<HTML
    <section id="response" class="flex gap-4 flex-wrap">

HTML;

foreach ($items as $item) {
    $html_code .= <<<HTML
    <!-- product search -->
   <div class="market-card">
       <div class="container">
           <div class="grid">
               <div class="card">
                   <div class="image-container">
                       <img class="image" src="./item.jpg" alt="">
                   </div>
                   <div class="content">
                       <h1 class="title">{$item['item_name']}</h1>
                       <p class="description">{$item['item_description']}</p>
                       <ul class="details">
                           <li class="price">\${$item['price']}</li>
                           <li><a class="view-details" href="#">View Details</a></li>
                       </ul>
                   </div>
               </div>
           </div>
       </div>
   </div>
HTML;
}

$html_code .= <<<HTML
</section>
HTML;


echo $html_code;



?>