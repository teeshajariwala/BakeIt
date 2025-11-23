<!-- ?php
require_once 'connect.php';

// Check if the checkout action is triggered
if (isset($_POST['checkout']) && $_POST['checkout'] == 1) {
    // Clear the cart by deleting all items
    $sql_clear_cart = "DELETE FROM cart";
    if ($con->query($sql_clear_cart)) {
        // Cart cleared successfully, you can redirect or display a confirmation message here
        header('Location: home.php'); // Redirect to a success page
        exit();
    } else {
        // Error occurred while clearing the cart, handle accordingly
        echo "Error clearing the cart: " . $con->error;
    }
}
?> -->
<?php
require_once 'connect.php';

// Assuming you have a table named "cart" with a column "cart_id"
$sql_clear_cart = "DELETE FROM cart";
$result = $con->query($sql_clear_cart);

if ($result) {
    echo "Cart cleared successfully!";
} else {
    echo "Error clearing cart: " . $con->error;
}
?>
