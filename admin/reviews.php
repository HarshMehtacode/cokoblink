
<?php
include("../includes/db.php");



$reviews = $conn->query("
SELECT * FROM reviews
ORDER BY id DESC
");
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

<table border="1" class="product-table">
    
<link rel="stylesheet" href="style.css">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Rating</th>
    <th>Review</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = $reviews->fetch_assoc()) { ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['rating']; ?> ⭐</td>

<td><?php echo $row['review']; ?></td>

<td>
<?php
echo ($row['status']==1)
? "Approved"
: "Pending";
?>
</td>

<td>

<a href="approve-review.php?id=<?php echo $row['id']; ?>">
Approve
</a>

|

<a href="delete-review.php?id=<?php echo $row['id']; ?>">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</body>
</html>