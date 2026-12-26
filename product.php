<?php
session_start();
include("includes/db.php");

if(!isset($_GET['id'])){
  echo "Product not found";
  exit();
}

$id = $_GET['id'];
$product = $conn->query("SELECT * FROM products WHERE id='$id'")->fetch_assoc();
?>

<?php include("includes/header.php"); ?>

<div class="product-detail">

  <!-- LEFT IMAGE -->
  <div class="left">

    <img src="<?php echo $product['image']; ?>" id="mainImage">

    <div class="thumbs">
      <img src="<?php echo $product['image']; ?>" onclick="changeImg(this)">
      <?php if($product['image2']){ ?>
        <img src="<?php echo $product['image2']; ?>" onclick="changeImg(this)">
      <?php } ?>
      <?php if($product['image3']){ ?>
        <img src="<?php echo $product['image3']; ?>" onclick="changeImg(this)">
      <?php } ?>
      <?php if($product['image4']){ ?>
        <img src="<?php echo $product['image4']; ?>" onclick="changeImg(this)">
      <?php } ?>
    </div>

  </div>

  <!-- RIGHT -->
  <div class="right">

    <h1><?php echo $product['name']; ?></h1>

    <p class="price">₹<?php echo number_format($product['price'],2); ?></p>

    <p class="desc"><?php echo $product['description']; ?></p>

    <!-- BUTTONS -->
    <div class="btns">

      <form action="add_to_cart.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
        <button type="submit" class="cart-btn">Add to Cart</button>
      </form>

      <a href="checkout.php?buy_now=<?php echo $product['id']; ?>" class="buy-btn">
        Buy Now
      </a>

    </div>

  </div>

</div>

<script>
function changeImg(el){
  document.getElementById("mainImage").src = el.src;
}
</script>

<?php include("includes/footer.php"); ?>