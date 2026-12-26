<?php
session_start();
include("includes/db.php");

$code = isset($_POST['code']) ? trim($_POST['code']) : '';

if($code == ''){
    echo "empty";
    exit();
}

// match with DB coupon code
$q = $conn->query("SELECT * FROM coupons WHERE code='$code' AND active=1");

if($q->num_rows > 0){

    $row = $q->fetch_assoc();

    $_SESSION['discount'] = $row['discount'];

    echo "valid";

}else{
    echo "invalid";
}
?>