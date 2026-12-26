<?php

if (!function_exists('getCartTotal')) {

function getCartTotal(){
    $total = 0;

    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $total += $item['price'] * $item['qty'];
        }
    }

    return $total;
}

function getFinalTotal(){
    $total = getCartTotal();

    if(isset($_SESSION['discount'])){
        $discount = $_SESSION['discount'];
        $discountAmount = ($total * $discount) / 100;
        return $total - $discountAmount;
    }

    return $total;
}

function getCartCount(){
    $count = 0;

    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $count += $item['qty'];
        }
    }

    return $count;
}

}
?>