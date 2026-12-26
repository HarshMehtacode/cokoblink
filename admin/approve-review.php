<?php

include("../includes/db.php");

$id = $_GET['id'];

$conn->query("
UPDATE reviews
SET status=1
WHERE id='$id'
");

header("Location:reviews.php");