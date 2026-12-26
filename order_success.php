<?php
include("includes/header.php");
include("includes/db.php");

if(!isset($_GET['id'])){
  echo "Invalid Order";
  exit();
}

$order_id = $_GET['id'];

// ORDER DATA
$orderQ = $conn->query("SELECT * FROM orders WHERE id='$order_id'");
$order = $orderQ->fetch_assoc();

// ORDER ITEMS
$itemQ = $conn->query("SELECT * FROM order_items WHERE order_id='$order_id'");
?>

<div class="invoice-container">
  <div class="invoice-header">

  <div class="invoice-logo">
    <img src="assets/images/coko-img.png" alt="CokoBlink Logo">
  </div>

  <div class="invoice-info">
    <h2>SINCE</h2>
    <p>2026</p>
  </div>

</div>
  <h2> Order Invoice</h2>

  <!-- ORDER INFO -->
  <div class="invoice-top">
    <div>
      <p><b>Order ID:</b> #<?php echo $order_id; ?></p>
      <p><b>Date:</b> <?php echo date("d M Y"); ?></p>
    </div>

    <div>
      <p><b>Delivery:</b></p>
      <p class="delivery-date">
        <?php echo date("d M Y", strtotime($order['delivery_date'])); ?>
      </p>
    </div>
  </div>

  <hr>

  <!-- CUSTOMER -->
  <div class="invoice-section">
    <h3>Customer Details</h3>
    <p><?php echo $order['name']; ?></p>
    <p><?php echo $order['phone']; ?></p>
    <p><?php echo $order['address']; ?>, <?php echo $order['city']; ?> - <?php echo $order['pincode']; ?></p>
  </div>

  <hr>

  <!-- PRODUCTS TABLE -->
  <div class="invoice-section">
    <h3>Order Items</h3>

    <table>
      <tr>
        <th>Product</th>
        <th>Price</th>
        <th>Qty</th>
        <th>Total</th>
      </tr>

      <?php
      $subtotal = 0;
      while($item = $itemQ->fetch_assoc()){
        $line = $item['price'] * $item['qty'];
        $subtotal += $line;
      ?>
      <tr>
        <td><?php echo $item['product_name']; ?></td>
        <td>₹<?php echo $item['price']; ?></td>
        <td><?php echo $item['qty']; ?></td>
        <td>₹<?php echo number_format($line,2); ?></td>
      </tr>
      <?php } ?>
    </table>
  </div>

  <hr>

  <!-- TOTAL -->
  <div class="invoice-total">
    <p>Subtotal: ₹<?php echo number_format($subtotal,2); ?></p>

    <?php if(isset($_SESSION['discount'])){ ?>
      <p style="color:lightgreen;">
        Discount: <?php echo $_SESSION['discount']; ?>%
      </p>
    <?php } ?>

    <h2>Total: ₹<?php echo number_format($order['total'],2); ?></h2>
  </div>

  <p class="thank-you">Thank you for your order! keep continue shoping</p>

</div>

<?php include("includes/footer.php"); ?>