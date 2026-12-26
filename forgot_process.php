<?php
include("includes/db.php");
include("includes/header.php");

if(isset($_POST['reset'])){

  $email = $_POST['email'];
  $newpass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

  $check = $conn->query("SELECT * FROM users WHERE email='$email'");

  if($check->num_rows > 0){

    $conn->query("UPDATE users SET password='$newpass' WHERE email='$email'");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Password Updated</title>
  <link rel="stylesheet" href="assets/css/auth.css">
</head>


<<div class="auth-container login-bg">

  <div class="auth-box success-box">
    <h2>Password Updated!</h2>
    <p>Your password has been changed successfully.</p>

    <p>Redirecting to login...</p>

    <a href="login.php" class="auth-btn">Go to Login</a>
  </div>

</div>

<script>
  setTimeout(() => {
    window.location.href = "login.php";
  }, 3000);
</script>

</body>
</html>

<?php
  } else {
?>
  <div style="text-align:center; margin:50px;">
    <h2 style="color:red;">Email not found!</h2>
    <a href="forgot_password.php">Try Again</a>
  </div>
<?php
  }
}
?>

<?php include("includes/footer.php"); ?>