<?php
include("includes/header.php");
include("includes/db.php");

//FETCH ANNIVERSARY PRODUCTS
$products = $conn->query("SELECT * FROM products 
WHERE main_category='occasions' AND sub_category='anniversary'");
?>

<!-- HERO -->
<section class="page-hero">
  <img src="assets/images/anniversary-bann.png" alt="Anniversary Chocolates">
  <div class="hero-text">
    <h1>Anniversary Chocolates </h1>
    <p>Celebrate love with sweet moments</p>
  </div>
</section>

<!-- TITLE -->
<section class="category-head">
  <h2>Anniversary Collection</h2>
  <p>Elegant chocolates crafted for your special day</p>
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

  <div class="no-product">
    <h3>No anniversary products available </h3>
    <p>Check back soon</p>
  </div>

<?php } ?>

</section>

<!-- BOTTOM SECTION -->
<section class="dragee-info">

  <div class="info-left">
    <img src="assets/images/why-anniversary.jpg">
  </div>

  <div class="info-right">
    <h2>Celebrate Love</h2>
    <p>
      Make your anniversary unforgettable with our premium chocolates, 
      crafted to express love, care, and sweetness.
    </p>

    <a href="SHOP.php" class="explore-btn">Explore More</a>
  </div>

</section>

<?php include("includes/footer.php"); ?>