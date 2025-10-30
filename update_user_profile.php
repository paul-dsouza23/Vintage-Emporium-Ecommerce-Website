<?php

include 'includes/dbConnect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   header('location:login_signup_forgot/login_signup.php');
}



if(isset($_POST['submit'])){


    $select_profile = $conn->prepare("SELECT * FROM `user` WHERE id = ?");
    $select_profile->execute([$user_id]);
    $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
 
 
    $name = $_POST['name'];
 
 
    $update_profile_name = $conn->prepare("UPDATE `user` SET name = ? WHERE id = ?");
    $update_profile_name->execute([$name, $user_id]);
    
 
    $email=$_POST['new_email'];
 
    $update_email=$conn->prepare("UPDATE `user` SET email = ? WHERE id = ?");
    $update_email->execute([$email, $user_id]);
 
    $empty_pass = 'da39a3ee5e6b4b0d3255bfef95601890afd80709';
 
    $prev_pass =  $fetch_profile['password']; 
 
    $old_pass = sha1($_POST['old_pass']);
   
    $new_pass = sha1($_POST['new_pass']);
 
    $confirm_pass = sha1($_POST['confirm_pass']);
  
    // if($update_profile_name OR $update_email){
    //    $message[]='Data updated successfullu!!';
    // }
    
    if($old_pass == $empty_pass){
       $message[] = 'please enter old password!';
    }elseif($old_pass != $prev_pass){
       $message[] = 'old password is  incorrect!';
    }elseif($new_pass != $confirm_pass){
       $message[] = 'confirm password and new password must match!';
    }else{
       if($new_pass != $empty_pass){
          $update_user_pass = $conn->prepare("UPDATE `user` SET password = ? WHERE id = ?");
          $update_user_pass->execute([$confirm_pass, $user_id]);
          $message[] = 'password updated successfully!';
       }else{
          $message[] = 'please enter a new password!';
       }
    }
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
  <title>Update User Profile</title>
</head>

<body>

  <?php
  include "includes/Nav.php";
  
  ?>


<section class="form-container">

   <form action="" method="post">
      <h3>update now</h3>
   
      <input type="text" name="name" required placeholder="enter your username"   class="box" value="<?= $fetch_profile["name"]; ?>">
      <input type="email" name="new_email" required placeholder="enter your email" maxlength="50"  class="box" oninput="this.value = this.value.replace(/\s/g, '')" value="<?= $fetch_profile["email"]; ?>">
      <input type="password" name="old_pass" placeholder="enter your old password" maxlength="20"  class="box" >
      <input type="password" name="new_pass" placeholder="enter your new password" maxlength="20"  class="box" >
      <input type="password" name="confirm_pass" placeholder="confirm your new password" maxlength="20"  class="box" >
      <input type="submit" value="update now" class="form-btn" name="submit">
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