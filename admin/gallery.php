<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: ../login.php");
    exit();
}

// Upload Image
if(isset($_POST['upload'])){

    $image = $_FILES['gallery']['name'];
    $tmp   = $_FILES['gallery']['tmp_name'];

    if(!empty($image)){

        $filename = time()."_".$image;

        move_uploaded_file($tmp,"../assets/images/".$filename);

        $path = "assets/images/".$filename;

        $conn->query("INSERT INTO gallery (image) VALUES ('$path')");
    }
}

//Delete Image
if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    $img = $conn->query("SELECT image FROM gallery WHERE id='$id'")->fetch_assoc();

    if($img && file_exists("../".$img['image'])){
        unlink("../".$img['image']);
    }

    $conn->query("DELETE FROM gallery WHERE id='$id'");
}

// Fetch Images
$result = $conn->query("SELECT * FROM gallery ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Gallery Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="admin-container">

<?php include("sidebar.php"); ?>

<div class="main">

<h1>Gallery Management</h1>

<!-- Upload Form -->

<form method="POST" enctype="multipart/form-data" class="form-box">

    <input type="file" name="gallery" required>

    <button type="submit" name="upload">
        Upload Image
    </button>

</form>

<br><br>

<!-- Gallery List -->

<table class="product-table">

<tr>
    <th>ID</th>
    <th>Image</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>

    <td><?php echo $row['id']; ?></td>

    <td>
        <img src="../<?php echo $row['image']; ?>" width="80">
    </td>

    <td>
        <a href="?delete=<?php echo $row['id']; ?>"
           onclick="return confirm('Delete this image?')">
           Delete
        </a>
    </td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>