<?php
$conn = new mysqli("localhost","root","","cokoblink",3306); // port add karo;
if($conn->connect_error){
  die("DB Error: " . $conn->connect_error);
}
?>