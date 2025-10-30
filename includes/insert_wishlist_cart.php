<?php
if(isset($_POST['add_to_wishlist'])){

   if($user_id == ''){
      header('location:login_signup_forgot/login_signup.php');
   }elseif(isset($_GET['pid'])){{
      
      
      
      $qty = $_POST['qty'];
    
// if(isset($_POST['add_to_wishlist'])){

//    if($user_id == ''){
//       header('location:../../The Vintage Emporium(XAMPcopy)/login_signup_forgot/login_signup.php');
//    }else{

      $pid=$_GET['pid'];
      $select_products = $conn->prepare("SELECT * FROM `products` WHERE id = ?"); 
     $select_products->execute([$pid]);
     if($select_products->rowCount() > 0){
      while($fetch_product = $select_products->fetch(PDO::FETCH_ASSOC)){
         $name = $fetch_product['name'];
         $price = $fetch_product['price'];
         $image = $fetch_product['img1'];
      }

      // $pid = $_POST['pid'];
      // $name = $_POST['name'];
      // $price = $_POST['price'];
      // $image = $_POST['image'];
 
      $check_wishlist_numbers = $conn->prepare("SELECT * FROM `wishlist` WHERE name = ? AND user_id = ?");
      $check_wishlist_numbers->execute([$name, $user_id]);

      $check_cart_numbers = $conn->prepare("SELECT * FROM `cart` WHERE name = ? AND user_id = ?");
      $check_cart_numbers->execute([$name, $user_id]);

      if($check_wishlist_numbers->rowCount() > 0){
         $message[] = 'already added to wishlist!';
      }elseif($check_cart_numbers->rowCount() > 0){
         $message[] = 'already added to cart!';
      }else{
       
         $insert_cart = $conn->prepare("INSERT INTO `wishlist`( pid, user_id, name, price, quantity, image) VALUES(?,?,?,?,?,?)");
         $insert_cart->execute([$pid, $user_id, $name, $price, $qty, $image]);
         $message[] = 'added to wishlist!';
         
      }
   }
   }
}
}





if(isset($_POST['add_to_cart'])){

      if($user_id == ''){
         header('location:login_signup_forgot/login_signup.php');
      }elseif(isset($_GET['pid'])){{
   
   

      
// if(isset($_POST['add_to_cart'])){

//    if($user_id == ''){
//       header('location:user_login.php');
//    }else{

      // $pid = $_POST['pid'];
      // $name = $_POST['name'];
      // $price = $_POST['price'];
      // $image = $_POST['image'];
      // $qty = $_POST['qty'];

      $qty = $_POST['qty'];
      

      // $qty='1';
      $pid=$_GET['pid'];
      $select_products = $conn->prepare("SELECT * FROM `products` WHERE id = ?"); 
     $select_products->execute([$pid]);
     if($select_products->rowCount() > 0){
      while($fetch_product = $select_products->fetch(PDO::FETCH_ASSOC)){
         $name = $fetch_product['name'];
         $price = $fetch_product['price'];
         $image = $fetch_product['img1'];
      }

      $check_cart_numbers = $conn->prepare("SELECT * FROM `cart` WHERE name = ? AND user_id = ?");
      $check_cart_numbers->execute([$name, $user_id]);

      if($check_cart_numbers->rowCount() > 0){
         $message[] = 'already added to cart!';
      }else{

         $check_wishlist_numbers = $conn->prepare("SELECT * FROM `wishlist` WHERE name = ? AND user_id = ?");
         $check_wishlist_numbers->execute([$name, $user_id]);

         if($check_wishlist_numbers->rowCount() > 0){
            $delete_wishlist = $conn->prepare("DELETE FROM `wishlist` WHERE name = ? AND user_id = ?");
            $delete_wishlist->execute([$name, $user_id]);
         }

         $insert_cart = $conn->prepare("INSERT INTO `cart`( pid, user_id, name, price, quantity, image) VALUES(?,?,?,?,?,?)");
         $insert_cart->execute([$pid, $user_id, $name, $price, $qty, $image]);
         $message[] = 'added to cart!';
         
      }

   }
}      
 }
}

?>