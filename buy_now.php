  <?php
  session_start();

  if(isset($_POST['id'])){

    // LOGIN CHECK
    if(!isset($_SESSION['user_id'])){
      header("Location: login.php");
      exit();
    }

    $qty = $_POST['qty'] ?? 1;

    // CLEAR OLD CART
    $_SESSION['cart'] = [];

    // ADD NEW PRODUCT
    $_SESSION['cart'][] = [
      "id" => $_POST['id'],
      "name" => $_POST['name'],
      "price" => $_POST['price'],
      "image" => $_POST['image'],
      "qty" => $qty
    ];

    // DIRECT CHECKOUT
    header("Location: checkout.php");
    exit();
  }