<?php


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
        crossorigin="anonymous"></script>
</head>

<body>
    <div class="container-fluid py-lg-5">
        <div class="mx-auto col-lg-7 col-10 shadow p-4">
            <h3 class="text-primary text-center">Employees Login Page</h3>
            <form action="loginprocess.php" method="post">
                <input type="text" placeholder="Enter Email" class="form-control my-2" id="email" name="email">
                <input type="password" placeholder="Enter Password" class="form-control my-2 " id="password"
                    name="password">
                <input type="submit" name='submit' placeholder="submit" value="Login"
                    class="btn btn-primary my-2"></input>
                <p>Don't have an account? <a href="signup.php">Sign up here</a></p>
                
                <?php 
                session_start();
                if (isset($_SESSION['msg'])) {
                    echo '<div class="alert alert-danger mt-3">' . $_SESSION['msg'] . '</div>';
                    unset($_SESSION['msg']);
                }
                ?>
            </form>
        </div>
    </div>
</body>

</html>