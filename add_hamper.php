<?php
session_start();
include("includes/db.php");

$data = json_decode(file_get_contents("php://input"), true);

if(!isset($_SESSION['cart'])){
  $_SESSION['cart'] = [];
}

foreach($data['hamper'] as $item){

  $id = $item['id'];

  // DB to image
  $res = $conn->query("SELECT image FROM products WHERE id='$id'");
  $row = $res->fetch_assoc();

  $_SESSION['cart'][] = [
    'id' => $item['id'],
    'name' => $item['name'],
    'price' => $item['price'],
    'image' => $row['image'],
    'qty' => $item['qty'] // FIXED
  ];
}

echo "success";
?>