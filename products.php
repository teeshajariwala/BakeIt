<?php
require_once 'connect.php';
$sql1 = "SELECT * FROM product where product_id between 1 AND 3";
$sql2 = "SELECT * FROM product where product_id between 4 AND 6";
$sql3 = "SELECT * FROM product where product_id between 7 AND 9";
$all_product = $con->query($sql1);
$all_product1 = $con->query($sql2);
$all_product2 = $con->query($sql3);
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
    <link rel="stylesheet" href="style1.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
</head>

<body>
    <section class="product" id="product">
        <h1 class="heading">Our
            <span>Cakes</span>
        </h1>
        <?php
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
        ?>
        <button class="btn2" id="btn2">Show More</button>

        <div class="extra">
            <?php
            while ($row = mysqli_fetch_assoc($all_product1)) {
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
            ?>
            <button class="btn3" id="btn3">Show More</button>

            <div class="extra1">
                <?php
                while ($row = mysqli_fetch_assoc($all_product2)) {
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
                                    <a class="orderbtn" data-id="<?php echo $row["product_id"];?>">Add To Cart</a>
                                </div>
                            </div>
                        </form>
                    </div>
                    <?php
                }
                ?>
                <button class="btn4" id="btn4">Show Less</button>


    </section>

    <script src="script.js"></script>
</body>

</html>