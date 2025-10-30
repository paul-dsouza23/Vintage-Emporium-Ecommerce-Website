<?php
include "../includes/dbConnect.php";

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};


if(isset($_POST['submit'])){

  $email = $_POST['email'];
  $password = sha1($_POST['password']);

  $select_user = $conn->prepare("SELECT * FROM `user` WHERE email = ? AND password = ?");
  $select_user->execute([$email, $password]);
  $row = $select_user->fetch(PDO::FETCH_ASSOC);

  if($select_user->rowCount() > 0){
   // echo $row['id'], $_SESSION['user_id'];
     $_SESSION['user_id'] = $row['id'];
     header("location:../index.php");
     //$message[] = 'Successful';
  }else{
     $message[] = 'incorrect username or password!';
  }

}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
   <link rel="stylesheet" href="Style.css">
  
  <!-- Font awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css">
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
          <form  action="" method="post" class="login-form">
            <h1>Login</h1>
            <label for="email">email</label>
            <input type="email" id="email" name="email" placeholder="Enter email" required>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter Password" required>
            <div class="checkbox-section">
              <label for="remember-me">Remember me</label>
              <input type="checkbox" id="remember-me" name="remember-me">
              <a href="forgot-password.php" class="forgot-password">Forgot Password?</a>
            </div>
            <button type="submit" class="login-btn" name="submit">Login</button>
            <div class="signup-section">
              <span>Don't have an account?</span>
              <a href="signup.php" class="signup-link">Sign up</a>
            </div>
          </form>
        </div>
</body>
</html>