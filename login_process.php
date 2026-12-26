<?php
session_start();
include("includes/db.php");

$error = "";

// LOGIN CHECK
if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // ==========================
    // 1. ADMIN TABLE CHECK
    // ==========================
    $stmt = $conn->prepare("SELECT * FROM admins WHERE email=? AND is_active=1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $adminResult = $stmt->get_result();

    if($adminResult->num_rows > 0){

        $admin = $adminResult->fetch_assoc();

        
        if(password_verify($password, $admin['password'])){

            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['admin_email'] = $admin['email'];
            $_SESSION['admin_role'] = $admin['role'];

            header("Location: admin/dashboard.php");
            exit();

        }else{
            $error = "Wrong Password!";
        }

    }else{

        // ==========================
        // 2. USER TABLE CHECK
        // ==========================
        $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $userResult = $stmt->get_result();

        if($userResult->num_rows > 0){

            $user = $userResult->fetch_assoc();

            if(password_verify($password, $user['password'])){

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];

                if(isset($user['role'])){
                    $_SESSION['role'] = $user['role'];
                }

                $_SESSION['login_success'] = "Welcome ".$user['name']."!";

                header("Location: index.php");
                exit();

            }else{
                $error = "Wrong Password!";
            }

        }else{
            $error = "User not found!";
        }
    }

}else{
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login Failed</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<div class="login-error-container">

<div class="login-error-box">

<h2>Login Failed</h2>

<p><?php echo $error; ?></p>

<a href="login.php" class="back-btn">
Try Again
</a>

</div>

</div>

</body>
</html>