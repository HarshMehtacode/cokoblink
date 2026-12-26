<?php
include("includes/db.php");

if(isset($_POST['query'])){

  $q = mysqli_real_escape_string($conn, $_POST['query']);

  $sql = "SELECT id,name,image FROM products 
          WHERE name LIKE '%$q%' LIMIT 5";

  $res = $conn->query($sql);

  if($res->num_rows > 0){

    while($row = $res->fetch_assoc()){
      echo '
      <div class="live-item">
        <a href="product-detail.php?id='.$row['id'].'">
          <img src="'.$row['image'].'">
          '.$row['name'].'
        </a>
      </div>';
    }

  } else {
    echo "<div class='live-item'>No product found</div>";
  }

}
?>