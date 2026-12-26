<?php
session_start();
include("includes/header.php");
include("includes/db.php");

if(!isset($_SESSION['user_id'])){
  echo "<h2 class='center'>Please login to view orders</h2>";
  exit();
}

$user_id = $_SESSION['user_id'];
$orders = $conn->query("SELECT * FROM orders WHERE user_id='$user_id' ORDER BY id DESC");
?>

<h2 class="orders-title">Your Orders</h2>

<div class="orders-wrap">

<?php
if($orders->num_rows > 0){
  while($order = $orders->fetch_assoc()){
?>

<div class="order-box">

  <!-- HEADER -->
  <div class="order-header">
    <div>
      <h3>Order #<?php echo $order['id']; ?></h3>
      <p><?php echo date("d M Y", strtotime($order['created_at'] ?? date("Y-m-d"))); ?></p>
    </div>

    <span class="status <?php echo strtolower($order['status']); ?>">
      <?php echo $order['status']; ?>
    </span>
  </div>

  <!-- USER INFO -->
  <div class="order-user">
    <p><b><?php echo $order['name']; ?></b></p>
    <p><?php echo $order['phone']; ?></p>
    <p>
      <?php echo $order['address']; ?>, 
      <?php echo $order['city']; ?> - 
      <?php echo $order['pincode']; ?>
    </p>
  </div>

  <!-- TRACKING -->
  <div class="tracking">
    <div class="step active">Order Placed</div>
    <div class="line"></div>

    <div class="step <?php echo ($order['status']!='Processing')?'active':''; ?>">
      Shipped
    </div>

    <div class="line"></div>

    <div class="step <?php echo ($order['status']=='Delivered')?'active':''; ?>">
      Delivered
    </div>
  </div>

  <p class="delivery">
    Delivery by: <?php echo date("d M Y", strtotime($order['delivery_date'])); ?>
  </p>

  <!-- ACTION BUTTONS -->
  <div class="order-actions">

    <!-- cencel buttion and VIEW BILL BUTTON -->
      <?php if($order['status'] == "Processing"){ ?>

      <a href="cancel_order.php?id=<?php echo $order['id']; ?>" 
         class="cancel-btn"
         onclick="return confirm('Are you sure to cancel this order?')">
         Cancel Order
      </a>

      <a href="order_success.php?id=<?php echo $order['id']; ?>" 
       class="view-btn">
       View Your Bill
    </a>
    <?php } ?>

  </div>

</div>

<?php } } else { ?>

<p class="center">No orders yet</p>

<?php } ?>

</div>

<?php include("includes/footer.php"); ?>