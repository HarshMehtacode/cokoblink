<?php
session_start();

if(isset($_GET['key'])){
  unset($_SESSION['cart'][$_GET['key']]);

  //REINDEX ARRAY (important)
  $_SESSION['cart'] = array_values($_SESSION['cart']);
}

header("Location: cart.php");
?>