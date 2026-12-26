<?php
session_start();

$pin = $_POST['pin'];

// simple demo (later DB use karisu)
$validPins = ["361001","360001","380001"];

if(in_array($pin, $validPins)){
    $_SESSION['pincode_valid'] = true;
    echo "Delivery Available + Extra Offer Applied";
}else{
    unset($_SESSION['pincode_valid']);
    echo "Not Available";
}
?>