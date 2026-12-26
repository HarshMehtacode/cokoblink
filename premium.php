<?php
include("includes/header.php");
include("includes/db.php");

// FETCH PREMIUM PRODUCTS
$products = $conn->query("SELECT * FROM products WHERE sub_category='premium'");
?>

<!--HERO -->
<section class="page-hero">
  <img src="assets/images/primium-bann.webp" alt="Premium Chocolates">
  <div class="hero-text">
    <h1>Premium Chocolates</h1>
    <p>Luxury chocolates crafted for special moments</p>
  </div>
</section>

<!-- TITLE -->
<section class="category-head">
  <h2>Our Premium Collection</h2>
  <p>Experience the finest taste of handcrafted chocolates</p>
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

  <!-- EMPTY -->
  <div class="no-product">
    <h3>No premium chocolates available</h3>
    <p>Luxury collection coming soon</p>
  </div>

<?php } ?>

</section>

<!-- BOTTOM SECTION -->
<section class="dragee-info">

  <div class="info-left">
    <img src="assets/images/why-premium.jpg">
  </div>

  <div class="info-right">
    <h2>Why Premium?</h2>
    <p>
      Crafted with the highest quality ingredients and elegant presentation, 
      our premium chocolates are perfect for gifting and unforgettable experiences.
    </p>

    <a href="SHOP.php" class="explore-btn">Explore More</a>
  </div>

</section>

<?php include("includes/footer.php"); ?>