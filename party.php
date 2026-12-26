<?php
include("includes/header.php");
include("includes/db.php");

//FETCH PARTY PRODUCTS
$products = $conn->query("SELECT * FROM products 
WHERE main_category='gifting' AND sub_category='party'");
?>

<!--HERO -->
<section class="page-hero">
  <img src="assets/images/party-bann.jpg" alt="Party Chocolates">
  <div class="hero-text">
    <h1>Party & Events</h1>
    <p>Make every celebration fun & delicious</p>
  </div>
</section>

<!--TITLE -->
<section class="category-head">
  <h2>Party Collection</h2>
  <p>Chocolates perfect for parties & special events</p>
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
        <a href="product-detail.php?id=<?php echo $row['id']; ?>" class="view-btn">View Product</a>
      <?php } else { ?>
        <button class="sold-out">Sold Out</button>
      <?php } ?>
    </div>

  <?php } ?>
<?php } else { ?>
  <div class="no-product">
    <h3>No party products available</h3>
  </div>
<?php } ?>

</section>

<!-- BOTTOM -->
<section class="dragee-info">
  <div class="info-left">
    <img src="assets/images/why-party.jpg">
  </div>

  <div class="info-right">
    <h2>Celebrate Every Moment</h2>
    <p>
      From birthdays to big events, our chocolates bring joy, fun, 
      and sweetness to every celebration.
    </p>
    <a href="SHOP.php" class="explore-btn">Explore More</a>
  </div>
</section>

<?php include("includes/footer.php"); ?>