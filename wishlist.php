<?php

include 'includes/dbConnect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   header('location:login_signup_forgot/login_signup.php');
}

if(isset($_POST['delete'])){
   $wish_id = $_POST['wish_id'];
   $delete_wishlist_item = $conn->prepare("DELETE FROM `wishlist` WHERE id = ?");
   $delete_wishlist_item->execute([$wish_id]);
}

if(isset($_GET['delete_all'])){
   $delete_wishlist_item = $conn->prepare("DELETE FROM `wishlist` WHERE user_id = ?");
   $delete_wishlist_item->execute([$user_id]);
   header('location:wishlist.php');
}

if(isset($_POST['update_qty'])){
   $wish_id = $_POST['wish_id'];
   $qty = $_POST['qty'];
   $update_qty = $conn->prepare("UPDATE `wishlist` SET quantity = ? WHERE id = ?");
   $update_qty->execute([$qty, $wish_id]);
   $message[] = 'wishlist quantity updated';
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
  <title>Wishlist</title>
</head>

<body>

  <?php
  include "includes/Nav.php";
  
  ?>
 

<section id="Product" class="cart">

   <h1 class="heading">Wishlist</h1>

   <div class="product-container">

   <?php
      $grand_total = 0;
      $select_wishlist = $conn->prepare("SELECT * FROM `wishlist` WHERE user_id = ?");
      $select_wishlist->execute([$user_id]);
      if($select_wishlist->rowCount() > 0){
         while($fetch_wishlist = $select_wishlist->fetch(PDO::FETCH_ASSOC)){
   ?>
   <form action="wishlist.php?pid=<?= $fetch_wishlist['pid']; ?>" method="post">
   <div class="product-card">
      <input type="hidden" name="wish_id" value="<?= $fetch_wishlist['id']; ?>">
      <img src="uploaded_images/<?= $fetch_wishlist['image']; ?>" alt="Product">
      <h2><?= $fetch_wishlist['name']; ?></h2>
      <div class="price_qt">
          <p class="price"><span>$</span><?= $fetch_wishlist['price']; ?><span>/-</span></p>
          <input type="number" name="qty" class="qty" min="1" max="99" onkeypress="if(this.value.length == 2) return false;" value="<?= $fetch_wishlist['quantity']; ?>">
          <button class="fa-solid fa-pen" name="update_qty"><span>Update</span></button>
        </div>
      <div class="sub-total"> sub total : <span>$<?= $sub_total = ($fetch_wishlist['price'] * $fetch_wishlist['quantity']); ?>/-</span> </div>
      <a href="more_details.php?pid=<?= $fetch_wishlist['pid']; ?>" class="View">View More</a>
      <input type="submit" value="delete item" onclick="return confirm('delete this from cart?');" class="del" name="delete">
       <button class="add-to-Cart" name="add_to_cart">Add to cart</button>
   </form>
         </div>
   <?php
   $grand_total += $sub_total;
      }
   }else{
      echo '<p class="empty">your wishlist is empty</p>';
   }
   ?>
   </div>
 

   <div class="cart-total">
      <p>grand total : <span>$<?= $grand_total; ?>/-</span></p>
        <a href="shop.php" class="btn">continue shopping</a>
      <a href="cart.php?delete_all" class="delete-btn <?= ($grand_total > 1)?'':'disabled'; ?>" onclick="return confirm('delete all from cart?');">delete all item</a>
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