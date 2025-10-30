<header class="header">
 <section class="flex">
    <!-- <div class="container-head"> -->
     <!-- <div class="flex"> -->
        <a href="dashboard.php" class="logo">ADMIN PANEL</a>
        <nav class="navbar active">
           <a href="dashboard.php">Home</a>
           <a href="add_products.php">Products</a>
           <a href="placed_orders.php">Order</a>
           <a href="admin_accounts.php">Admin Accounts</a>
           <a href="user_accounts.php">User Accounts</a>
           <a href="messages.php">Messages</a>
        </nav>
     <div class="icon">
        <div id="menu-btn" class="fas fa-bars"></div>
        <div id="user-btn" class="fas fa-user"></div>
     </div>
    
      <div class="profile inactive">
      <?php
            $select_profile = $conn->prepare("SELECT * FROM `admin` WHERE id = ?");
            $select_profile->execute([$admin_id]);
            $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
         ?>
         <p><?= $fetch_profile['name']; ?></p>
         <a href="update_admin_profile.php" class="btn">update profile</a>
         <!-- <div class="flex-btn">
            <a href="admin_signup.php" class="option-btn">register</a>
            <a href="admin_login.php" class="option-btn">login</a>
         </div> -->
         <a href="admin_logout.php" class="delete-btn" onclick="return confirm('logout from the website?');">logout</a> 
      </div>
    <!-- </div> -->
<!-- </div> -->

</section>
</header>
<?php
   if(isset($message)){
      foreach($message as $message){
         echo '
         <div class="message">
            <span>'.$message.'</span>
            <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
         </div>
         ';
      }
   }
?>




