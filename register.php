<?php include("includes/header.php"); ?>
<link rel="stylesheet" href="assets/css/auth.css">

<div class="auth-container register-bg">

  <form method="POST" action="register_process.php" class="auth-box">
    <h2>Create Account</h2>

    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email Address" required>
    <input type="password" name="password" placeholder="Password" required>

    <button type="submit" name="register">Sign Up</button>

    <p>Already have account? <a href="login.php">Login</a></p>
  </form>

</div>

<?php include("includes/footer.php"); ?>