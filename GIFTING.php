<?php
include("includes/header.php");
include("includes/db.php");

// MAIN GIFTING PRODUCTS ONLY
$products = $conn->query("
SELECT * FROM products
WHERE main_category='gifting'
AND (sub_category='' OR sub_category IS NULL)
");
?>

<!-- HERO -->

<section class="page-hero">
  <img src="assets/images/cor-bann.webp">
  <div class="hero-text">
    <h1>Gifting</h1>
    <p>Perfect chocolates for every special moment</p>
  </div>
</section>

<section class="occasion-section">

  <h1>GIFT TO IMPRESS</h1>
  <p>Build meaningful bonds</p>
</section>

<!-- CATEGORY CARDS -->

<section class="occasion-cards">

  <div class="oc-card">
    <img src="assets/images/gif-p1.jpg">
    <h3>Wedding</h3>
    <a href="wedding.php" class="oc-btn">Explore</a>
  </div>

  <div class="oc-card">
    <img src="assets/images/gif-p2.jpg">
    <h3>Party & Events</h3>
    <a href="party.php" class="oc-btn">Explore</a>
  </div>

  <div class="oc-card">
    <img src="assets/images/gif-p3.jpg">
    <h3>Family Function</h3>
    <a href="family.php" class="oc-btn">Explore</a>
  </div>
  
</section>

<?php include("includes/footer.php"); ?>
