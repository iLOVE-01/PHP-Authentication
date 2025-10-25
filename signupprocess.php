<?php
session_start();
require 'connect.php';
if (isset($_POST['submit'])) {
    $fullName = $_POST['fullName'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $address = $_POST['address'];
    $phoneNumber = $_POST['phoneNumber'];

    if (empty($_POST['email']) || empty($_POST['password']) || empty($_POST['fullName']) || empty($_POST['phoneNumber'])) {
        $_SESSION['msg'] = "All fields are required.";
        header("Location: signup.php");
        exit();
        // echo "All fields are required.";
    } else if (strlen($_POST['password']) < 4) {
        $_SESSION['msg'] = "Password must be at least 4 characters long.";
        header("Location: signup.php");
        exit();
        // echo "Password must be at least 4 characters long.";
    } else {
        $emailQuery = "SELECT * FROM `employees_table` WHERE email = '$email'";
        $emailCon = $connect->query($emailQuery);
        if ($emailCon->num_rows > 0) {
            $_SESSION['msg'] = "Email already exists.";
            header("Location: signup.php");
            exit();
            // echo "Email already exists.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $queries = "INSERT INTO `employees_table` (`email`, `fullName`, `password`, `address`, `phoneNumber`)
        VALUES ('$email', '$fullName', '$hashedPassword', '$address', '$phoneNumber')";
            $conn = $connect->query($queries);
            if ($conn) {
                header("Location: login.php");
                exit();

            } else {
                echo "failed to run";
            }
        }

    }

} else {
    header("Location: signup.php");
    exit();
}

?>