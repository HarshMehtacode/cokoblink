<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: ../login.php");
    exit();
}
// STATUS UPDATE
if(isset($_POST['update_status'])){
  $order_id = $_POST['order_id'];
  $status = $_POST['status'];

  $conn->query("UPDATE orders SET status='$status' WHERE id='$order_id'");
}

// FETCH ORDERS
$result = $conn->query("
SELECT orders.*, users.name as username 
FROM orders 
JOIN users ON orders.user_id = users.id 
ORDER BY orders.id DESC
");
?>

<!DOCTYPE html>

<html>
<head>
  <title>Orders</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="admin-container">
<?php include("sidebar.php"); ?>

<div class="main">
  <h1>Orders</h1>

  <table class="product-table">

<tr>
  <th>ID</th>
  <th>User</th>
  <th>Phone</th>
  <th>City</th>
  <th>Address</th>
  <th>Total</th>
  <th>Date</th>
  <th>Status</th>
  <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>
  <td>#<?php echo $row['id']; ?></td>
  <td><?php echo $row['username']; ?></td>
  <td><?php echo $row['phone']; ?></td>
  <td><?php echo $row['city']; ?></td>
  <td style="max-width:200px;"><?php echo $row['address']; ?></td>

  <td>₹<?php echo $row['total']; ?></td>

  <td>
    <?php echo date("d M Y", strtotime($row['created_at'])); ?><br>
    <small><?php echo date("h:i A", strtotime($row['created_at'])); ?></small>
  </td>

  <td>
    <form method="POST">
      <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">

      <select name="status">
        <?php
        $statuses = ["Pending","Confirmed","Processing","Shipped","Delivered","Cancelled"];
        foreach($statuses as $s){
          $selected = ($row['status'] == $s) ? "selected" : "";
          echo "<option $selected>$s</option>";
        }
        ?>
      </select>
  </td>

  <td>
      <button name="update_status">Update</button>
    </form>
  </td>
</tr>

<?php } ?>

  </table>

</div>
</div>

</body>
</html>
