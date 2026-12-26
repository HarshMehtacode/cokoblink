<?php
include("includes/header.php");

//ADD TO CART
if(isset($_POST['add_to_cart'])){

  $id = $_POST['id'];
  $name = $_POST['name'];
  $price = $_POST['price'];
  $image = $_POST['image'];
  $qty = (int)$_POST['qty'];

  if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
  }

  $found = false;

  foreach($_SESSION['cart'] as &$item){
    if($item['id'] == $id){
      $item['qty'] += $qty;
      $found = true;
      break;
    }
  }

  if(!$found){
    $_SESSION['cart'][] = [
      'id' => $id,
      'name' => $name,
      'price' => $price,
      'image' => $image,
      'qty' => $qty
    ];
  }

  header("Location: cart.php");
  exit();
}

//HELPER
require_once("includes/cart_helper.php");

$total = getCartTotal();
$finalTotal = getFinalTotal();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Cart</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<h2 style="text-align:center; margin-top:30px;">Your Cart Items</h2>

<div class="cart-wrapper">
  <div class="cart-container">

<?php

if(!empty($_SESSION['cart'])){

  foreach($_SESSION['cart'] as $key => $item){

    //SAFE VALUES
    $name = $item['name'];
    $price = (float)$item['price'];
    $qty = (int)$item['qty'];
    $image = !empty($item['image']) ? $item['image'] : 'assets/images/default.png';

    $subtotal = $price * $qty;
?>

    <div class="cart-item">

      <img src="<?php echo $image; ?>">

      <div class="cart-details">
        <h3><?php echo $name; ?></h3>
        <p>Price: ₹<?php echo $price; ?></p>
        <p>Qty: <?php echo $qty; ?></p>
        <p>Subtotal: ₹<?php echo number_format($subtotal,2); ?></p>

        <a href="remove.php?key=<?php echo $key; ?>" class="remove">Remove</a>
      </div>

    </div>

<?php
  }
?>

<h3>Total: ₹<?php echo number_format($total,2); ?></h3>

<?php if(isset($_SESSION['discount'])){ ?>
  <h3 style="color:green;">
    Discount Applied: <?php echo $_SESSION['discount']; ?>%
  </h3>

  <h2 style="color:black;">
    Final Total: ₹<?php echo number_format($finalTotal,2); ?>
  </h2>
<?php } ?>

<?php
}else{
  echo "<p style='text-align:center;'>Cart is empty</p>";
}
?>

<br>

<a href="checkout.php" class="checkout-btn">Place Order</a>

  </div>
</div>

</body>
</html>