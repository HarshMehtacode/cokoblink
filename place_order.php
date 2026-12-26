<?php
session_start();
include("includes/db.php");

// user login no hoy to → redirect
if(!isset($_SESSION['user_id'])){
  header("Location: login.php");
  exit();
}

if(isset($_POST['place_order'])){

  $user_id = $_SESSION['user_id']; //IMPORTANT

  $name = mysqli_real_escape_string($conn, $_POST['name']);
  $phone = mysqli_real_escape_string($conn, $_POST['phone']);
  $address = mysqli_real_escape_string($conn, $_POST['address']);
  $city = mysqli_real_escape_string($conn, $_POST['city']);
  $pincode = mysqli_real_escape_string($conn, $_POST['pincode']);
  $payment = mysqli_real_escape_string($conn, $_POST['payment']);

  // TOTAL CALCULATE
  $total = 0;
  foreach($_SESSION['cart'] as $item){
    $total += $item['price'] * $item['qty'];
  }

  //DISCOUNT APPLY
  if(isset($_SESSION['discount'])){
    $discount = $_SESSION['discount'];
    $total = $total - ($total * $discount / 100);
  }

  // DELIVERY DATE (3 DAYS LATER)
  $delivery_date = date("Y-m-d", strtotime("+3 days"));

  //INSERT ORDER WITH USER ID
  $conn->query("INSERT INTO orders 
  (user_id, name, phone, address, city, pincode, total, payment_method, delivery_date, status)
  VALUES 
  ('$user_id','$name','$phone','$address','$city','$pincode','$total','$payment','$delivery_date','Processing')");

  $order_id = $conn->insert_id;

  //INSERT ORDER ITEMS
  foreach($_SESSION['cart'] as $item){
    $pname = mysqli_real_escape_string($conn, $item['name']);
    $price = $item['price'];
    $qty = $item['qty'];

    $conn->query("INSERT INTO order_items 
    (order_id, product_name, price, qty)
    VALUES 
    ('$order_id','$pname','$price','$qty')");
  }

  //CLEAR CART
  unset($_SESSION['cart']);
  unset($_SESSION['discount']);

  //REDIRECT
  header("Location: order_success.php?id=".$order_id);
  exit();
}
?>