<?php

include 'includes/dbConnect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

include 'includes/insert_wishlist_cart.php';

?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style/user_style.css">
  

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Libre+Caslon+Text:ital@1&display=swap" rel="stylesheet">
  <!-- Latest compiled and minified CSS -->
<!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css"> -->

<!-- jQuery library -->
<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script> -->
  <title>Search</title>
</head>

<body>

  <?php
  include "includes/Nav.php";
  
  ?>
 

 <section class="search-form">
   <form action="" method="post">
      <input type="text" name="search_box" placeholder="search here..." maxlength="100" class="box" required>
      <button type="submit" class="fas fa-search" name="search_btn"></button>
   </form>
</section>


<section id="Product">
   
    <div class="product-container">

    <?php
      if(isset($_POST['search_box']) OR isset($_POST['search_btn'])){
        $search_box = $_POST['search_box'];
        $select_products = $conn->prepare("SELECT * FROM `products` WHERE name LIKE '%{$search_box}%'"); 
        $select_products->execute();
        if($select_products->rowCount() > 0){
         while($fetch_product = $select_products->fetch(PDO::FETCH_ASSOC)){
        $pid=$fetch_product['id']; 
   ?>

     <form action="search.php?pid=<?= $pid ?>" method="post">
      <div class="product-card">
        <a href="more_details.php">
        <button class="fas fa-heart heart" name="add_to_wishlist"></button>
        <img src="uploaded_images/<?= $fetch_product['img1']; ?>" alt="Product">
        <h2><?= $fetch_product['name']; ?></h2></a>
        <div class="price_qt">
          <p class="price"><span>$</span><?= $fetch_product['price']; ?><span>/-</span></p>
          <input type="number" name="qty" class="qty" min="1" max="99" onkeypress="if(this.value.length == 2) return false;" value="1">
        </div>
        <!-- <p class="description"><= $fetch_product['details']; ?></p> -->
        <a href="more_details.php?pid=<?= $fetch_product['id']; ?>" class="View">View More</a>
       <button class="add-to-Cart" name="add_to_cart">Add to cart</button>
      </div>
    
      </form>
      
      <?php
      }
   }else{
      echo '<p class="empty">no products found!</p>';
   }
}
   ?>
   </div>
   <h6></h6>
</section>





 <?php
  include "includes/Footer.php";
  ?>

<!-- Latest compiled JavaScript -->
<!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>-->
  <script src="JS/user_script.js"></script> 


</body>

</html>