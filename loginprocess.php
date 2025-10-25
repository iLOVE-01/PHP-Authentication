<?php
session_start();
require 'connect.php';
if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $query = "SELECT * FROM `employees_table` WHERE email = '$email'";
    $con = $connect->query($query);
    if ($con) {

        // Check if the email exists in the database
        if (empty($email) || empty($password)) {
            $_SESSION['msg'] = "All fields are required.";
            header("Location: login.php");
            exit();
        // If the email exists, verify the password
        } else if ($con->num_rows > 0) {
            $user = $con->fetch_assoc();
            $hashedPassword = $user['password'];
            $verifyPassword = password_verify($password, $hashedPassword);
            $employeeId = $user['employee_id'];

            if ($verifyPassword) {
                $_SESSION['employeeId'] = $employeeId;
                header("Location: dashboard.php");
                exit();
            } else {
                $_SESSION['msg'] = "Incorrect email or password.";
                header("Location: login.php");
                exit();
            }
        } else {
                $_SESSION['msg'] = "Incorrect email or password.";
            header("Location: login.php");
            exit();
        }
    } else {
        $_SESSION['msg'] = "Query failed to run.";
        header("Location: login.php");
        exit();
    }

} else {
        header("Location: signup.php");
        exit();

}

?>