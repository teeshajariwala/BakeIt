<?php
require_once 'connect.php';


$sql_cart = "SELECT * FROM cart";
$all_cart = $con->query($sql_cart);
$total = 0;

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
    <link rel="stylesheet" href="cart.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
</head>

<body>
    <?php
    require_once "header.php";
    ?>
    <main>
        <h1>
            <?php echo mysqli_num_rows($all_cart); ?> Items In Cart
        </h1>
        <hr>
        <?php
        while ($row_cart = mysqli_fetch_array($all_cart)) {
            $sql = "SELECT * FROM product WHERE product_id=" . $row_cart["product_id"];
            $all_product = $con->query($sql);
            while ($row = mysqli_fetch_assoc($all_product)) {
                ?>
                <div class="card">
                    <div class="images">
                        <img src="<?php echo $row["img"]; ?>" alt="">
                    </div>
                    <div class="caption">
                        <p class="pname">
                            <?php echo $row["pname"]; ?>
                        </p>
                        <p class="price"><b>Rs
                                <?php echo $row["price"]; ?>
                            </b></p>
                        <p class="discount"><b><del>Rs
                                    <?php echo $row["discount"]; ?>
                                </del></b></p>
                        <button class="remove" data-id="<?php echo $row["product_id"]; ?>">Remove</button>
                    </div>
                </div>
                <?php
                $total = $total + $row['price'];
            }
        }
        ?>
        <div>
            <form action="checkout.php" method="post" class="checkout" onsubmit="showConfirmation(event)">
                

                    <h4>Total price : Rs
                        <?php echo number_format($total, 2); ?>
                    </h4>
                    <input type="hidden" name="checkout" value="1">
                    <button type="submit" class="check">Checkout</button>
                </form>
        </div>
        <div id="confirmationModal" class="modal">
            <div class="modal-content">
                <p>Your order has been placed! &#128640;</p>
                <button onclick="closeConfirmationModal()"><span>&times</span></button>
            </div>
        </div>

    </main>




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
            <!-- <a href="#">Review</a> -->
        </div>
        <section class="footer-bottom">
            <small>© ABC Ltd. 2023 All rights reserved</small>
        </section>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="script.js"></script>
    <script src="script1.js"></script>
    <!-- <script>
        function showConfirmation(event) {
            event.preventDefault();
            document.getElementById('confirmationModal').style.display = 'block';

            // Make an AJAX request to clear the cart
            $.ajax({
                type: 'POST',
                url: 'checkout.php',
                success: function (response) {
                    console.log(response);
                },
                error: function (error) {
                    console.error(error);
                }
            });
        }

        function closeConfirmationModal() {
            document.getElementById('confirmationModal').style.display = 'none';

            // Redirect to the home page
            window.location.href = 'home.php';
        }

    </script> -->
    <script>
        function showConfirmation(event) {
            event.preventDefault();

            // Check if the cart is empty
            if (<?php echo mysqli_num_rows($all_cart); ?> === 0) {
                // Cart is empty, redirect to the home page
                alert("Cart is Empty");
            } else {
                // Cart is not empty, show the confirmation modal
                document.getElementById('confirmationModal').style.display = 'block';

                
                $.ajax({
                    type: 'POST',
                    url: 'checkout.php',
                    success: function (response) {
                        console.log(response);
                    },
                    error: function (error) {
                        console.error(error);
                    }
                });
            }
        }

        function closeConfirmationModal() {
            document.getElementById('confirmationModal').style.display = 'none';

            // Redirect to the home page
            window.location.href = 'home.php';
        }
    </script>


</body>

</html>