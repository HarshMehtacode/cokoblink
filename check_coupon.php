<?php
session_start();
include("includes/db.php");

//TOTAL CALCULATE FROM CART
$total = 0;

if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['qty'];
    }
}

//GET COUPON CODE
$code = strtolower(trim($_POST['code']));

//CHECK COUPON IN DATABASE
$q = $conn->query("SELECT * FROM coupons WHERE code='$code' AND active=1");

if ($q->num_rows > 0) {

    $row = $q->fetch_assoc();
    $_SESSION['discount'] = $row['discount'];

    $discount = $row['discount'];

    //CALCULATE DISCOUNT
    $discountAmount = ($total * $discount) / 100;
    $finalTotal = $total - $discountAmount;

    echo "<p style='color:lightgreen;'>Coupon Applied! {$discount}% OFF</p>";
    echo "<p>Discount: -₹" . number_format($discountAmount, 2) . "</p>";
    echo "<h3>Final Total: ₹" . number_format($finalTotal, 2) . "</h3>";

} else {

    unset($_SESSION['discount']); // remove if invalid
    echo "<p style='color:red;'>Invalid Coupon</p>";

    echo "<h3>Total: ₹" . number_format($total, 2) . "</h3>";
}
?>