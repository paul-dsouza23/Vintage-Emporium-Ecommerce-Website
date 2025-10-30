<?php

include 'includes/dbConnect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
  header('location:login_signup_forgot/login_signup.php');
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
  <title>User Orders</title>
</head>

<body>

  <?php
  include "includes/Nav.php";
  
  ?>
 


 
<section class="orders">

<h1 class="order-heading">placed orders</h1>

<div class="box-container">

<?php
   if($user_id == ''){
      echo '<p class="empty">please login to see your orders</p>';
   }else{
      $select_orders = $conn->prepare("SELECT * FROM `orders` WHERE user_id = ?");
      $select_orders->execute([$user_id]);
      if($select_orders->rowCount() > 0){
         while($fetch_orders = $select_orders->fetch(PDO::FETCH_ASSOC)){
?>
<div class="box">
   <p>placed on : <span><?= $fetch_orders['placed_on']; ?></span></p>
   <p>name : <span><?= $fetch_orders['name']; ?></span></p>
   <p>email : <span><?= $fetch_orders['email']; ?></span></p>
   <p>number : <span><?= $fetch_orders['number']; ?></span></p>
   <p>address : <span><?= $fetch_orders['address']; ?></span></p>
   <p>payment method : <span><?= $fetch_orders['method']; ?></span></p>
   <p>your orders : <span><?= $fetch_orders['total_products']; ?></span></p>
   <p>total price : <span>$<?= $fetch_orders['total_price']; ?>/-</span></p>
   <p> payment status : <span style="color:<?php if($fetch_orders['payment_status'] == 'pending'){ echo 'red'; }else{ echo 'green'; }; ?>"><?= $fetch_orders['payment_status']; ?></span> </p>
</div>
<?php
   }
   }else{
      echo '<p class="empty">no orders placed yet!</p>';
   }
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