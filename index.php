<?php require_once("includes/header.php"); ?>
<?php include("includes/db.php"); ?>

<!-- aiya whatsapp mate nu icon che -->
<a href="https://wa.me/7211150519" target="_blank" class="whatsapp-float">
  <i class="fab fa-whatsapp"></i>
</a>
<!--HERO SLIDER -->
<div class="hero-video">

  <video autoplay muted loop playsinline>
    <source src="assets/images/v1.mp4" type="video/mp4">
  </video>

  <div class="hero-overlay">
    <h1>MELTS IN A BLINK OF AN EYE</h1>
    <p>Premium Chocolates for Every Moment</p>
    <button href="SHOP.php" class="hero-btn">Explore Now</button>
  </div>


</div>

<?php
$result = $conn->query("SELECT * FROM products ORDER BY id DESC LIMIT 1");
$row = $result->fetch_assoc();
?>
<?php
$couponQ = $conn->query("SELECT * FROM coupons WHERE active=1 LIMIT 1");
$coupon = $couponQ->fetch_assoc();
?>
<section class="featured-product">

  <h2>Latest Launch</h2>

  <div class="fp-container">

    <!-- LEFT IMAGE -->
    <div class="fp-left">
      <img src="<?php echo $row['image']; ?>" class="main-img">
    </div>

    <!-- RIGHT DETAILS -->
    <div class="fp-right">

      <h1><?php echo $row['name']; ?></h1>
      <a>
        <p class="price">₹<?php echo $row['price']; ?></p>
      </a>

      <p class="desc"><?php echo $row['description']; ?></p>

      <!-- QUANTITY -->
      <div class="qty-box">
        <button type="button" onclick="productQtyChange(-1)">-</button>

        <input type="number" id="qty" value="1" min="1">

        <button type="button" onclick="productQtyChange(1)">+</button>
      </div>

      <input type="hidden" id="formQty" name="qty" value="1">

      <!-- PINCODE -->
      <div class="pincode">
        <input type="text" id="couponCode" placeholder="Enter Coupon Code" class="input-pin">
        <button class="check-btn" onclick="applyCoupon()">Apply</button>
      </div>

      <h1 id="successMsg" class="success-msg"></h1>

      <!-- ADD TO CART -->
      <form method="POST" action="cart.php">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        <input type="hidden" name="name" value="<?php echo $row['name']; ?>">
        <input type="hidden" name="price" value="<?php echo $row['price']; ?>">
        <input type="hidden" name="image" value="<?php echo $row['image']; ?>">
        <input type="hidden" name="qty" id="formQty" value="1">

        <button type="submit" name="add_to_cart" class="add-cart">ADD TO CART</button>
      </form>

    </div>

  </div>

</section>

<!-- aiya thi products show kravi chi ======= -->
<?php
$products = $conn->query("SELECT * FROM products ORDER BY id DESC LIMIT 8 ");
?>

<section class="home-products">

  <h2 class="section-title">Our Range of Chocolate</h2>

  <div class="product-grid">

    <?php while ($row = $products->fetch_assoc()) { ?>

      <a href="product-detail.php?id=<?php echo $row['id']; ?>" class="product-card">

        <img src="<?php echo $row['image']; ?>" class="product-img">

        <h3 class="product-name"><?php echo $row['name']; ?></h3>

        <p class="product-price">₹<?php echo $row['price']; ?></p>

      </a>

    <?php } ?>

  </div>

</section>

<!-- =====================================POPUP START ================================================ -->
<div id="offerPopup" class="popup">
  <div class="popup-box">

    <!-- LEFT IMAGE -->
    <div class="popup-left">
      <img src="<?php echo $coupon['image']; ?>">
    </div>

    <!-- RIGHT -->
    <div class="popup-right">
      <span class="close-btn" onclick="closePopup()">✖</span>

      <h2>Special Offer!!!</h2>

      <h1 class="coupon-code">
        <?php echo $coupon['code']; ?>
      </h1>

      <p class="coupon-desc">
        Get <?php echo $coupon['discount']; ?>% OFF on your order
      </p>

      <p class="coupon-extra">
        <?php echo $coupon['description']; ?>
      </p>

      <p class="coupon-valid">
        Valid Till: <?php echo $coupon['expiry_date']; ?>
      </p>

    </div>

  </div>
</div>
<!-- =========================================== POPUP END ======================================= -->

<!--============================== why are we diffrent =================== -->
<div class="why-section">

  <h2 class="why-title">Why Are We Different <a>?</a></h2>

  <div class="why-box">

    <!-- LEFT IMAGE -->
    <div class="why-img">
      <img src="assets/images/why.png" alt="">
    </div>

    <!-- RIGHT CONTENT -->
    <div class="why-content">

      <h3>We're Personal & Thoughtful</h3>

      <p>
        Every chocolate we make begins with a story—yours.
        Whether it's a quiet craving or a grand gesture, every piece
        is designed with care, intention, and a pinch of personality.
        From cocoa bean to ribbon-tied box, every detail is considered.
      </p>

      <a href="SHOP.php" class="why-btn">Explore Now</a>

    </div>

  </div>

</div>

<!-- =======aiya thi ek gift box desgin start kru chu ============= -->
<section class="gift-section">

  <div class="gift-container">

    <div class="gift-left">
      <img src="assets/images/gift-section.png" alt="gift">
    </div>

    <div class="gift-right">
      <h1>Gift to Impress</h1>

      <p>
        Our craft house has been curating meaningful chocolate experiences
        for leading global companies <a>since 2015</a>.
      </p>

      <a href="CORPORATES.php" class="gift-btn">
        EXPLORE CORPORATE GIFTING
      </a>
    </div>

  </div>

</section>
<?php
$gallery = $conn->query("SELECT * FROM gallery LIMIT 5");
?>
<br><br><br><br>
<?php
$gallery = $conn->query("SELECT * FROM gallery ORDER BY id DESC LIMIT 6");
?>

<section class="follow-section">

    <h2>FOLLOW US</h2>
    <h1>@cokoblink On Social Media</h1>

    <div class="social-links">

        <a href="https://facebook.com/cokoblink" target="_blank">
            <img src="assets/images/facebook.png" alt="Facebook">
        </a>

        <a href="https://twitter.com/cokoblink" target="_blank">
            <img src="assets/images/twitter.png" alt="Twitter">
        </a>

        <a href="https://instagram.com/cokoblink" target="_blank">
            <img src="assets/images/instagram.png" alt="Instagram">
        </a>

    </div>

    <div class="insta-grid">

        <?php if($gallery->num_rows > 0){ ?>

            <?php while($g = $gallery->fetch_assoc()){ ?>

                <div class="insta-box">
                    <img src="<?php echo $g['image']; ?>" alt="Gallery Image">
                </div>

            <?php } ?>

        <?php } else { ?>

            <p>No Gallery Images Found.</p>

        <?php } ?>

    </div>

</section>
<!--review -->
<div class="review-heading">
<h1 >CUSTOMER REVIEWS</h1>
</div>
<section class="review-section">

    <h2>AFTER ORDER YOU CAN RATE US HERE ↓ </h2>

    <form action="save-review.php" method="POST" class="review-form">

        <input type="text" name="name" placeholder="Your Name" required class="text">

        <select name="rating" required>
            <option value="">Select Rating</option>
            <option value="5">⭐⭐⭐⭐⭐</option>
            <option value="4">⭐⭐⭐⭐</option>
            <option value="3">⭐⭐⭐</option>
            <option value="2">⭐⭐</option>
            <option value="1">⭐</option>
        </select>

        <textarea name="review" placeholder="Write Review..." required></textarea>

        <button type="submit">Submit Review</button>

    </form>

</section>

<?php
$reviews = $conn->query("
SELECT * FROM reviews
WHERE status=1
ORDER BY id DESC
LIMIT 6
");
?>

<div class="review-list">

<?php while($r = $reviews->fetch_assoc()) { ?>

    <div class="review-card">

        <h3><?php echo $r['name']; ?>

        <h4>
        <?php
        for($i=1;$i<=$r['rating'];$i++)
        {
            echo "⭐";
        }
        ?>
        </h4>
        </h3>
        <p><?php echo $r['review']; ?></p>

    </div>

<?php } ?>

</div>


<?php include("includes/footer.php"); ?>
<script src="assets/js/script.js"></script>