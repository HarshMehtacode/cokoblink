<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once("includes/cart_helper.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>CokoBlink</title>

  <link rel="stylesheet" href="assets/fonts/fontawesome/css/all.min.css">

  <!-- CSS -->
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<!-- SALE LINE -->
<div class="sale-line">
  Free delivery above ₹2000/- | Jamnagar: 24-48Hrs | Outstation: 72-96 Hrs
</div>

<!--LOGIN SUCCESS POPUP -->
<?php if(isset($_SESSION['login_success'])){ ?>
  
<?php unset($_SESSION['login_success']); } ?>

<header>
  <nav class="navbar">

    <!-- LOGO -->
    <div class="logo">
      <a href="index.php">
        <img src="assets/images/coko-img.png" alt="logo">
      </a>
    </div>

    <!-- NAV LINKS -->
    <ul class="nav-links">

      <li class="dropdown">
        <a href="SHOP.php" class="a-back">SHOP</a>
        <ul class="submenu">
          <li><a href="dragee.php">Dragee</a></li>
          <li><a href="truffies.php">Truffles</a></li>
          <li><a href="spreads.php">Spreads</a></li>
          <li><a href="premium.php">Premium Chocolates</a></li>
        </ul>
      </li>

      <li class="dropdown">
        <a href="OCCASIONS.php" class="a-back">OCCASIONS</a>
        <ul class="submenu">
          <li><a href="birthday.php">Birthday</a></li>
          <li><a href="anniversary.php">Anniversary</a></li>
          <li><a href="housewarming.php">House Warming</a></li>
          <li><a href="festival.php">Festival</a></li>
        </ul>
      </li>

      <li class="dropdown">
        <a href="CORPORATES.php" class="a-back">CORPORATES</a>
        <ul class="submenu">
          <li><a href="bulk.php">Bulk</a></li>
          <li><a href="custom.php">Custom</a></li>
          <li><a href="office.php">Office</a></li>
        </ul>
      </li>

      <li class="dropdown">
        <a href="GIFTING.php" class="a-back">GIFTING</a>
        <ul class="submenu">
          <li><a href="wedding.php">Wedding</a></li>
          <li><a href="party.php">Party & Events</a></li>
          <li><a href="family.php">Family Function</a></li>
        </ul>
      </li>

      <li>
        <a href="hamper.php" class="a-back">BUILD YOUR OWN HAMPER</a>
      </li>

    </ul>

    <!-- ICONS -->
    <div class="nav-icons">

       <i class="fas fa-search" id="openSearch"></i>
        <div class="search-overlay" id="searchOverlay">

  <div class="search-box">

    <i class="fas fa-search"></i>

    <input type="text" id="searchInput" placeholder="Search for chocolates...">

    <span id="closeSearch">&times;</span>

  </div>

  <!-- LIVE RESULT -->
  <div id="liveResult"></div>

</div>

      <?php if(isset($_SESSION['user_id'])){ ?>

        <!--LOGGED IN -->
        <div class="user-menu">
          <span class="user-name">
            <?php echo $_SESSION['user_name']; ?>
          </span>

          <div class="user-dropdown">
            <a href="orders.php">My Orders</a>
            <a href="logout.php">Logout</a>
          </div>
        </div>

      <?php } else { ?>

        <!-- NOT LOGGED -->
        <a href="login.php">
          <i class="fas fa-user"></i>
        </a>

      <?php } ?>

      <!--CART -->
      <a href="cart.php" class="cart-icon">
        <i class="fas fa-shopping-cart"></i>

        <span class="cart-count">
          <?php echo getCartCount(); ?>
        </span>
      </a>

    </div>

  </nav>
  <div class="search-overlay" id="searchOverlay">

  <div class="search-box">

    <i class="fas fa-search"></i>

    <form action="search.php" method="GET">
      <input type="text" name="q" placeholder="Search for..." required>
    </form>

    <span class="close-search" id="closeSearch">&times;</span>

  </div>
<div class="live-search-result" id="liveResult"></div>  

</div>
</header>