<?php

include 'includes/dbConnect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
}

include 'includes/insert_wishlist_cart.php';



if(isset($_POST['submit'])){

    $address = $_POST['flat'] .', '.$_POST['building'].', '.$_POST['area'].', '.$_POST['town'] .', '. $_POST['city'] .', '. $_POST['state'] .', '. $_POST['country'] .' - '. $_POST['pin_code'];

    $update_user_address = $conn->prepare("UPDATE `user` set address = ? WHERE id = ?");
    $update_user_address->execute([$address, $user_id]);
 
    $message[] = 'address saved!';
 
 }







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
  <title>Update User Address</title>
</head>

<body>

  <?php
  include "includes/Nav.php";
  
  ?>
   

   
<section class="form-container">

<form action="" method="post">
   <h3>your address</h3>
   <input type="text" class="box" placeholder="flat no." required maxlength="50" name="flat">
   <input type="text" class="box" placeholder="building no." required maxlength="50" name="building">
   <input type="text" class="box" placeholder="area name" required maxlength="50" name="area">
   <input type="text" class="box" placeholder="town name" required maxlength="50" name="town">
   <input type="text" class="box" placeholder="city name" required maxlength="50" name="city">
   <input type="text" class="box" placeholder="state name" required maxlength="50" name="state">
   <input type="text" class="box" placeholder="country name" required maxlength="50" name="country">
   <input type="number" class="box" placeholder="pin code" required max="999999" min="0" maxlength="6" name="pin_code">
   <input type="submit" value="save address" name="submit" class="form-btn">
</form>

</section>






<?php
  include "includes/Footer.php";
  ?>

<!-- Latest compiled JavaScript -->
<!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>-->
  <script src="JS/user_script.js"></script> 


</body>

</html>