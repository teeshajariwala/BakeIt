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
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
</head>

<body>
    <?php
    include 'header.php';
    ?>

    <section class="search-form">
        <form action="" method="post">
            <div class="input-box">
                <input type="search" class="search-box" id="search-box" placeholder="Search..." name="str" required>
                <input type="submit" value="Search" name="submit" class="btn1">

            </div>
        </form>
    </section>
    <div class="product">
        <?php
        if (isset($_POST['submit'])) {
            $str = mysqli_real_escape_string($con, $_POST['str']);
            $sql = "SELECT * FROM product where pname like '%$str%'";
            $all_product = $con->query($sql);
            if (mysqli_num_rows($all_product) > 0) {
                while ($row = mysqli_fetch_assoc($all_product)) {
                    ?>

                    <div class="box-container">
                        <form action="home.php" method="post" class="box">
                            <div class="image">
                                <img src="<?php echo $row["img"]; ?>" alt="">
                            </div>
                            <div class="content">
                                <h3>
                                    <?php echo $row["pname"]; ?>
                                </h3>
                                <div class="price">Rs
                                    <?php echo $row["price"]; ?><span>Rs
                                        <?php echo $row["discount"]; ?>
                                    </span>
                                </div>
                                <div class="ordernow">
                                    <a class="orderbtn" data-id="<?php echo $row["product_id"]; ?>">Add To Cart</a>

                                </div>
                            </div>
                        </form>
                    </div>

                    <?php
                }
            }else {
                ?>
                <div class="else">
                <p>No data found</p>
                </div>
                <?php
            }
        }
        ?>

    </div>

    <section class="footer">
        <div class="share" style="margin-top: 2rem;">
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
            <!-- <a href="#">Review</a> -->
        </div>
        <section class="footer-bottom">
            <small>© ABC Ltd. 2023 All rights reserved</small>
        </section>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script src="script.js"></script>
    <script src="script1.js"></script>

</body>

</html>