<?php

include 'includes/dbConnect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
}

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
  <title>More Details</title>
</head>

<body>

  <?php
  include "includes/Nav.php";
  
  ?>

<section class="more-details">

   <h1>More details</h1>

   <?php
     $pid = $_GET['pid'];
     $select_products = $conn->prepare("SELECT * FROM `products` WHERE id = ?"); 
     $select_products->execute([$pid]);
     if($select_products->rowCount() > 0){
      while($fetch_product = $select_products->fetch(PDO::FETCH_ASSOC)){
         $GLOBALS['cate']=$fetch_product['category'];
   ?>
   <div class="more-container">
   <form action="more_details.php?pid=<?=$fetch_product['id']; ?>" method="post" class="box">
      <div class="row">
         <div class="image-container">
            <div class="main-image">
                <img src="uploaded_images/<?= $fetch_product['img1']; ?>" alt="">
            </div>
            <div class="sub-image">
               <img src="uploaded_images/<?= $fetch_product['img1']; ?>" alt="">
               <img src="uploaded_images/<?= $fetch_product['img2']; ?>" alt="">
               <img src="uploaded_images/<?= $fetch_product['img3']; ?>" alt="">
            </div>
         </div>
         <div class="content">
            <div class="name"><?= $fetch_product['name']; ?></div>
            <div class="flex">
               <div class="price"><span>$</span><?= $fetch_product['price']; ?><span>/-</span></div>
               <input type="number" name="qty" class="qty" min="1" max="99" onkeypress="if(this.value.length == 2) return false;" value="1">
            </div>
            <div class="details"><?= $fetch_product['details']; ?></div>
            <div class="flex-btn">
               <input type="submit" value="add to cart" class="btn" name="add_to_cart">
               <input class="option-btn" type="submit" name="add_to_wishlist" value="add to wishlist">
            </div>
         </div>
      </div>
   </form>
   
   <?php
      }
   }else{
      echo '<p class="empty">no products added yet!</p>';
   }
   ?>
</div>
</section>






<section id="Product">
    <a href="Products_page/products.php">
      <h1>You might also like </h1>
    </a>
    <div class="product-container">

   
    <?php
    $select_products = $conn->prepare("SELECT * FROM `products` WHERE category LIKE '%{$GLOBALS['cate']}%'"); 
     $select_products->execute();
     if($select_products->rowCount() > 0){
      while($fetch_product = $select_products->fetch(PDO::FETCH_ASSOC)){
        $cat=$fetch_product['category'];
        $pid=$fetch_product['id'];
   ?>
   <form action="category.php?pid=<?php echo $pid?>" method="post" >
      <div class="product-card">
       
      <button class="fas fa-heart heart" type="submit" name="add_to_wishlist"></button>

        <img src="uploaded_images/<?= $fetch_product['img1']; ?>" alt="Product">
        <h2><?= $fetch_product['name']; ?></h2>
        <div class="price_qt">
          <p class="price"><span>$</span><?= $fetch_product['price']; ?><span>/-</span></p>
          <input type="number" name="qty" class="qty" min="1" max="99" onkeypress="if(this.value.length == 2) return false;" value="1">
        </div>
        <!-- <p class="description"><= $fetch_product['details']; ?></p> -->
        <a href="more_details.php?pid=<?= $fetch_product['id']; ?>" ><h3 class="View">View More</h3></a>

        <input type="submit" value="add to cart"  name="add_to_cart" class="add-to-Cart">
      </div>
    
      </form>
      <?php
      }
   }else{
      echo '<p class="empty">no products added yet!</p>';
   }
   ?>
   
     </div>
   </section>



<?php
  include "includes/Footer.php";
  ?>

<!-- Latest compiled JavaScript -->
<!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>-->
  <script src="JS/user_script.js"></script> 


</body>

</html>