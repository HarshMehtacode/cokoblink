<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: ../login.php");
    exit();
}

if(isset($_POST['add'])){

    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $price = $_POST['price'];
    $desc  = mysqli_real_escape_string($conn, $_POST['description']);

    $main = $_POST['main_category'] ?? '';
    $sub  = $_POST['sub_category'] ?? '';

    $stock = $_POST['stock'];

    $featured = isset($_POST['featured']) ? 1 : 0;

    // Main category athva sub category save karse
    $show_page = !empty($sub) ? $sub : $main;

    // Main Image
    $image = $_FILES['image']['name'];
    move_uploaded_file(
        $_FILES['image']['tmp_name'],
        "../assets/uploads/" . $image
    );

    // Extra 
    $image2 = $_FILES['image2']['name'] ?? '';
    $image3 = $_FILES['image3']['name'] ?? '';
    $image4 = $_FILES['image4']['name'] ?? '';

    if($image2){
        move_uploaded_file(
            $_FILES['image2']['tmp_name'],
            "../assets/uploads/" . $image2
        );
    }

    if($image3){
        move_uploaded_file(
            $_FILES['image3']['tmp_name'],
            "../assets/uploads/" . $image3
        );
    }

    if($image4){
        move_uploaded_file(
            $_FILES['image4']['tmp_name'],
            "../assets/uploads/" . $image4
        );
    }

    $conn->query("
        INSERT INTO products
        (
            name,
            price,
            description,
            image,
            image2,
            image3,
            image4,
            main_category,
            sub_category,
            show_page,
            stock,
            is_featured
        )
        VALUES
        (
            '$name',
            '$price',
            '$desc',
            'assets/uploads/$image',
            'assets/uploads/$image2',
            'assets/uploads/$image3',
            'assets/uploads/$image4',
            '$main',
            '$sub',
            '$show_page',
            '$stock',
            '$featured'
        )
    ");

    header("Location: products.php");
    exit();
}
?>

<!DOCTYPE html>

<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="admin-container">

<?php include("sidebar.php"); ?>

<div class="main">

    <h1>Add Product</h1>

    <form method="POST" enctype="multipart/form-data" class="form-box">

        <input
            type="text"
            name="name"
            placeholder="Product Name"
            required
        >

        <input
            type="number"
            name="price"
            placeholder="Price"
            required
        >

        <input
            type="number"
            name="stock"
            placeholder="Stock Quantity"
            required
        >

        <textarea
            name="description"
            placeholder="Description"
        ></textarea>

        <select id="mainCat" name="main_category" required>
            <option value="">Select Main Category</option>
            <option value="shop">Shop</option>
            <option value="occasions">Occasions</option>
            <option value="corporate">Corporate</option>
            <option value="gifting">Gifting</option>
        </select>

        <select id="subCat" name="sub_category">
            <option value="">No Sub Category</option>
        </select>

        <input type="file" name="image" required>
        <input type="file" name="image2">
        <input type="file" name="image3">
        <input type="file" name="image4">

        <button type="submit" name="add">
            Add Product
        </button>

    </form>

</div>

</div>

<script>
const data = {
    shop: ["dragee","truffles","spreads","premium chocolates"],
    occasions: ["birthday","anniversary","house warming","festival"],
    corporate: ["bulk","custom","office"],
    gifting: ["wedding","party & events","family function"]
};

document.getElementById("mainCat").addEventListener("change", function(){

    let sub = document.getElementById("subCat");

    sub.innerHTML =
        "<option value=''>No Sub Category</option>";

    if(data[this.value]){

        data[this.value].forEach(val => {

            sub.innerHTML +=
                `<option value="${val}">
                    ${val}
                </option>`;

        });

    }

});
</script>

</body>
</html>
