<?php
include("includes/db.php");

$name = mysqli_real_escape_string($conn,$_POST['name']);
$rating = $_POST['rating'];
$review = mysqli_real_escape_string($conn,$_POST['review']);

$conn->query("
INSERT INTO reviews(name,rating,review)
VALUES('$name','$rating','$review')
");

header("Location:index.php?review=success");
exit;
?>