<?php
session_start();
require 'connect.php';
if (!isset($_SESSION['employeeId'])) {
    header('Location: login.php');
    exit;
}


$employeeId = $_SESSION['employeeId'];

$query = "SELECT * FROM `employees_table` WHERE employee_id = '$employeeId'";
$con = $connect->query($query);
$user = $con->fetch_assoc();
$fullName = $user['fullname']; // Default to 'Guest' if fullName is not set

$query = "SELECT profile_picture FROM employees_table WHERE employee_id = '$employeeId'";
$result = $connect->query($query);
$profilePic = $result->fetch_assoc()['profile_picture'];

if (!$profilePic || !file_exists('folder/' . $profilePic)) {
    $imagePath = 'images/default_profile.png';
} else {
    $imagePath = 'folder/' . $profilePic;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="dashboard.css">
</head>

<body>
    <nav class="navbar bg-body-info">
        <div class="container-fluid">
            <a class="navbar-brand text-white">Employee Dashboard</a>
            <a href="note.php" class="text-white">Notes</a>
            <div class="flex-end" style="width: 100px; height: 100px;">
                <a href="picture.php"><img src="<?php echo $imagePath; ?>" class="profile-pic"
                        alt="employee profile picture"> </a>
            </div>

        </div>
    </nav>
    <div class="container mt-5">
        <h2 class="text-center">Welcome, <?php echo $fullName; ?>!</h2>
    </div>

</body>
</html>