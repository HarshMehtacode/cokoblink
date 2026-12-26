<?php
include("includes/header.php");
include("includes/db.php");

// FETCH CUSTOM PRODUCTS
$products = $conn->query("SELECT * FROM products 
WHERE main_category='corporate' AND sub_category='custom'");
?>

<!-- HERO -->
<section class="page-hero">
  <img src="assets/images/custome-bann.png" alt="Custom Gifts">
  <div class="hero-text">
    <h1>Custom Chocolates </h1>
    <p>Personalized chocolates for your brand</p>
  </div>
</section>

<!-- TITLE -->
<section class="category-head">
  <h2>Custom Collection</h2>
  <p>Design chocolates your way</p>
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
    <h3>No custom products available </h3>
  </div>
<?php } ?>

</section>

<!--BOTTOM -->
<section class="dragee-info">
  <div class="info-left">
    <img src="assets/images/why-custom.jpg">
  </div>

  <div class="info-right">
    <h2>Your Design, Your Style </h2>
    <p>
      Create personalized chocolate gifts with your branding, packaging, 
      and unique ideas.
    </p>
    <a href="SHOP.php" class="explore-btn">Explore More</a>
  </div>
</section>

<?php include("includes/footer.php"); ?>