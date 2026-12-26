<?php
include("includes/header.php");

if(!isset($_SESSION['user_id'])){
  header("Location: login.php");
  exit();
}

if(empty($_SESSION['cart'])){
  echo "<h2 style='text-align:center;'>Cart is empty</h2>";
  exit();
}

$total = 0;
foreach($_SESSION['cart'] as $item){
  $total += $item['price'] * $item['qty'];
}

// discount apply
if(isset($_SESSION['discount'])){
  $discount = $_SESSION['discount'];
  $total = $total - ($total * $discount / 100);
}
?>

<h2 style="text-align:center; margin-top:20px;">Checkout</h2>

<div class="checkout-container">

  <!-- ORDER SUMMARY -->
  <h3>Order Summary</h3>

  <?php foreach($_SESSION['cart'] as $item){ ?>
    <p>
      <?php echo $item['name']; ?> 
      (x<?php echo $item['qty']; ?>) 
      - ₹<?php echo number_format($item['price'] * $item['qty'],2); ?>
    </p>
  <?php } ?>

  <hr>

  <h3>Total: ₹<?php echo number_format($total,2); ?></h3>

  <!--FORM -->
  <form method="POST" action="place_order.php">

    <input type="text" name="name" placeholder="Full Name" required>
    <input type="text" name="phone" type="tel" placeholder="Mobile Number" pattern="[0-9]{10}" required>
    <textarea name="address" placeholder="Address" required></textarea>
    <input type="text" name="city" placeholder="City" required>
    <input type="text" name="pincode" placeholder="Pincode" required>

    <h4>Payment Method</h4>

<label class="pay-option">
  <input type="radio" name="payment" value="cod" checked>
  Cash on Delivery
</label>

<label class="pay-option">
  <input type="radio" name="payment" value="upi">
  UPI Payment
</label>

<!--UPI BOX -->
<div id="upiBox" class="upi-box">
  <h4>Scan & Pay</h4>
  <img src="assets/images/qr-code.jpeg" alt="QR Code">
  <p>After payment, click Place Order</p>
</div>
    <br>

    <button type="submit" name="place_order">Place Order</button>

  </form>

</div>

<?php include("includes/footer.php"); ?>

<!--JS (STEP 3 SCRIPT) -->
<script>
const radios = document.querySelectorAll("input[name='payment']");
const upiBox = document.getElementById("upiBox");

radios.forEach(radio => {
  radio.addEventListener("change", function(){
    if(this.value === "upi"){
      upiBox.style.display = "block";
    } else {
      upiBox.style.display = "none";
    }
  });
});
</script>