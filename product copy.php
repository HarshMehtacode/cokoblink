<?php
session_start();
include("includes/db.php");
include("includes/header.php");

$id = $_GET['id'];

$product = $conn->query("SELECT * FROM products WHERE id='$id'");
$p = $product->fetch_assoc();
?>

<div class="product-page">

  <!-- LEFT IMAGES -->
  <div class="product-left">

    <div class="thumbs">
      <img src="<?php echo $p['image']; ?>" onclick="changeImg(this)">
      <?php if($p['image2']){ ?><img src="<?php echo $p['image2']; ?>" onclick="changeImg(this)"><?php } ?>
      <?php if($p['image3']){ ?><img src="<?php echo $p['image3']; ?>" onclick="changeImg(this)"><?php } ?>
      <?php if($p['image4']){ ?><img src="<?php echo $p['image4']; ?>" onclick="changeImg(this)"><?php } ?>
    </div>

    <div class="main-img-box">
      <img id="mainImg" src="<?php echo $p['image']; ?>">
    </div>

  </div>

  <!-- RIGHT DETAILS -->
  <div class="product-right">

    <h1><?php echo $p['name']; ?></h1>

    <h2>₹<?php echo $p['price']; ?></h2>

    <p class="desc"><?php echo $p['description']; ?></p>

    <!-- QTY -->
    <div class="qty-box">
      <button onclick="changeQty(-1)">-</button>
      <input type="text" id="qty" value="1" readonly>
      <button onclick="changeQty(1)">+</button>
    </div>

    <!-- BUTTONS -->
    <form method="POST" action="cart.php">
      <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
      <input type="hidden" name="name" value="<?php echo $p['name']; ?>">
      <input type="hidden" name="price" value="<?php echo $p['price']; ?>">
      <input type="hidden" name="image" value="<?php echo $p['image']; ?>">
      <input type="hidden" name="qty" id="formQty" value="1">

      <button type="submit" name="add_to_cart" class="add-cart">
        Add to Cart
      </button>
    </form>

    <!-- BUY NOW -->
    <form method="POST" action="buy_now.php">
      <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
      <input type="hidden" name="name" value="<?php echo $p['name']; ?>">
      <input type="hidden" name="price" value="<?php echo $p['price']; ?>">
      <input type="hidden" name="image" value="<?php echo $p['image']; ?>">
      <input type="hidden" name="qty" id="buyQty" value="1">

      <button type="submit" class="buy-btn">
        Buy Now
      </button>
    </form>

  </div>

</div>

<script>
function changeImg(el){
  document.getElementById("mainImg").src = el.src;
}
</script>

<?php include("includes/footer.php"); ?>