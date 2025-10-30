<?php
include "../includes/dbConnect.php";

session_start();
if(isset($_POST['submit'])){

  $email = $_POST['email'];
  $password = sha1($_POST['password']);

  $select_admin = $conn->prepare("SELECT * FROM `admin` WHERE email = ? AND password = ?");
  $select_admin->execute([$email, $password]);
  $row = $select_admin->fetch(PDO::FETCH_ASSOC);
  if($select_admin->rowCount() > 0){
    
     $_SESSION['admin_id'] = $row['id'];
     header("location:dashboard.php");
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
    <title>Admin Login</title>
       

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

<!-- Admin login form  -->
<div class="container">
          <form  action="" method="post" class="login-form">
            <h1>Admin Login</h1>
            <label for="email">email</label>
            <input type="email" id="email" name="email" placeholder="Enter email" required>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter Password" required>
            <div class="checkbox-section">
              <label for="remember-me">Remember me</label>
              <input type="checkbox" id="remember-me" name="remember-me">
              <a href="../login_signup_forgot/forgot-password.php" class="forgot-password">Forgot Password?</a>
            </div>
            <button type="submit" class="login-btn" name="submit">Login</button>
            <div class="signup-section">
              <span>Don't have an account?</span>
              <a href="admin_signup.php" class="signup-link">Sign up</a>
            </div>
          </form>
        </div>

    
</body>
</html>