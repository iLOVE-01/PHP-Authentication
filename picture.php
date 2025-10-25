<?php
session_start();
require 'connect.php';
if (isset($_POST['submit'])) {
    $employeeId = $_SESSION['employeeId']; // Assuming employeeId is stored in session

    // print_r($_FILES);
    $name = $_FILES['picture']['name'];
    $temp = $_FILES['picture']['tmp_name'];
    $newName = time() . '_' . $name;


    $move = move_uploaded_file($temp, 'folder/' . $newName);

    
    if ($move) {
        $update = "UPDATE employees_table SET profile_picture = '$newName' WHERE employee_id = '$employeeId'";
        $con = $connect->query($update);
        if ($con) {
            header('Location: dashboard.php');
            exit();

        } else {
            echo 'failed';
        }
    } else {
        echo 'error uploading picture';
    }
}

$defaultPic = 'images/default_profile.png'; // Path to your default image
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
        crossorigin="anonymous"></script>
</head>

<body>
    <div class="container">
        <div class="col-7 mx-auto shadow p-4">
            <h3 class="text-primary text-center">Upload Profile Picture</h3>

            <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post" enctype="multipart/form-data">
                <input type="file" name="picture" class="form-control my-2">
                <input type="submit" name="submit" value="Upload Profile Picture" class="btn btn-outline-success">
            </form>
        </div>
    </div>
</body>

</html>