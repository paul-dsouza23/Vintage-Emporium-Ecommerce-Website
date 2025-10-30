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
  <title>User Profile</title>
</head>

<body>

  <?php
  include "includes/Nav.php";
  
  ?>
 

 <section class="user-details">
     <div class="user">
    <i class="fas fa-user usr"></i>
   <?php          
            $select_profile = $conn->prepare("SELECT * FROM `user` WHERE id = ?");
            $select_profile->execute([$user_id]);
            if($select_profile->rowCount() > 0){
            $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
         ?>
   <p><i class="fas fa-user"></i><span><span><?= $fetch_profile['name']; ?></span></span></p>
   <p><i class="fas fa-phone"></i><span><?= $fetch_profile['number']; ?></span></p>
   <p><i class="fas fa-envelope"></i><span><?= $fetch_profile['email']; ?></span></p>
   <a href="update_user_profile.php" class="btn">update info</a>
   <a href="update_user_address.php" class="btn">update address</a>
   <a href="user_orders.php" class="btn">My Orders</a>
</div>
<?php
            }
         ?>
</section>








 <?php
  include "includes/Footer.php";
  ?>

<!-- Latest compiled JavaScript -->
<!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>-->
  <script src="JS/user_script.js"></script> 


</body>

</html>