<?php
require_once('connect.php');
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
    <link rel="stylesheet" href="login.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
</head>

<body>
    <section class="login" id="login">
        <h1 class="heading"><span>Log</span> In</h1>
        <div class="row">
            <form action="db.php" method="post" id="form" onsubmit="validateForm()">
                <div class="inputBox">
                    <span class="fas fa-user"></span>
                    <input type="text" placeholder="Username" id="username" name="username">
                </div>

                <div class="inputBox">
                    <span class="fas fa-lock"></span>
                    <input type="password" placeholder="Password" id="password" name="password">
                </div>

                <div class="pass">
                    <a href="forget.php" id="fpass">Forgot your password?</a>
                </div>
                <button type="submit" class="btn1" value="login" name="login">Log In</button>
                <div class="sign">
                    <button><a href="signup.php" id="sign">Sign up</a></button>
                </div>
            </form>

        </div>
    </section>

    <div class="msg" style="19rem;">
        <p>
            <?php
            if (@$_GET["msg"] != null) {
                echo @$_GET["msg"];
            }
            ?>
        </p>
    </div>


    <section class="footer">
        <div class="share">
            <a href="#" class="fab fa-facebook-f" title="Facebook"></a>
            <a href="#" class="fab fa-twitter" title="Twitter"></a>
            <a href="#" class="fab fa-instagram" title="Instagram"></a>
            <a href="#" class="fab fa-linkedin" title="LinkedIn"></a>
            <a href="#" class="fab fa-pinterest" title="Pinterest"></a>
        </div>
        <div class="links">
            <a href="home.php">Home</a>
            <a href="#about">About</a>
            <a href="#product">Shop</a>
            <a href="#contact">Contact</a>
            <a href="#blog">Blog</a>
            
        </div>
        <section class="footer-bottom">
            <small>© ABC Ltd. 2023 All rights reserved</small>
        </section>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script src="script.js"></script>
    <script src="script1.js"></script>
    <script>
       function validateForm() {
            var name = document.getElementById("username").value;
            var password = document.getElementById("password").value;
            if (name.trim() === "") {
                alert("Name is required.");
                return false;
            }
            if(password.trim() === ""){
                alert("Password is required");
                return false;
            }
        }
    </script>

</body>

</html>