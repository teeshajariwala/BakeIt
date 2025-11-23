<?php
require_once "connect.php";
if(isset($_POST["submit"])){
    $pname = $_POST["pname"];
    $price = $_POST["price"];
    $discount = $_POST["discount"];
    $upload_dir = "upload/";
    $product_image = $upload_dir.$_FILES["img"]["name"];
    $upload_dir.$_FILES["img"]["name"];
    $upload_file = $upload_dir.basename($_FILES["img"]["name"]);
    //used to detect img format
    $imageType = strtolower(pathinfo($upload_file,PATHINFO_EXTENSION));
    //used to detect size of img
    $check = $_FILES["img"]["size"];
    $upload_ok = 0;
    if($upload_ok == 1){
        echo '<script>alert("sorry")</script>';
    }else{
        if($pname != "" && $price !==""){
            move_uploaded_file($_FILES["img"]["tmp_name"],$upload_file);
            $sql = "INSERT INTO product(pname,price,discount,img)
            VALUES('$pname','$price','$discount','$product_image')";
            
            if($con->query($sql) === TRUE){
                echo "<script>alert('Success')</script>";
            }
        }
    }

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    include_once "img.php";
    ?>
    <section style="margin-top:1rem;">
        <form action="upload.php" method="post" enctype="multipart/form-data">
            <input type="text" name="pname" id="pname" placeholder="Name" required>
            <input type="number" name="price" id="price" placeholder="Price" required>
            <input type="number" name="discount" id="discount" placeholder="discount" required>
            <input type="file" name="img" id="img" required>
            <!--<button id="choose" onclick="upload();">Choose</button>-->
            <input type="submit" value="upload" name="submit">
        </form>
    </section>

    <script>
        var pname = document.getElementById("pname");
        var price = document.getElementById("price");
        var discount = document.getElementById("discount");
        var choose = document.getElementById("choose");
        var img = document.getElementById("img");

        function upload(){
            img.click();
        }

        img.addEventListner("change",function(){
            var file = this.files[0];
            if(pname.value == ""){
                pname/value = file.name;
            }
            choose.innerHTML = "You can change("+file.name+") picture";
        })
    </script>
</body>
</html>