<?php
include("includes/header.php");
include("includes/db.php");

// FETCH FESTIVAL PRODUCTS
$products = $conn->query("SELECT * FROM products 
WHERE main_category='occasions' AND sub_category='festival'");
?>

<!-- HERO -->
<section class="page-hero">
  <img src="assets/images/festival-bann.webp" alt="Festival Chocolates">
  <div class="hero-text">
    <h1>Festival Chocolates</h1>
    <p>Celebrate every festival with sweetness & joy</p>
  </div>
</section>

<!--TITLE -->
<section class="category-head">
  <h2>Festival Collection</h2>
  <p>Special chocolates crafted for festive celebrations</p>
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
    <h3>No festival products available</h3>
    <p>Festive collection coming soon</p>
  </div>

<?php } ?>

</section>

<!-- BOTTOM SECTION -->
<section class="dragee-info">

  <div class="info-left">
    <img src="assets/images/why-festival.jpg">
  </div>

  <div class="info-right">
    <h2>Spread Joy & Sweetness</h2>
    <p>
      Festivals are all about happiness and sharing. Our premium chocolates 
      add sweetness to every celebration and make every moment memorable.
    </p>

    <a href="SHOP.php" class="explore-btn">Explore More</a>
  </div>

</section>

<?php include("includes/footer.php"); ?>