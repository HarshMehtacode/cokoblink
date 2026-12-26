<?php

include("../includes/db.php");

$query = "SELECT * FROM contact_messages ORDER BY id DESC";
$result = mysqli_query($conn, $query);


if (isset($_GET['delete'])) {

    $id = $_GET['delete'];

    mysqli_query(
        $conn,
        "DELETE FROM contact_messages WHERE id='$id'"
    );

    header("Location:contact-messages.php");
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Contact Messages</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="admin-container">

    <!-- Sidebar -->
    <div class="sidebar">

      <div class="logo-box">
        <img src="../assets/images/coko-img.png" alt="logo">
      </div>

      <a href="dashboard.php">Dashboard</a>
      <a href="products.php">Products</a>
      <a href="orders.php">Orders</a>
      <a href="orders_history.php">Order History</a>
      <a href="coupons.php">Coupons</a>
      <a href="admins.php">Admins</a>
      <a href="users.php">Users</a>
      <a href="contact-messages.php" class="active">Messages</a>
      <a href="../logout.php">Logout</a>

    </div>


    <!-- Main Content -->
    <div class="main">

        <h1>Contact Messages</h1>

        <div class="table-container">

            <table>

                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>

                <?php while($row=mysqli_fetch_assoc($result)){ ?>

                <tr>

                    <td><?= $row['id']?></td>
                    <td><?= $row['name']?></td>
                    <td><?= $row['email']?></td>
                    <td><?= $row['phone']?></td>
                    <td><?= $row['message']?></td>
                    <td><?= $row['created_at']?></td>

                    <td>
                        <a class="delete-btn"
                        href="?delete=<?= $row['id'] ?>">
                        Delete
                        </a>
                    </td>

                </tr>

                <?php } ?>

            </table>

        </div>

    </div>

</div>
</body>

</html>