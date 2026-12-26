<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: ../login.php");
    exit();
}

// ADD COUPON
if(isset($_POST['add'])){
  $code = $_POST['code'];
  $discount = $_POST['discount'];
  $desc = $_POST['description'];
  $expiry = $_POST['expiry_date'];
  $active = isset($_POST['active']) ? 1 : 0;

  // IMAGE
  $image = $_FILES['image']['name'];
  $tmp = $_FILES['image']['tmp_name'];

  if(!empty($image)){
    move_uploaded_file($tmp, "../assets/uploads/".$image);
    $imagePath = "assets/uploads/".$image;
  }else{
    $imagePath = "";
  }

  $conn->query("INSERT INTO coupons 
  (code, discount, description, expiry_date, active, image) 
  VALUES 
  ('$code','$discount','$desc','$expiry','$active','$imagePath')");
}

//DELETE
if(isset($_GET['delete'])){
  $id = $_GET['delete'];
  $conn->query("DELETE FROM coupons WHERE id='$id'");
}

// TOGGLE ACTIVE
if(isset($_GET['toggle'])){
  $id = $_GET['toggle'];
  $conn->query("UPDATE coupons SET active = IF(active=1,0,1) WHERE id='$id'");
}

// FETCH
$result = $conn->query("SELECT * FROM coupons ORDER BY id DESC");
?>

<!DOCTYPE html>

<html>
<head>
  <title>Coupons</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="admin-container">
<?php include("sidebar.php"); ?>

<div class="main">

<h1>Coupon Management</h1>

<!--ADD FORM -->

<form method="POST" enctype="multipart/form-data" class="form-box">

  <input type="text" name="code" placeholder="Coupon Code (e.g SAVE50)" required>

  <input type="number" name="discount" placeholder="Discount %" required>

  <textarea name="description" placeholder="Coupon Description"></textarea>

  <input type="date" name="expiry_date" required>

  <label>
    <input type="checkbox" name="active" checked> Active
  </label>

  <input type="file" name="image">

<button name="add">Add Coupon</button>

</form>

<!--LIST -->
<br><br>
<table class="product-table">

<tr>
  <th>ID</th>
  <th>Image</th>
  <th>Code</th>
  <th>Discount</th>
  <th>Expiry</th>
  <th>Status</th>
  <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>
  <td><?php echo $row['id']; ?></td>

  <td>
    <?php if($row['image']){ ?>
      <img src="../<?php echo $row['image']; ?>" width="60">
    <?php } ?>
  </td>

  <td><?php echo $row['code']; ?></td>

  <td><?php echo $row['discount']; ?>%</td>

  <td><?php echo $row['expiry_date']; ?></td>

  <td>
    <?php if($row['active']){ ?>
      <span style="color:green;">Active</span>
    <?php } else { ?>
      <span style="color:red;">Inactive</span>
    <?php } ?>
  </td>

  <td>
    <a href="?toggle=<?php echo $row['id']; ?>">Toggle</a> |
    <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete?')">Delete</a>
  </td>
</tr>

<?php } ?>

</table>

</div>
</div>

</body>
</html>
