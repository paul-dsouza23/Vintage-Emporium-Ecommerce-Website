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
  <title>The Vintage Emporium(copy)</title>
</head>

<body>

  <?php
  include "includes/Nav.php";
  
  ?>
 

  <!-- Star section -->
  <section class="star">
    <div class="star-content">
      <h1>The Vintage Emporium: Watches,Shoes, Hats and Belts </h1>
      <h3>Discover Timeless Style With Our Vintage Watches,Hats,Belts, and Shoes</h3>
      <p>Step Back in Time with our Vintage Hats, Belts, Watches, and Shoes.</p>
      <p>Shop Now and Add a Touch of Vintage to Your Wardrobe</p>
      <a href="#about" class="learn">Learn More</a>
    </div>
  </section>

<!-- Category section -->
  <section class="category">

   <h1 class="heading">shop by category</h1>
  
  <div class="cat_container">

  <div class="container">
   <a href="category.php?category=watch" class="cate">
      <!-- <img src="img/category/watch.png" alt="WATCHS"> -->
      <i class="fa-regular fa-clock"></i>

      <h3>Watchs</h3>
   </a>

   <a href="category.php?category=shoes" class="cate">
      <!-- <img src="" alt="SHOES"> -->
      <i class="fa-solid fa-shoe-prints"></i>
      <h3>Shoes</h3>
   </a>

   <a href="category.php?category=hat" class="cate">
      <!-- <img src="" alt="HATS"> -->
      <i class="fa-solid fa-hat-cowboy"></i>
      <h3>Hats</h3>
   </a>

   
   <a href="category.php?category=belts" class="cate">
      <!-- <img src="" alt="BELTS"> -->
      <i class="fa-solid fa-grip-lines"></i>
      <h3>Belts</h3>
   </a>

   </div>
   </div>

</section>

  <!-- Products Section -->

  <section id="Product">
    <a href="Products_page/products.php">
      <h1>Latest Products</h1>
    </a>
    <div class="product-container">

   
    <?php
     $select_products = $conn->prepare("SELECT * FROM `products` LIMIT 6"); 
     $select_products->execute();
     if($select_products->rowCount() > 0){
      while($fetch_product = $select_products->fetch(PDO::FETCH_ASSOC)){
   ?>
   <form action="index.php?pid=<?= $fetch_product['id']; ?>" method="post" >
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
        <input type="submit" value="add to cart"  class="add-to-Cart" name="add_to_cart">
      </div>
    
      </form>
      
   

    <!-- <form action="" method="post" class="swiper-slide slide">
      <input type="hidden" name="pid" value="<= $fetch_product['id']; ?>">
      <input type="hidden" name="name" value="<= $fetch_product['name']; ?>">
      <input type="hidden" name="price" value="<= $fetch_product['price']; ?>">
      <input type="hidden" name="image" value="<= $fetch_product['image_01']; ?>">
      <div class="product-card">
        < href="more_details.php">
        <button type='submit' class="fas fa-heart" name="add_to_wishlist"></button>
        <img src="uploaded_images/<= $fetch_product['img1']; ?>" alt="Product">
        <h2><= $fetch_product['name']; ?></h2></a>
        <div class="price_qt">
          <p class="price"><span>$</span><= $fetch_product['price']; ?><span>/-</span></p>
          <input type="number" name="qty" class="qty" min="1" max="99" onkeypress="if(this.value.length == 2) return false;" value="1">
        </div>
        <p class="description"><= $fetch_product['details']; ?></p>
        <a href="more_details.php"><button class="View">View More</button></a>
        <button class="add-to-Cart">Add to Cart</button>
      </div> -->




    <?php
      }
   }else{
      echo '<p class="empty">no products added yet!</p>';
   }
   ?>
   </div>
   <div class="more-products">
      <a href="#">
        <i class="fa-regular fa-angles-right">
          MORE PRODUCTS</i>
      </a>
    </div>
  </section>










  <!-- About and our team  -->
  <section id="about">
    <h2>About Us</h2>
    <p>We are a team of experts dedicated to providing the best service and products to our customers.Our Store is a
      haven for vintage fashion enthusiasts.From timeless hats to elegant belts, we have everthing you nedd for your
      tressure trove of vintage collection.</p>
    <div class="team">
      <div class="team-member">
        <div class="teamImg">
          <img src="img/Team/Tean4.png" alt="Team Member 1">
        </div>
        <h3>team-member-1</h3>
        <p>CEO</p>
        <span class="Social">
          <i class="fab fa-facebook"></i>
          <i class="fab fa-instagram"></i>
          <i class="fab fa-twitter"></i>
          <i class="fab fa-github"></i>
        </span>
      </div>
      <div class="team-member">
        <div class="teamImg">
          <img src="img//Team/Team2.png" alt="Team Member 2">
        </div>
        <h3>team-member-2</h3>
        <p>Marketing Director</p>
        <span class="Social">
          <i class="fab fa-facebook"></i>
          <i class="fab fa-instagram"></i>
          <i class="fab fa-twitter"></i>
          <i class="fab fa-github"></i>
        </span>
      </div>
      <div class="team-member">
        <div class="teamImg">
          <img src="img/Team/Team3.png" alt="Team Member 3">
        </div>
        <h3>team-member-3</h3>
        <p>Technical Lead</p>
        <span class="Social">
          <i class="fab fa-facebook"></i>
          <i class="fab fa-instagram"></i>
          <i class="fab fa-twitter"></i>
          <i class="fab fa-github"></i>
        </span>
      </div>
    </div>
  </section>




  <!-- Contact Us -->

  <section class="contact">
    <h1>Contact Us</h1>
    <h3>Indulge in the glamour of the past with our vintage fashion collection.Timeless Pieces for the Morden Wardrobe
    </h3>
    <a href="contact.php"><button>Contact Us</button></a>

  </section>



  <?php
  include "includes/Footer.php";
  ?>

<!-- Latest compiled JavaScript -->
<!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>-->
  <script src="JS/user_script.js"></script> 


</body>

</html>