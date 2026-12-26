<?php
session_start();
include("../includes/db.php");

// ADMIN LOGIN CHECK
if(!isset($_SESSION['admin_id'])){
    header("Location: ../login.php");
    exit();
}

// ADD ADMIN
if(isset($_POST['add'])){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Email already exists?
    $check = $conn->query("SELECT * FROM admins WHERE email='$email'");

    if($check->num_rows == 0){

        $conn->query("INSERT INTO admins (name,email,password,role)
                      VALUES ('$name','$email','$pass','admin')");

        header("Location: admins.php");
        exit();

    }else{
        echo "<script>alert('Email already exists!');</script>";
    }
}

// DELETE ADMIN
if(isset($_GET['delete'])){

    $id = (int)$_GET['delete'];

    // Logged in admin delete na thai
    if($id != $_SESSION['admin_id']){

        $conn->query("DELETE FROM admins WHERE id='$id'");

        header("Location: admins.php");
        exit();
    }
}

// FETCH ADMINS
$result = $conn->query("SELECT * FROM admins ORDER BY id DESC");
$totalAdmins = $result->num_rows;
?>

<!DOCTYPE html>
<html>
<head>

    <title>Admin Management</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="admin-container">

<?php include("sidebar.php"); ?>

<div class="main">

<div class="admin-header">
    <h1>Admin Management</h1>
    <div class="admin-count">
        Total: <?php echo $totalAdmins; ?>
    </div>
</div>

<!-- ADD ADMIN -->

<form method="POST" class="form-box">

    <input
        type="text"
        name="name"
        placeholder="Name"
        required
    >

    <input
        type="email"
        name="email"
        placeholder="Email"
        required
    >

    <input
        type="password"
        name="password"
        placeholder="Password"
        required
    >

    <button type="submit" name="add">
        Add Admin
    </button>

</form>

<!-- ADMIN LIST -->

<table class="admin-table">

<tr>

    <th>ID</th>
    <th>Admin</th>
    <th>Email</th>
    <th>Role</th>
    <th>Action</th>

</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>

    <td>#<?php echo $row['id']; ?></td>

    <td>

        <div class="admin-card">

            <div class="admin-avatar">
                <?php echo strtoupper(substr($row['name'],0,1)); ?>
            </div>

            <?php echo htmlspecialchars($row['name']); ?>

        </div>

    </td>

    <td><?php echo htmlspecialchars($row['email']); ?></td>

    <td><?php echo ucfirst($row['role']); ?></td>

    <td>

        <?php if($row['id'] == $_SESSION['admin_id']){ ?>

            <span class="you-tag">You</span>

        <?php } else { ?>

            <a
                href="?delete=<?php echo $row['id']; ?>"
                class="delete-btn"
                onclick="return confirm('Delete this admin?')"
            >
                Delete
            </a>

        <?php } ?>

    </td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>