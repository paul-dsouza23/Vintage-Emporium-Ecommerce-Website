<?php

include '../includes/dbConnect.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:admin_login.php');
}

if(isset($_POST['submit'])){


   $select_profile = $conn->prepare("SELECT * FROM `admin` WHERE id = ?");
   $select_profile->execute([$admin_id]);
   $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);


   $name = $_POST['name'];


   $update_profile_name = $conn->prepare("UPDATE `admin` SET name = ? WHERE id = ?");
   $update_profile_name->execute([$name, $admin_id]);
   

   $email=$_POST['new_email'];

   $update_email=$conn->prepare("UPDATE `admin` SET email = ? WHERE id = ?");
   $update_email->execute([$email, $admin_id]);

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
         $update_admin_pass = $conn->prepare("UPDATE `admin` SET password = ? WHERE id = ?");
         $update_admin_pass->execute([$confirm_pass, $admin_id]);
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
   <title>update profile</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <link rel="stylesheet" href="../style/admin_style.css">

</head>
<body>

<?php 
include '../includes/admin_header.php';
  
 ?>

<section class="form-container">

   <form action="" method="post">
      <h1>Update Profile</h1>
      <input type="text" name="name" value="<?= $fetch_profile['name']; ?>" required placeholder="enter your new username" maxlength="20"  class="box"> <!-- oninput="this.value = this.value.replace(/\s/g, '')"> -->
      <input type="email" name="new_email" value="<?= $fetch_profile['email']; ?>"placeholder="enter new email"  class="box" >
      <input type="password" name="old_pass" placeholder="enter old password" maxlength="20"  class="box" >
      <input type="password" name="new_pass" placeholder="enter new password" maxlength="20"  class="box" >
      <input type="password" name="confirm_pass" placeholder="confirm new password" maxlength="20"  class="box" >
      <input type="submit" value="update now" class="btn" name="submit">
   </form>

</section>



<script src="../JS/admin_script.js"></script>
   
</body>
</html>