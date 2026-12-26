<?php
include("includes/header.php");
include("includes/db.php");

// FETCH BIRTHDAY PRODUCTS
$products = $conn->query("SELECT * FROM products 
WHERE main_category='occasions' AND sub_category='birthday'");
?>

<!-- HERO -->
<section class="page-hero">
  <img src="assets/images/birthday-bann.webp" alt="Birthday Chocolates">
  <div class="hero-text">
    <h1>Birthday Chocolates </h1>
    <p>Make birthdays sweeter with our special collection</p>
  </div>
</section>

<!-- TITLE -->
<section class="category-head">
  <h2>Birthday Collection</h2>
  <p>Perfect chocolates for unforgettable birthday moments</p>
</section>

<!-- PRODUCTS -->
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
    <h3>No birthday products available </h3>
    <p>Try again later</p>
  </div>

<?php } ?>

</section>

<!-- BOTTOM DESIGN SECTION -->
<section class="dragee-info">

  <div class="info-left">
    <img src="assets/images/why-birthday.jpg">
  </div>

  <div class="info-right">
    <h2>Celebrate with Chocolate</h2>
    <p>
      Birthdays deserve something special. Our handcrafted chocolates 
      bring joy, sweetness, and unforgettable moments to your celebrations.
    </p>

    <a href="SHOP.php" class="explore-btn">Explore More</a>
  </div>

</section>

<?php include("includes/footer.php"); ?>