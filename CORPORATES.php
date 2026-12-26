<?php
include("includes/header.php");
include("includes/db.php");

// MAIN CORPORATE PRODUCTS ONLY
$products = $conn->query("
SELECT * FROM products
WHERE main_category='corporate'
AND (sub_category='' OR sub_category IS NULL)
");
?>

<!-- HERO -->

<section class="page-hero">
  <img src="assets/images/corporate_head.png">
  <div class="hero-text">
    <h1>Corporate Gifting</h1>
    <p>Premium chocolates for business & bulk orders</p>
  </div>
</section>
<section class="occasion-section">

  <h1>CLASSY EVENT</h1>
  <p>Unwrap the fun</p>
</section>

<!-- CATEGORY CARDS -->

<section class="occasion-cards">

  <div class="oc-card">
    <img src="assets/images/cor-p1.webp">
    <h3>Bulk Orders</h3>
    <a href="bulk.php" class="oc-btn">Explore</a>
  </div>

  <div class="oc-card">
    <img src="assets/images/cor-p2.jpg">
    <h3>Custom Gifts</h3>
    <a href="custom.php" class="oc-btn">Explore</a>
  </div>

  <div class="oc-card">
    <img src="assets/images/cor-p3.jpg">
    <h3>Office Gifting</h3>
    <a href="office.php" class="oc-btn">Explore</a>
  </div>

</section>

<?php include("includes/footer.php"); ?>
