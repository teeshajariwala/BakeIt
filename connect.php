<?php

$con = mysqli_connect('localhost','root','','cstore');

//Add to cart

if(isset($_GET["id"])){
    $product_id = $_GET["id"];
    $sql = "SELECT * FROM cart WHERE product_id = $product_id";
    $result = $con->query($sql);
    $total_cart = "SELECT * FROM cart";
    $total_cart_result = $con->query($total_cart);
    $cart_num = mysqli_num_rows($total_cart_result);

    if(mysqli_num_rows($result)>0){
        $in_cart = "Already In Cart";
        echo json_encode(["num_cart"=>$cart_num,"in_cart"=>$in_cart]);
    }else{
        $insert = "INSERT INTO cart(product_id) VALUES($product_id)";
        if($con->query($insert) === TRUE){
            $in_cart = "Added To Cart";
            echo json_encode(["num_cart"=>$cart_num,"in_cart"=>$in_cart]);
        }else{
            echo "<script>alert(It cannot be inserted)</script>";
        }
    }
}

//Remove from cart

if(isset($_GET["cart_id"])){
    $product_id = $_GET["cart_id"];
    $sql = "DELETE FROM cart WHERE product_id=".$product_id;

    if($con->query($sql) === TRUE){
        echo "Removed";
    }
}
?>