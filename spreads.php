<?php
include("includes/header.php");
include("includes/db.php");

// FETCH SPREADS PRODUCTS
$products = $conn->query("SELECT * FROM products WHERE sub_category='spreads'");
?>

<!--HERO -->
<section class="page-hero">
  <img src="assets/images/spread-bann.webp" alt="Spreads">
  <div class="hero-text">
    <h1>Chocolate Spreads</h1>
    <p>Smooth, creamy & perfect for every bite</p>
  </div>
</section>

<!--TITLE -->
<section class="category-head">
  <h2>Our Spreads Collection</h2>
  <p>Delicious spreads made with premium ingredients</p>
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

  <!--EMPTY -->
  <div class="no-product">
    <h3>No spreads available</h3>
    <p>New delicious spreads coming soon</p>
  </div>

<?php } ?>

</section>

<!--BOTTOM SECTION -->
<section class="dragee-info">

  <div class="info-left">
    <img src="assets/images/why-spreads.jpg">
  </div>

  <div class="info-right">
    <h2>Why Our Spreads?</h2>
    <p>
      Rich, creamy and made with the finest cocoa, our spreads are perfect for 
      bread, desserts, or just a spoonful of happiness.
    </p>

    <a href="SHOP.php" class="explore-btn">Explore More</a>
  </div>

</section>

<?php include("includes/footer.php"); ?>