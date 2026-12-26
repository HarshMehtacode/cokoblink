<?php include("includes/header.php"); ?>
<link rel="stylesheet" href="assets/css/auth.css">

<div class="auth-container login-bg">

  <form method="POST" action="forgot_process.php" class="auth-box">
    <h2>Reset Password</h2>

    <input type="email" name="email" placeholder="Enter your email" required>
    <input type="password" name="new_password" placeholder="New Password" required>

    <button type="submit" name="reset">Reset Password</button>

  </form>

</div>

<?php include("includes/footer.php"); ?>