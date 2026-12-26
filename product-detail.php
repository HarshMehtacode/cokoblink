<?php
session_start();
include("includes/header.php");
include("includes/db.php");

//CHECK
if(!isset($_GET['id'])){
  echo "Product not found";
  exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

//PRODUCT FETCH
$product = $conn->query("SELECT * FROM products WHERE id='$id'")->fetch_assoc();

if(!$product){
  echo "Product not found";
  exit();
}

//SAME PAGE PRODUCTS (IMPORTANT FIX)
$main = $product['main_category'];
$sub  = $product['sub_category'];

$related = $conn->query("
  SELECT * FROM products 
  WHERE main_category='$main' 
  AND sub_category='$sub'
  AND id != '$id'
  LIMIT 4
");

//STOCK CHECK (assume column: stock)
$stock = isset($product['stock']) ? $product['stock'] : 1;
?>

<div class="product-detail-page">

  <div class="product-detail-container">

    <!-- LEFT IMAGES -->
    <div class="product-image">

      <img src="<?php echo $product['image']; ?>" id="mainImg" class="main-img">

      <div class="thumbs">
        <img src="<?php echo $product['image']; ?>" onclick="changeImg(this)">

        <?php if(!empty($product['image2'])){ ?>
          <img src="<?php echo $product['image2']; ?>" onclick="changeImg(this)">
        <?php } ?>

        <?php if(!empty($product['image3'])){ ?>
          <img src="<?php echo $product['image3']; ?>" onclick="changeImg(this)">
        <?php } ?>

        <?php if(!empty($product['image4'])){ ?>
          <img src="<?php echo $product['image4']; ?>" onclick="changeImg(this)">
        <?php } ?>
      </div>

    </div>

    <!-- RIGHT DETAILS -->
    <div class="product-info">

      <h1><?php echo $product['name']; ?></h1>

      <p class="price">₹<?php echo $product['price']; ?></p>

      <p class="desc"><?php echo $product['description']; ?></p>

      <!-- STOCK STATUS -->
      <?php if($stock <= 0){ ?>
        <p style="color:red; font-weight:bold;">Out of Stock</p>
      <?php }else{ ?>
        <!--<p style="color:green; font-weight:bold;"> IN STOCK </p> -->
      <?php } ?>

      <!-- QUANTITY -->
      <?php if($stock > 0){ ?>
      <div class="qty-box">
        <button type="button" onclick="changeQty(-1)">-</button>
        <input type="text" id="qty" value="1" readonly>
        <button type="button" onclick="changeQty(1)">+</button>
      </div>
      <?php } ?>

      <!-- BUTTONS -->
      <div class="btn-group">

        <?php if($stock > 0){ ?>

        <!-- ADD TO CART -->
        <form method="POST" action="cart.php">
          <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
          <input type="hidden" name="name" value="<?php echo $product['name']; ?>">
          <input type="hidden" name="price" value="<?php echo $product['price']; ?>">
          <input type="hidden" name="image" value="<?php echo $product['image']; ?>">
          <input type="hidden" name="qty" id="cartQty" value="1">

          <button type="submit" name="add_to_cart" class="add-btn">
            Add to Cart
          </button>
        </form>

        <!-- BUY NOW -->
        <form method="POST" action="buy_now.php">
          <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
          <input type="hidden" name="name" value="<?php echo $product['name']; ?>">
          <input type="hidden" name="price" value="<?php echo $product['price']; ?>">
          <input type="hidden" name="image" value="<?php echo $product['image']; ?>">
          <input type="hidden" name="qty" id="buyQty" value="1">

          <button type="submit" class="buy-btn">
            Buy Now
          </button>
        </form>

        <?php } else { ?>

          <button class="buy-btn" disabled style="background:gray;">
            SOLD AT OUT
          </button>

        <?php } ?>

      </div>

    </div>

  </div>
  <br>
  <hr class="detail-page-hr">
  <br><br>
  <!--RELATED PRODUCTS (FIXED LOGIC) -->
  <h2 class="related-title">More Products From This Page Section </h2>

  <div class="product-grid">

    <?php if($related->num_rows > 0){ ?>
      <?php while($r = $related->fetch_assoc()){ ?>

        <a href="product-detail.php?id=<?php echo $r['id']; ?>" class="product-card">

          <img src="<?php echo $r['image']; ?>" class="product-img">

          <h3 class="product-name"><?php echo $r['name']; ?></h3>

          <p class="product-price">₹<?php echo $r['price']; ?></p>

        </a>

      <?php } ?>
    <?php } else { ?>
      <p style="text-align:center; width:100%;">No more products found</p>
    <?php } ?>

  </div>

</div>

<?php include("includes/footer.php"); ?>

<script>
// IMAGE SWITCH
function changeImg(el){
  document.getElementById("mainImg").src = el.src;
}

// QTY
function changeQty(val){
  let qty = document.getElementById("qty");
  let cartQty = document.getElementById("cartQty");
  let buyQty = document.getElementById("buyQty");

  let current = parseInt(qty.value);

  if(current + val >= 1){
    let newQty = current + val;

    qty.value = newQty;
    cartQty.value = newQty;
    buyQty.value = newQty;
  }
}
</script>