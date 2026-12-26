<?php
include("includes/header.php");
include("includes/db.php");

// FETCH DRAGEE PRODUCTS
$products = $conn->query("SELECT * FROM products WHERE sub_category='dragee'");
?>

<!-- HERO SECTION -->
<section class="page-hero">
  <img src="assets/images/dragee-bann.webp " alt="Dragee">
  <div class="hero-text">
    <h1>Dragee Collection</h1>
    <p>Luxury coated chocolates crafted for every moment</p>
  </div>
</section>

<!-- TITLE -->
<section class="category-head">
  <h2>Our Dragee Picks</h2>
  <p>Handpicked premium chocolates just for you</p>
</section>

<!--PRODUCTS -->
<section class="product-grid">

<?php if($products->num_rows > 0){ ?>

  <?php while($row = $products->fetch_assoc()){ ?>
    
    <div class="product-card">

      <a href="product-detail.php?id=<?php echo $row['id']; ?>">
        <img src="<?php echo $row['image']; ?>">
      </a>

      <h3><?php echo $row['name']; ?></h3>
      <p class="price">₹<?php echo $row['price']; ?></p>

      <?php if($row['stock'] > 0){ ?>
        <a href="product-detail.php?id=<?php echo $row['id']; ?>" class="view-btn">
          View Product
        </a>
      <?php } else { ?>
        <button class="sold-out">Sold Out</button>
      <?php } ?>

    </div>

  <?php } ?>

<?php } else { ?>

  <!--NO PRODUCT -->
  <div class="no-product">
    <h3>No products available </h3>
    <p>Check back soon for fresh dragee collections</p>
  </div>

<?php } ?>

</section>

<!-- BOTTOM PREMIUM SECTION -->
<section class="dragee-info">

  <div class="info-left">
    <img src="assets/images/why-dragee.jpg">
  </div>

  <div class="info-right">
    <h2>Why Our Dragee?</h2>
    <p>
      Each dragee is crafted with precision — a perfect balance of crunch and chocolate.
      Premium ingredients, elegant finish, and unforgettable taste.
    </p>

    <a href="SHOP.php" class="explore-btn">Explore More</a>
  </div>

</section>

<?php include("includes/footer.php"); ?>