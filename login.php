<?php include("includes/header.php"); ?>
<?php include("includes/db.php"); ?>
<link rel="stylesheet" href="assets/css/auth.css">
<?php if(isset($_SESSION['login_error'])){ ?>
  <div class="error-msg">
    <?php echo $_SESSION['login_error']; ?>
  </div>
<?php unset($_SESSION['login_error']); } ?>
<div class="auth-container login-bg">

  <form method="POST" action="login_process.php" class="auth-box">
    <h2>LOGIN</h2>
    <input type="email" name="email" placeholder="Email Address" required>
    <input type="password" name="password" placeholder="Password" required>

    <button type="submit" name="login">Login</button>

    <p class="extra-link"><a href="forgot_password.php">Forgot Password?</a></p>
    <p>New user? <a href="register.php" class="create-a-link">Create Account</a></p>
  </form>

</div>

<?php include("includes/footer.php"); ?>