<!--?php
require_once ('connect.php');
//include ('search.php');

?-->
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

    <?php
    include 'header.php';
    ?>

    <section class="home" id="home">
        <div class="hcontent">
            <h3>Delicious Cakes</h3>
            <p>Where Dreams Become Desserts</p>
            <a href="#product" class="btn">Shop Now</a>
        </div>
    </section>

    <section class="about" id="about">
        <h1 class="heading">
            <span>About</span> Us
        </h1>
        <div class="row">
            <div class="image">
                <img src="cake/about.jpeg" alt="">
            </div>
            <div class="content">

                <h6>Welcome to Bake It, where sweet dreams come true! We are passionate about creating delicious
                    and beautifully crafted cakes for all occasions.</h6>
                <h6>Our journey began with a love for baking and an unwavering commitment to quality. Each cake we make
                    is a work of art, using only the finest ingredients and creative designs to delight your taste buds
                    and captivate your senses.</h6>
                <h6>Our dedicated team of bakers and cake decorators pour their heart and soul into every creation,
                    ensuring that every cake we make is a masterpiece. We are grateful for the opportunity to be part of
                    your celebrations and look forward to creating sweet memories with you.</h6>
                <a class="btn">Learn More</a>
            </div>
        </div>
    </section>

    <?php
    require_once "products.php";
    ?>

    <section class="contact" id="contact">
        <h1 class="heading"><span>Contact</span> Us</h1>
        <div class="row">
            <iframe class="map"
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15076.897779634186!2d72.83042474907167!3d19.14165021322098!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7b63aceef0c69%3A0x2aa80cf2287dfa3b!2sJogeshwari%20West%2C%20Mumbai%2C%20Maharashtra%20400047!5e0!3m2!1sen!2sin!4v1690708958685!5m2!1sen!2sin"
                width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
            <form action="" method="post" onsubmit="return handleSubmit()">
                <h3>Get In Touch</h3>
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
                <div id="success-message" class="message" style="color:#fff; margin-top:-1rem; display:none;">Message
                    Sent!</div>
                <input type="submit" value="Contact Now" class="btn" id="cbtn">

            </form>
        </div>
    </section>

    <section class="blog" id="blog">
        <h1 class="heading">Our <span>Blogs</span></h1>
        <div class="swiper blog-row">
            <div class="swiper-wrapper">
                <div class="swiper-slide box">
                    <div class="img">
                        <img src="cake/blog1.jpg" alt="">
                    </div>
                    <div class="blog-content">
                        <h3>Things you should know about cakes</h3>
                        <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Assumenda earum praesentium at!
                            Amet dolore voluptatum ut perspiciatis ipsum.
                        </p>
                        <div class="ordernow">
                            <a class="orderbtn">Read More</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide box">
                    <div class="img">
                        <img src="cake/blog3.jpg" alt="">
                    </div>
                    <div class="blog-content">
                        <h3>Moist And Fudgy Chocolate Cake Receipe</h3>
                        <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Assumenda earum praesentium at!
                            Amet dolore voluptatum ut perspiciatis ipsum.
                        </p>
                        <div class="ordernow">
                            <a class="orderbtn">Read More</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide box">
                    <div class="img">
                        <img src="cake/blog2.jpg" alt="">
                    </div>
                    <div class="blog-content">
                        <h3>Perfect Buttercream Frosting Receipe</h3>
                        <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Assumenda earum praesentium at!
                            Amet dolore voluptatum ut perspiciatis ipsum.
                        </p>
                        <div class="ordernow">
                            <a class="orderbtn">Read More</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide box">
                    <div class="img">
                        <img src="cake/blog5.jpeg" alt="">
                    </div>
                    <div class="blog-content">
                        <h3>35 Foolproof Tips To Bake Perfect Cakes Every Single Time</h3>
                        <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Assumenda earum praesentium at!
                            Amet dolore voluptatum ut perspiciatis ipsum.
                        </p>
                        <div class="ordernow">
                            <a class="orderbtn">Read More</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </section>

    <!-- <section class="reviews" id="reviews">
        <h1 class="heading"><span>Customer </span>Reviews</h1>
        <div class="review">
            <div class="reviewer">
                <img src="cake/rev4.jpg" alt="Customer 1">
                <h4>Jennie</h4>
            </div>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam a libero in turpis fermentum tincidunt ut
                eu dolor.</p>
        </div>
        <div class="review">
            <div class="reviewer">
                <img src="cake/rev3.jpg" alt="Customer 2">
                <h4>Jay</h4>
            </div>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam a libero in turpis fermentum tincidunt ut
                eu dolor.</p>
        </div>
        Add more reviews as needed
    </section> -->


    <section class="footer">
        <div class="share" style="cursor:pointer;">
            <a class="fab fa-facebook-f" title="Facebook"></a>
            <a class="fab fa-twitter" title="Twitter"></a>
            <a class="fab fa-instagram" title="Instagram"></a>
            <a class="fab fa-linkedin" title="LinkedIn"></a>
            <a class="fab fa-pinterest" title="Pinterest"></a>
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
    <script src="script1.js"></script>
    <script>
        function handleSubmit() {
            event.preventDefault();
            var successMessage = document.getElementById("success-message");
            successMessage.style.display = "block";
            return false;
        }
    </script>


</body>

</html>