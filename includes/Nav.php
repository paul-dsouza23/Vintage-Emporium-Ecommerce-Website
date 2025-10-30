<!-- <header class="head">
<section id="Home">
    <div class="LOGO">
      <a href="index.html"><h1>LOGO</h1></a>
    </div>
    <div class="Bar">
      <i class="fa fa-bars"></i>
    </div>
    <div class="user-icon">
      <i class="fa-solid fa-user"></i>
      <div class="drop-content">
        <a href="login_signup_forgot/login_signup.html">Login</a>
        <a href="#">Log out</a>
      </div>
    </div>  
    <ul class="mainMenu">
      <li><a href="#Home">Home</a></li>
      <li><a href="products.html">Products</a></li>
      <li><a href="#about">About</a></li>
      <li><a href="contact.html" target="_blank">Contact</a></li>
      <div class="closeMenu">
        <i class="fa fa-times"></i>
      </div>
      <span class="social-icons">
        <i class="fab fa-facebook"></i>
        <i class="fab fa-instagram"></i>
        <i class="fab fa-twitter"></i>
        <i class="fab fa-github"></i>
      </span>
    </ul>
    <div class="Search">
      <form>
        <input id="Search-box" type="Search" placeholder="Search..." onkeyup="fil()">
        <button type="submit" id="submitIcon"><i class="fa-solid fa-magnifying-glass"></i></button>
      </form>
    </div>
    <div class="Cart">

      <i class="fa fa-shopping-cart" id="openCart"></i>
      <p class="Cart-count">0</p>

    </div>
  </section>
</header>

 -->










<!-- Headder-------------------------------------------- -->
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

<header class="head">
   <section id="Home">

   
      <a href="index.php" class="LOGO"><h1>LOGO</h1></a>
  
    
    <ul class="mainMenu">
      <li><a href="index.php">Home</a></li>
      <li><a href="products.php">Products</a></li>
      <li><a href="#about">About</a></li>
      <li><a href="contact.php" target="_blank">Contact</a></li>
      <div class="closeMenu">
        <i class="fa fa-times"></i>
      </div>
      <span class="social-icons">
        <i class="fab fa-facebook"></i>
        <i class="fab fa-instagram"></i>
        <i class="fab fa-twitter"></i>
        <i class="fab fa-github"></i>
      </span>
    </ul>

      <div class="icons">
         <?php
            $count_wishlist_items = $conn->prepare("SELECT * FROM `wishlist` WHERE user_id = ?");
            $count_wishlist_items->execute([$user_id]);
            $total_wishlist_counts = $count_wishlist_items->rowCount();

            $count_cart_items = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
            $count_cart_items->execute([$user_id]);
            $total_cart_counts = $count_cart_items->rowCount();
         ?>
         <!-- <div class="Bar"> -->
   
         <a href="search.php"><i class="fas fa-search"></i></a>
         <a href="wishlist.php"><i class="fas fa-heart"></i><span><sup>(<?= $total_wishlist_counts; ?>)</sup></span></a>
         <a href="cart.php"><i class="fas fa-shopping-cart"></i><span ><sup>(<?= $total_cart_counts; ?>)</sup></span></a>
         <p id="user-btn" class="fas fa-user"></p>
      <i class="fa fa-bars Bar"></i>

      </div>

      <div class="profile inactive">
         <?php          
            $select_profile = $conn->prepare("SELECT * FROM `user` WHERE id = ?");
            $select_profile->execute([$user_id]);
            if($select_profile->rowCount() > 0){
            $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
         ?>
         <p><?= $fetch_profile["name"]; ?></p>
         <a href="user_profile.php" class="btn">Profile</a>
       
         <a href="login_signup_forgot/logout.php" class="delete-btn" onclick="return confirm('logout from the website?');">Logout</a> 
         <?php
            }else{
         ?>
         <p>Welcome Guest!!!</p>
         <div class="flex-btn">
            <a href="login_signup_forgot/signup.php" class="btn">Sign up</a>
            <a href="login_signup_forgot/login_signup.php" class="option-btn">Login</a>
         </div>
         <?php
            }
         ?>      
         
         
      </div>

   </section>
</header>




   