<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: ../login.php");
    exit();
}

//FETCH USERS
$users = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>

<html>
<head>
  <title>Users</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="admin-container">

  <?php include("sidebar.php"); ?>

  <div class="main">

<h1>Users </h1>

<table class="product-table">
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Status</th>
    <th>Action</th>
  </tr>

  <?php while($row = $users->fetch_assoc()){ ?>
  <tr>

    <td><?php echo $row['id']; ?></td>

    <td><?php echo $row['name']; ?></td>

    <td><?php echo $row['email']; ?></td>

    <td>
      <?php if($row['is_active'] == 1){ ?>
        <span style="color:lightgreen;">Online</span>
      <?php } else { ?>
        <span style="color:gray;">Offline</span>
      <?php } ?>
    </td>

    <td>
      <a href="delete_user.php?id=<?php echo $row['id']; ?>" 
         onclick="return confirm('Delete this user?')" 
         class="delete-btn">Delete</a>
    </td>

  </tr>
  <?php } ?>

</table>

  </div>

</div>

</body>
</html>
