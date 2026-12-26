<?php
include("includes/header.php");
include("includes/db.php");

$products = $conn->query("SELECT * FROM products");
?>

<section class="hamper-section">

  <h1>Build <a>Your</a> Own Hamper</h1>

  <div class="hamper-container">

    <!-- LEFT PRODUCTS -->
    <div class="hamper-products">

      <?php while($row = $products->fetch_assoc()){ ?>

        <div class="hamper-card" onclick="openProduct(<?php echo $row['id']; ?>)">

          <img src="<?php echo $row['image']; ?>">
          <h4><?php echo $row['name']; ?></h4>
          <p>₹<?php echo $row['price']; ?></p>

          <button onclick="event.stopPropagation(); 
            addItem(<?php echo $row['id']; ?>,'<?php echo addslashes($row['name']); ?>',
            <?php echo $row['price']; ?>,'<?php echo $row['image']; ?>')">Add</button>
       
      </div>

      <?php } ?>

    </div>

    <!-- RIGHT HAMPER -->
    <div class="hamper-preview">

      <h2>Your Hamper </h2>

      <div id="selectedItems"></div>

      <h3>Total: ₹<span id="totalPrice">0</span></h3>

      <button onclick="goToCart()">NEXT</button>

    </div>

  </div>

</section>

<?php include("includes/footer.php"); ?>

<script src="assets/js/script.js"></script>