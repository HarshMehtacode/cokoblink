<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: ../login.php");
    exit();
}
if(!isset($_GET['id'])){
  echo "Invalid Request";
  exit();
}

$id = $_GET['id'];
$product = $conn->query("SELECT * FROM products WHERE id='$id'")->fetch_assoc();

if(isset($_POST['update'])){

  $name  = mysqli_real_escape_string($conn, $_POST['name']);
  $price = $_POST['price'];
  $desc  = mysqli_real_escape_string($conn, $_POST['description']);
  $main  = $_POST['main_category'];
  $sub   = $_POST['sub_category'];

  $featured = isset($_POST['featured']) ? 1 : 0;

  //  NEW
  $show_page = $sub;

  // IMAGE UPDATE
  $image = $product['image'];
  if(!empty($_FILES['image']['name'])){
    $img = $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "../assets/uploads/".$img);
    $image = "assets/uploads/".$img;
  }

  $conn->query("UPDATE products SET 
    name='$name',
    price='$price',
    description='$desc',
    image='$image',
    main_category='$main',
    sub_category='$sub',
    show_page='$show_page',
    is_featured='$featured'
    WHERE id='$id'
  ");

  header("Location: products.php");
  exit();
}
?>

<!DOCTYPE html>

<html>
<head>
  <title>Edit Product</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="admin-container">
<?php include("sidebar.php"); ?>

<div class="main">
  <h1>Edit Product</h1>

  <form method="POST" enctype="multipart/form-data" class="form-box">

<input type="text" name="name" value="<?php echo $product['name']; ?>" required>
<input type="number" name="price" value="<?php echo $product['price']; ?>" required>

<textarea name="description"><?php echo $product['description']; ?></textarea>

<select id="mainCat" name="main_category" required>
  <option value="shop" <?php if($product['main_category']=='shop') echo 'selected'; ?>>Shop</option>
  <option value="occasions" <?php if($product['main_category']=='occasions') echo 'selected'; ?>>Occasions</option>
  <option value="corporate" <?php if($product['main_category']=='corporate') echo 'selected'; ?>>Corporate</option>
  <option value="gifting" <?php if($product['main_category']=='gifting') echo 'selected'; ?>>Gifting</option>
</select>

<select id="subCat" name="sub_category">
  <option value="<?php echo $product['sub_category']; ?>">
    <?php echo $product['sub_category']; ?>
  </option>
</select>



<p>Current Image:</p>
<img src="../<?php echo $product['image']; ?>" width="80">

<input type="file" name="image">

<button type="submit" name="update">Update Product</button>

  </form>
</div>
</div>

<script>
const data = {
  shop: ["dragee","truffies","spreads","premium"],
  occasions: ["birthday","anniversary","housewarming","festival"],
  corporate: ["bulk","custom","office","deals"],
  gifting: ["wedding","party","family","professional"]
};

document.getElementById("mainCat").addEventListener("change", function(){
  let sub = document.getElementById("subCat");
  sub.innerHTML = "";

  data[this.value].forEach(val => {
    sub.innerHTML += `<option value="${val}">${val}</option>`;
  });
});
</script>

</body>
</html>
