<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: ../login.php");
    exit();
}

// FETCH ALL PRODUCTS
$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>

<html>
<head>
  <title>Products</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="admin-container">

  <?php include("sidebar.php"); ?>

  <div class="main">

<h1>Products</h1>

<a href="add_product.php" class="add-btn">+ Add Product</a>

<table class="product-table">
  <tr>
    <th>ID</th>
    <th>Image</th>
    <th>Name</th>
    <th>Main</th>
    <th>Sub</th>
    <th>Price</th>
    <th>Action</th>
  </tr>

  <?php while($row = $result->fetch_assoc()){ ?>
  <tr>
    <td><?php echo $row['id']; ?></td>

    <td>
      <img src="../<?php echo $row['image']; ?>" width="60">
    </td>

    <td><?php echo $row['name']; ?></td>

    <td><?php echo $row['main_category']; ?></td>
    <td><?php echo $row['sub_category']; ?></td>

   
    <td>₹<?php echo $row['price']; ?></td>

    <td>
      <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="edit-btn">Edit</a> |
      <a href="delete_product.php?id=<?php echo $row['id']; ?>" 
         onclick="return confirm('Delete this product?')">Delete</a>
    </td>
  </tr>
  <?php } ?>

</table>

  </div>

</div>

</body>
</html>
