  <?php
  include("includes/header.php");
  include("includes/db.php");

  // FETCH TRUFFIES PRODUCTS
  $products = $conn->query("SELECT * FROM products WHERE sub_category='truffies'");
  ?>

  <!--HERO -->
  <section class="page-hero">
    <img src="assets/images/truffies-bann.png" alt="Truffles">
    <div class="hero-text">
      <h1>Chocolate Truffles</h1>
      <p>Rich, smooth & irresistible chocolate experience</p>
    </div>
  </section>

  <!-- TITLE -->
  <section class="category-head">
    <h2>Our Truffles Collection</h2>
    <p>Indulge in handcrafted premium truffles</p>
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

    <!-- EMPTY -->
    <div class="no-product">
      <h3>No truffles available</h3>
      <p>We’ll add fresh stock soon</p>
    </div>

  <?php } ?>

  </section>

  <!-- BOTTOM SECTION -->
  <section class="dragee-info">

    <div class="info-left">
      <img src="assets/images/why-trufees.jpg">
    </div>

    <div class="info-right">
      <h2>Why Our Truffles?</h2>
      <p>
        Made with rich cocoa and smooth fillings, our truffles melt in your mouth 
        and deliver a luxurious chocolate experience every time.
      </p>

      <a href="SHOP.php" class="explore-btn">Explore More</a>
    </div>

  </section>

  <?php include("includes/footer.php"); ?>