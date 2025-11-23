<?php
require_once "connect.php";
session_start();
if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header("Location: login.php"); // Replace 'login.php' with your actual login page URL
    exit();
}


// If the user is logged in, you can fetch user data from a database or another source
$id = $_SESSION['id'];

// Fetch user data, for example, from a database
// Replace this with your database query
$query = "SELECT * FROM signup WHERE id = '$id'";
$result = mysqli_query($con, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $user_data = mysqli_fetch_assoc($result);
} else {
    // Handle the case where user data couldn't be retrieved
}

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
    <link rel="stylesheet" href="profile.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
</head>
<style>/* profile.css */

body {
    font-family: Arial, sans-serif;
    background-color: #f2f2f2;
    margin: 0;
    padding: 0;
}
.info{
    margin-top: 50px;
}
.profile-container {
    max-width: 600px;
    margin: 0 auto;
    background-color: #fff;
    padding: 30px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    border-radius: 10px;
    text-align: center;
    height: auto; /* Adjust the height as needed */
}

.profile-header {
    margin-bottom: 20px;
}

.fa-user-circle {
    color: #3498db;
}

h2 {
    margin: 10px 0;
    color: #333;
}

.profile-info {
    text-align: center;
    padding-left: 20px;
}

.profile-info p {
    margin: 10px 0;
    color: #555;
}

button.logout {
    background-color: #e74c3c;
    color: #fff;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    cursor: pointer;
}

button.logout:hover {
    background-color: #c0392b;
}

@media screen and (max-width: 768px) {
    .profile-container {
        padding: 10px;
    }

    .profile-info {
        padding-left: 0;
    }
}
</style>
<body>
    <?php include_once 'header.php'; ?>
    <div class="info">
    <div class="profile-container">
        <div class="profile-header">
            <i class="fa fa-user-circle fa-5x"></i>
            <h2><?php echo $user_data["uname"]; ?></h2>
        </div>
        <div class="profile-info">
            <p><strong>Email:</strong> <?php echo $user_data["email"]; ?></p>
            <p><strong>Address:</strong> <?php echo $user_data["uaddrress"]; ?></p>
            <p><strong>Phone Number:</strong> <?php echo $user_data["phone"]; ?></p>
        </div>
        <form method="POST">
            <button class="logout" name="logout">Logout</button>
        </form>
    </div>
    </div>


      <!-- footer -->
  <footer class="footer  ">
    <div class="container text-center">
      <div class="row">
        <div class="col-md-4">
          <h5>Quick Links</h5>
          <ul class="list-unstyled">
            <li><a href="#">Home</a></li>
            <li><a href="#about">About Us</a></li>
            <li><a href="#shop1">Shop</a></li>
            <li><a href="#contect">Contact Us</a></li>
            <li><a href="#gallery">Gallery</a></li>
          </ul>
        </div>
        <div class="col-md-4">
          <h5 class="">Contact Information</h5>
          <p class="footer-size">123 Main Street, City</p>
          <p>Email: info@example.com</p>
          <p>Phone: +1 (123) 456-7890</p>
        </div>
        <div class="col-md-4">
          <h5>Follow Us</h5>
          <ul class="list-inline">
            <li class="list-inline-item"><a href="#"><i class="bi bi-facebook"></i></a></li>
            <li class="list-inline-item"><a href="#"><i class="bi bi-twitter"></i></a></li>
            <li class="list-inline-item"><a href="#"><i class="bi bi-instagram"></i></a></li>
          </ul>
        </div>
      </div>
    </div>
  </footer>
</body>
</html>