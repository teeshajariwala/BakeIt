<?php
require_once('connect.php'); // Include your database connection script

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve data from the signup form
    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["no"];
    $address = $_POST["add"];
    $password = $_POST["pass"];

    // Perform data validation here if needed

    // Insert data into the 'signup' table
    $query = "INSERT INTO signup (uname, email, phone, uaddress, upassword) VALUES (?, ?, ?, ?, ?)";
    
    // Assuming you're using prepared statements for security
    $stmt = $con->prepare($query);
    $stmt->bind_param("sssss", $name, $email, $phone, $address, $password);

    if ($stmt->execute()) {
        // Data insertion successful
        header("Location: success.php"); // Redirect to a success page
    } else {
        // Data insertion failed
        echo "Error: " . $stmt->error;
    }

    // Close the statement and database connection
    $stmt->close();
    $conn->close();
} else {
    // Handle cases where the form was not submitted properly
    echo "Invalid request.";
}
?>
