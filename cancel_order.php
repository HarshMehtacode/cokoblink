<?php
session_start();
include("includes/db.php");

// LOGIN CHECK
if(!isset($_SESSION['user_id'])){
  header("Location: login.php");
  exit();
}

// CANCEL ORDER LOGIC
if(isset($_GET['id'])){

  $order_id = mysqli_real_escape_string($conn, $_GET['id']);
  $user_id  = $_SESSION['user_id'];

  //CHECK ORDER (security)
  $check = $conn->query("SELECT * FROM orders 
  WHERE id='$order_id' AND user_id='$user_id'");

  if($check && $check->num_rows > 0){

    $order = $check->fetch_assoc();

    //ONLY PROCESSING ORDER CAN CANCEL
    if($order['status'] == "Processing"){

      $conn->query("UPDATE orders 
      SET status='Cancelled' 
      WHERE id='$order_id'");
    }
  }
}

// REDIRECT BACK WITH MESSAGE
header("Location: orders.php?msg=cancelled");
exit();
?>