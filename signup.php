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

    <section class="signup" id="signup">
        <h1 class="heading"><span>Sign</span> Up</h1>
        <div class="row">
            <form action="db.php" method="post" id="form1" onsubmit="return validateForm()">
                <div class="inputBox">
                    <span class="fas fa-user"></span>
                    <input type="text" placeholder="Name" name="user" id="user">
                </div>

                <div class="inputBox">
                    <span class="fas fa-envelope"></span>
                    <input type="email" placeholder="Email" name="email" id="email">
                </div>

                <div class="inputBox">
                    <span class="fas fa-phone"></span>
                    <input type="text" placeholder="Number" name="no" id="no">
                </div>

                <div class="inputBox">
                    <span class="fas fa-address-card"></span>
                    <input type="text" placeholder="Address" name="add" id="add">
                </div>

                <div class="inputBox">
                    <span class="fas fa-lock"></span>
                    <input type="password" placeholder="Password" name="pass" id="pass">
                </div>

                <div class="inputBox">
                    <span class="fas fa-lock"></span>
                    <input type="password" placeholder="Confirm Password" name="rpass" id="rpass">
                </div>
                <button type="submit" class="btn1" value="signup" id="signup" name="signup">Create Account</button>
                <div class="member">Already a member ? <a href="login.php"> Login</a></div>
            </form>
        </div>
    </section>
    <div class="msg">
        <p>
            <?php
            if (@$_GET["msg"] != null) {
                echo @$_GET["msg"];
            }
            ?>
        </p>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script src="script.js"></script>
    <script src="script1.js"></script>
    <script>
        
        function validateForm() {
            var name = document.getElementById("user").value;
            var email = document.getElementById("email").value;
            var number = document.getElementById("no").value;
            var address = document.getElementById("add").value;
            var password = document.getElementById("pass").value;
            var confirmPassword = document.getElementById("rpass").value;
            
            if (name.trim() === "") {
                alert("Name is required.");
                return false;
            }
            
            var emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;
            if (!emailPattern.test(email)) {
                alert("Invalid email format.");
                return false;
            }
            
            if (number.trim() === "") {
                alert("Number is required.");
                return false;
            }
          
            if (address.trim() === "") {
                alert("Address is required.");
                return false;
            }

            if(password.trim() === ""){
                alert("Password is required");
                return false;
            }

            if (confirmPassword !== password) {
                alert("Passwords do not match.");
                return false;
            }

            return true;
        }
    </script>

</body>

</html> 