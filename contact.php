<?php

include 'includes/dbConnect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
}

include 'includes/insert_wishlist_cart.php';



if(isset($_POST['send'])){

  $name = $_POST['name'];
  $email = $_POST['email'];
  $number = $_POST['number'];
  $msg = $_POST['message'];

  $select_message = $conn->prepare("SELECT * FROM `messages` WHERE name = ? AND email = ? AND number = ? AND message = ?");
  $select_message->execute([$name, $email, $number, $msg]);

  if($select_message->rowCount() > 0){
     $message[] = 'Message Sent Already!';
  }else{

     $insert_message = $conn->prepare("INSERT INTO `messages`(user_id, name, email, number, message) VALUES(?,?,?,?,?)");
     $insert_message->execute([$user_id, $name, $email, $number, $msg]);

     $message[] = ' Message Sent Successfully!';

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
  <title>Contact Us</title>
  
 
</head>

<body>

  <?php
  include "includes/Nav.php";
  
  ?>

  
       
  
  <!-- Contact Us -->
     <section class="contact-us">

       <div class="map">
         <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d242117.6810203699!2d73.72287973849843!3d18.524890420233984!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2bf2e67461101%3A0x828d43bf9d9ee343!2sPune%2C%20Maharashtra!5e0!3m2!1sen!2sin!4v1677222290041!5m2!1sen!2sin" width="1200" height="300" style="border:0;" allowfullscreen="" loading="lazy"  referrerpolicy="no-referrer-when-downgrade"></iframe>
         </div>
         <div class="container">
           <h2>Contact Us</h2>
           <p>Fill out the form below to get in touch with us.</p>
           
           <form action="" method="post">
          <form class="contact-form">
            <div class="form-group">
              <label for="name">Name</label>
              <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
              <label for="email">email</label>
              <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
              <label for="number">number</label>
              <input type="number" id="number" name="number" required>
            </div>
            <div class="form-group">
              <label for="message">Message</label>
              <textarea id="message" name="message" rows="5" required></textarea>
            </div>
           <button type="submit" class="contact-btn" name="send">Send Message</button>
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