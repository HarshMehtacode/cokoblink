 <?php
session_start();

// Admin session remove
unset($_SESSION['admin_id']);
unset($_SESSION['admin_name']);
unset($_SESSION['admin_email']);
unset($_SESSION['admin_role']);

// Redirect to login page
header("Location: ../login.php");
exit();
?>