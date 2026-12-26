<?php
include("includes/header.php");
include("includes/db.php");

// FETCH FAMILY PRODUCTS
$products = $conn->query("SELECT * FROM products 
WHERE main_category='gifting' AND sub_category='family'");
?>

<!--HERO -->
<section class="page-hero">
  <img src="assets/images/family-bann.webp" alt="Family Gifts">
  <div class="hero-text">
    <h1>Family Gifts</h1>
    <p>Sweet moments with your loved ones</p>
  </div>
</section>

<!-- TITLE -->
<section class="category-head">
  <h2>Family Collection</h2>
  <p>Chocolates for every family celebration</p>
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
        <a href="product-detail.php?id=<?php echo $row['id']; ?>" class="view-btn">View Product</a>
      <?php } else { ?>
        <button class="sold-out">Sold Out</button>
      <?php } ?>

    </div>

  <?php } ?>
<?php } else { ?>
  <div class="no-product">
    <h3>No family products available</h3>
  </div>
<?php } ?>

</section>

<!--BOTTOM -->
<section class="dragee-info">
  <div class="info-left">
    <img src="assets/images/why-family.jpg">
  </div>

  <div class="info-right">
    <h2>Moments with Family</h2>
    <p>
      Celebrate every family gathering with chocolates that bring joy, 
      love, and togetherness.
    </p>
    <a href="SHOP.php" class="explore-btn">Explore More</a>
  </div>
</section>

<?php include("includes/footer.php"); ?>