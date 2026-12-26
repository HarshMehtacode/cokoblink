<?php
session_start();
include("../includes/db.php");

// ADMIN SECURITY
if(!isset($_SESSION['admin_id'])){
    header("Location: ../login.php");
    exit();
}

// TOTAL ORDERS
$totalOrders = $conn->query("SELECT COUNT(*) as total FROM orders")
->fetch_assoc()['total'];

// TOTAL USERS
$totalUsers = $conn->query("SELECT COUNT(*) as total FROM users")
->fetch_assoc()['total'];

//TOTAL REVENUE
$totalRevenue = $conn->query("SELECT SUM(total) as total FROM orders")
->fetch_assoc()['total'];

if(!$totalRevenue){
  $totalRevenue = 0;
}

//CANCELLED ORDERS
$cancelOrders = $conn->query("SELECT COUNT(*) as total FROM orders WHERE status='Cancelled'")
->fetch_assoc()['total'];

// LOW STOCK
$lowStock = $conn->query("SELECT COUNT(*) as total FROM products WHERE stock <= 5")
->fetch_assoc()['total'];

// MONTH + YEAR FILTER
$selectedMonth = isset($_GET['month']) ? $_GET['month'] : date('m');
$selectedYear  = isset($_GET['year']) ? $_GET['year'] : date('Y');

// MONTHLY REVENUE
$monthlyRevenueQuery = $conn->query("
SELECT SUM(total) as revenue 
FROM orders 
WHERE MONTH(created_at) = '$selectedMonth'
AND YEAR(created_at) = '$selectedYear'
");

$monthlyRevenue = $monthlyRevenueQuery->fetch_assoc()['revenue'];

if(!$monthlyRevenue){
  $monthlyRevenue = 0;
}

// RECENT ORDERS
$recentOrders = $conn->query("
SELECT * FROM orders 
ORDER BY id DESC 
LIMIT 5
");
?>

<!DOCTYPE html>

<html>
<head>

  <title>Admin Dashboard</title>

  <link rel="stylesheet" href="style.css">

</head>
<body>

<div class="admin-container">

  <!-- SIDEBAR -->

  <?php include("sidebar.php"); ?>

  <div class="main">
<h1>Dashboard</h1>

<!-- CARDS -->
<div class="cards">

  <div class="card">
    <h3>Total Orders</h3>
    <p><?php echo $totalOrders; ?></p>
  </div>

  <div class="card">
    <h3>Total Users</h3>
    <p><?php echo $totalUsers; ?></p>
  </div>

  <div class="card">
    <h3>Total Revenue</h3>
    <p>₹<?php echo number_format($totalRevenue,2); ?></p>
  </div>

  <div class="card">
    <h3>Cancelled Orders</h3>
    <p><?php echo $cancelOrders; ?></p>
  </div>

  <div class="card">
    <h3>Low Stock</h3>
    <p><?php echo $lowStock; ?></p>
  </div>

</div>

<!-- MONTHLY REVENUE -->
<div class="month-box">

  <form method="GET">

    <!-- MONTH -->
    <select name="month">

      <?php
      for($i=1; $i<=12; $i++){

        $monthNum = str_pad($i,2,"0",STR_PAD_LEFT);

        $selected = ($selectedMonth == $monthNum) ? "selected" : "";

        echo "<option value='$monthNum' $selected>
        ".date("F", mktime(0,0,0,$i,1))."
        </option>";
      }
      ?>

    </select>

    <!-- YEAR -->
    <select name="year">

      <?php
      for($y=date("Y"); $y>=2000; $y--){

        $selected = ($selectedYear == $y) ? "selected" : "";

        echo "<option value='$y' $selected>$y</option>";
      }
      ?>

    </select>

    <button type="submit">Check Revenue</button>

  </form>

  <div class="revenue-box">
    Revenue:
    ₹<?php echo number_format($monthlyRevenue,2); ?>
  </div>

</div>
  </div>

</div>

</body>
</html>
