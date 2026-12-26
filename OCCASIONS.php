<?php
include("includes/header.php");
include("includes/db.php");

// MAIN OCCASIONS PRODUCTS ONLY
$products = $conn->query("
SELECT * FROM products
WHERE main_category='occasions'
AND (sub_category='' OR sub_category IS NULL)
");
?>

<!-- HERO -->

<section class="page-hero">
  <img src="assets/images/occasion_head.png">
  <div class="hero-text">
    <h1>Occasions</h1>
    <p>Make every moment special</p>
  </div>
</section>

<section class="occasion-section">

  <h1>SPECIAL EVENT</h1>
  <p>A little taste of heaven</p>
</section>

<!-- CATEGORY CARDS -->

<section class="occasion-cards">

  <div class="oc-card">
    <img src="assets/images/occ-p1.jpg">
    <h3>Birthday</h3>
    <a href="birthday.php" class="oc-btn">Explore</a>
  </div>

  <div class="oc-card">
    <img src="assets/images/occ-p2.jpg">
    <h3>Anniversary</h3>
    <a href="anniversary.php" class="oc-btn">Explore</a>
  </div>

  <div class="oc-card">
    <img src="assets/images/occ-p3.jpg">
    <h3>Housewarming</h3>
    <a href="housewarming.php" class="oc-btn">Explore</a>
  </div>

  <div class="oc-card">
    <img src="assets/images/occ-p4.jpg">
    <h3>Festival</h3>
    <a href="festival.php" class="oc-btn">Explore</a>
  </div>

</section>

<?php include("includes/footer.php"); ?>
