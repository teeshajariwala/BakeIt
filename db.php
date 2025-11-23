<?php
require_once 'connect.php';

@$username = $_POST["username"];
@$password = $_POST["password"];
@$name = $_POST["user"];
@$email = $_POST["email"];
@$no = $_POST["no"];
@$add = $_POST["add"];
@$pass = $_POST["pass"];
@$rpass = $_POST["rpass"];
@$femail = $_POST["femail"];
@$npass = $_POST["npass"];
@$cpass = $_POST["cpass"];

if (isset($_POST["login"])) {
    $sql = "SELECT * FROM signup WHERE uname = '$username' AND upassword = '$password'";
    $result = $con->query($sql);
    if (mysqli_num_rows($result) > 0) {
        session_start();
        while ($row = mysqli_fetch_array($result)) {
            $_SESSION["uname"] = $row['uname'];
            $_SESSION['id'] = $row['id'];
        }
        header("location:home.php");
        
    } else {
        echo  "<script> alert('Please register first')</script>";
    }
    
}


if (isset($_POST["signup"])) {
    if ($pass === $rpass) {
        $stmt = $con->prepare("INSERT INTO signup (uname, email, phone, uaddress, upassword) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiss", $name, $email, $no, $add, $pass);

        if ($stmt->execute()) {
            $msg = "You are registered";
        } else {
            $msg = "Not registered";
        }
        $stmt->close();
    } else {
        $msg = "Your password does not match";
    }
    header('Location:signup.php?msg=' . $msg);
}

if (isset($_POST["forget"])) {

    $sql = "SELECT * FROM signup WHERE email = '$femail'";
    $result = $con->query($sql);

    if ($result->num_rows > 0) {
        if ($npass === $cpass) {
            $query = "UPDATE signup SET upassword = '$npass' WHERE email = '$femail'";
            $result = $con->query($query);
            $message = "Password Updated Successfully";
        } else {
            $message = "Your password does not match";
        }
    } else {
        $message = "Incorrect email address";
    }

    header('Location: forget.php?message=' . $message);
}

?>