<?php
include("includes/header.php");
include("includes/db.php");

// FETCH HOUSEWARMING PRODUCTS
$products = $conn->query("SELECT * FROM products 
WHERE main_category='occasions' AND sub_category='housewarming'");
?>

<!-- HERO -->
<section class="page-hero">
  <img src="assets/images/house-bann.webp" alt="Housewarming Chocolates">
  <div class="hero-text">
    <h1>Housewarming Chocolates</h1>
    <p>Sweet gifts for a new beginning</p>
  </div>
</section>

<!--TITLE -->
<section class="category-head">
  <h2>Housewarming Collection</h2>
  <p>Perfect chocolates to celebrate new homes & happiness</p>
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

  <!--EMPTY -->
  <div class="no-product">
    <h3>No housewarming products available </h3>
    <p>New collections coming soon</p>
  </div>

<?php } ?>

</section>

<!--BOTTOM SECTION -->
<section class="dragee-info">

  <div class="info-left">
    <img src="assets/images/why-house.jpg">
  </div>

  <div class="info-right">
    <h2>Celebrate New Beginnings</h2>
    <p>
      A new home deserves a sweet start. Our handcrafted chocolates 
      make the perfect gift to spread happiness and warmth.
    </p>

    <a href="SHOP.php" class="explore-btn">Explore More</a>
  </div>

</section>

<?php include("includes/footer.php"); ?>