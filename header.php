<?php
require_once 'connect.php';
$sql_cart = "SELECT * FROM cart";
$all_cart = $con->query($sql_cart);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cake Shop</title>
    <link rel="website icon" type="png" href="cake/icon.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
    <link rel="stylesheet" href="style.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
</head>

<body>
    <header class="header">
        <a href="" class="logo">
            <img src="cake/log.png">
        </a>
        <nav class="navbar" style="margin-left:1.5rem;">
            <a href="home.php">HOME</a>
            <a href="#about">ABOUT</a>
            <a href="#product">SHOP</a>
            <a href="#contact">CONTACT</a>
            <a href="#blog">BLOG</a>
            <!-- <a href="#">Review</a> -->
        </nav>
        <div class="icons" style="margin-left:-5rem;margin-right:5rem;">
            <div class="fas fa-search" id="search-btn" onclick="location.href='search.php'"></div>

            <div class="fas fa-shopping-cart" id="cart-btn" onclick="location.href='cart.php'"><span
                    style="font-size:0.7rem;">
                    <?php echo mysqli_num_rows($all_cart); ?>
                </span></div>
                <div class="fas fa-user" id="user-btn" onclick="location.href='profile.php'"></div>
            <div class="fas fa-bars" id="menu"></div>
        </div>

        <!--<div class="profile">
            <p class="name">abc</p>
            <a href="profile.html" class="btn">Profile</a>
            <a href="#" class="delete-btn">Logout</a>
            <p class="account">
                <a href="login.html">Login</a> or <a href="register.html">Register</a>
            </p>
            <h1 class="head">Login</h1>
            <form action="" method="post">
                    <div class="inputBox">
                        <span class="fas fa-user"></span>
                        <input type="text" placeholder="Name" required>
                    </div>
                    <div class="inputBox">
                        <span class="fas fa-envelope"></span>
                        <input type="email" placeholder="Email" required>
                    </div>
                    <div class="inputBox">
                        <span class="fas fa-phone"></span>
                        <input type="text" placeholder="Number" required>
                    </div>
                    <input type="submit" value="Contact Now" class="btn">
                </form>
            </div>

        </div>-->
    </header>
    <div class="progress-wrapper">
        <span class="progress-bar"></span>
    </div>

    <script src="script.js"></script>
    
</body>

</html>