<?php
session_start();
require 'connect.php';
if (isset($_POST['submit'])) {
    $fullName = $_POST['fullName'];
    $countryCode = $_POST['countryCode'];
    $phoneNumber = $_POST['phoneNumber'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $countryName = $_POST['countryName'];
    $notes = $_POST['notes'];

    if (empty($fullName) || empty($email) || empty($phoneNumber) || empty($address) || empty($countryCode) || empty($countryName)) {
        $_SESSION['msg'] = "All fields are required.";
        header("Location: contact.php");
        exit();
    }  else if (!preg_match('/^[a-zA-Z\s-]+$/', $fullName)) {
        $_SESSION['msg'] = "Full name can only contain letters, spaces, and hyphens.";
        header("Location: contact.php");
        exit();
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['msg'] = "Invalid email format.";
        header("Location: contact.php");
        exit();
    } else if (!preg_match('/^\+?[0-9]{1,3}-?[0-9]{7,15}$/', $phoneNumber)) {
        $_SESSION['msg'] = "Invalid phone number format.";
        header("Location: contact.php");
        exit();
    } else if (strlen($notes) > 500) {
        $_SESSION['msg'] = "Notes should not exceed 500 characters.";
        header("Location: contact.php");
        exit();
    } else if (strlen($phoneNumber) < 10 || strlen($phoneNumber) > 15) {
        $_SESSION['msg'] = "Phone number must be between 10 and 15 digits.";
        header("Location: contact.php");
        exit();
    } else if (strlen($countryCode) < 1 || strlen($countryCode) > 5) {
        $_SESSION['msg'] = "Country code must be between 1 and 5 characters.";
        header("Location: contact.php");
        exit();
    } else {
        $query = "INSERT INTO `contacts_table` (`fullName`, `country_code`, `phone_number`, `email`,   `address`, `country_name`, `note`)
        VALUES ('$fullName', '$countryCode', '$phoneNumber', '$email', '$address', '$countryName', '$notes')";
        $conn = $connect->query($query);
        if ($conn) {
            $_SESSION['err'] = "Contact created successfully.";
            header("Location: contact.php");
            exit();
        } else {
            $_SESSION['msg'] = "Failed to create contact. Error: " . $connect->error;
            header("Location: contact.php");
            exit();
        }
    }

} else if (isset($_POST['view'])) {
    header("Location: viewcontacts.php");
    exit();
} else {
    header("Location: contact.php");
    exit();
}


?>