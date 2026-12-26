<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: ../login.php");
    exit();
}

//FETCH ONLY COMPLETED + CANCELLED
$result = $conn->query("
SELECT orders.*, users.name as username 
FROM orders 
JOIN users ON orders.user_id = users.id 
WHERE orders.status IN ('Delivered','Cancelled')
ORDER BY orders.id DESC
");
?>

<!DOCTYPE html>

<html>
<head>
  <title>Order History</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="admin-container">
<?php include("sidebar.php"); ?>

<div class="main">
  <h1>Order History</h1>

  <table class="product-table">

<tr>
  <th>ID</th>
  <th>User</th>
  <th>Phone</th>
  <th>City</th>
  <th>Total</th>
  <th>Date</th>
  <th>Status</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>
  <td>#<?php echo $row['id']; ?></td>
  <td><?php echo $row['username']; ?></td>
  <td><?php echo $row['phone']; ?></td>
  <td><?php echo $row['city']; ?></td>
  <td>₹<?php echo $row['total']; ?></td>

  <td>
    <?php echo date("d M Y", strtotime($row['created_at'])); ?><br>
    <small><?php echo date("h:i A", strtotime($row['created_at'])); ?></small>
  </td>

  <td>
    <span class="status <?php echo $row['status']; ?>">
      <?php echo $row['status']; ?>
    </span>
  </td>
</tr>

<?php } ?>

  </table>

</div>
</div>

</body>
</html>
