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

    <section class="forget" id="forget">
        <h1 class="heading"><span>Reset</span> Password</h1>
        <div class="row">
            <form action="db.php" method="post" id="form2" onsubmit="validateForm()">
                <div class="inputBox">
                    <span class="fas fa-envelope"></span>
                    <input type="email" placeholder="Email" name="femail" id="femail">
                </div>

                <div class="inputBox">
                    <span class="fas fa-unlock-alt"></span>
                    <input type="password" placeholder="New Password" id="npass" name="npass"
                        title="Please Fill Out This Field">
                </div>
                <div class="error" id="npassError">Password is required</div>
                <div class="inputBox">
                    <span class="fas fa-lock"></span>
                    <input type="password" placeholder="Confirm Password" id="cpass" name="cpass"
                        title="Please Fill Out This Field">
                </div>

                <button type="submit" class="btn1" name="forget" id="forget">Reset Password</button>
                <div class="back">
                    <button><a href="login.php" id="back">Log In</a></button>
                </div>
            </form>
        </div>
    </section>

    <div class="msg" style="margin-left:24rem;">
        <p>
            <?php
            if (@$_GET["message"] != null) {
                echo @$_GET["message"];
            }
            ?>
        </p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script src="script.js"></script>
    <script src="script1.js"></script>
    <script>
        function validateForm() {
            var email = document.getElementById("femail").value;
            var npass = document.getElementById("npass").value;
            var cpass = document.getElementById("cpass").value;
            if (email.trim() === "") {
                alert("Email is required.");
                return false;
            }
            if (npass.trim() === "") {
                alert("Password is required");
                return false;
            }
            if (cpass.trim() === "") {
                alert("Password is required");
                return false;
            }
        }
    </script>

</body>

</html>