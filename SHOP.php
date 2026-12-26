<?php
include("includes/header.php");
include("includes/db.php");

// SHOP MAIN PRODUCTS
$products = $conn->query("
SELECT * FROM products
WHERE main_category='shop'
AND (sub_category='' OR sub_category IS NULL)
");
?>

<section class="page-hero">
  <img src="assets/images/shop.png">
  <div class="hero-text">
    <h1>Shop</h1>
    <p>Make every moment special</p>
  </div>
</section>

<section class="occasion-section">

  <h1>Shop Our Chocolates</h1>
  <p>Explore our delicious range of chocolates</p>

  <div class="occasion-grid">


<!-- DRAGEE -->
<div class="occasion-card">
  <img src="assets/images/shop-p1.jpg">
  <h3>Dragee</h3>
  <a href="dragee.php" class="shop-btn">Shop Now</a>
</div>

<!-- TRUFFIES -->
<div class="occasion-card">
  <img src="assets/images/shop-p2.png">
  <h3>Chocolate Truffies</h3>
  <a href="truffies.php" class="shop-btn">Shop Now</a>
</div>

<!-- SPREADS -->
<div class="occasion-card">
  <img src="assets/images/shop-p3.jpg">
  <h3>Chocolate Spreads</h3>
  <a href="spreads.php" class="shop-btn">Shop Now</a>
</div>

<!-- PREMIUM -->
<div class="occasion-card">
  <img src="assets/images/shop-p4.jpg">
  <h3>Premium Chocolates</h3>
  <a href="premium.php" class="shop-btn">Shop Now</a>
</div>

  </div>

</section>


<?php include("includes/footer.php"); ?>
