<?php
include "../includes/dbConnect.php";

session_start();


if(isset($_POST['submit'])){

   $name = $_POST['name'];
   $email = $_POST['email'];
   $password = sha1($_POST['password']);
   $confirm_pass = sha1($_POST['confirmpassword']);
   

   $select_user = $conn->prepare("SELECT * FROM `admin` WHERE email = ?");
   $select_user->execute([$email]);
   $row = $select_user->fetch(PDO::FETCH_ASSOC);


   if($select_user->rowCount() > 0){
      $message[] = 'email already exists!';
   }else{
      if($password != $confirm_pass){
         $message[] = 'password and confirm password must match!';
      }else{
         $insert_user = $conn->prepare("INSERT INTO `admin`(name, email, password) VALUES(?,?,?)");
         $insert_user->execute([$name, $email, $confirm_pass]);
         $message[] = 'registered successfully, login now please!';
         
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
    <title>Admin Sign Up</title>
    <link rel="stylesheet" href="../login_signup_forgot/style.css">
    <link rel="stylesheet" href="../style/admin_style.css">
    <!-- Font awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css">

</head>
    <body>


    
<?php
if(isset($message)){
    foreach($message as $message){
        echo'
        <div class="message">
            <span>'.$message.'</span>
              <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
        </div>
        ';
    }
}
?>
        <div class="container">
            <form action="" method="post" class="sign_up">
                <h2>Admin Sign up</h2>
                <input type="text" name="name" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="email" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="password" name="confirmpassword" placeholder="Confirm Password" required>
               <button type="submit" value="Sign up" name="submit">Sign up</button>
               <div class="signup-section">
              <span>Already have an account?</span>
              <a href="admin_login.php" class="signup-link">Login</a>
            </div>
            </form>
        </div>
</body>
</html>