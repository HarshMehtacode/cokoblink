<?php
include("includes/db.php");

$cat = $_GET['cat'];

if($cat == "all"){
  $query = "SELECT * FROM products ORDER BY id DESC";
}else{
  $query = "SELECT * FROM products WHERE sub_category='$cat' ORDER BY id DESC";
}

$result = $conn->query($query);

while($row = $result->fetch_assoc()){
?>

<div class="product-card">

  <a href="product-detail.php?id=<?php echo $row['id']; ?>">
    <img src="<?php echo $row['image']; ?>" class="product-img">
  </a>

  <h3 class="product-name"><?php echo $row['name']; ?></h3>
  <p class="product-price">₹<?php echo $row['price']; ?></p>

</div>

<?php } ?>