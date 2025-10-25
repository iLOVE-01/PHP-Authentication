<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
        crossorigin="anonymous"></script>
</head>

<body>
    <div class="container-fluid py-lg-5 d-flex col-lg-8 col-11">
        <div class="mx-auto bg-primary col-lg-6 col-12 shadow p-4">
            <h4 class="text-white text-center text-decoration-underline">Welcome to the Employee Management System</h4>

            </h2>
            <p class="text-white fs-5 text-justify">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Cum, possimus odio! Repellendus architecto fugit assumenda recusandae sunt doloribus fuga, saepe beatae itaque reiciendis atque ipsa eaque quisquam ipsam quidem accusamus temporibus ex. At animi reprehenderit magnam impedit quo inventore magni. Incidunt in, voluptas expedita hic minima aliquid consequuntur a assumenda eaque dicta fugit vel delectus itaque. Recusandae commodi iusto ex magni placeat ullam temporibus mollitia officiis eveniet eaque assumenda voluptatem praesentium aspernatur, reprehenderit repudiandae, maxime optio quod animi repellendus natus officia eius. Impedit aut quia cupiditate rerum, atque, dolores officiis nesciunt ipsam quasi, ab sint. In repellendus earum voluptates officiis.
            </p>
        </div>
        <div class="mx-auto col-lg-6 col-12 shadow p-4">
            <h3 class="text-primary text-center">Employees Signup Page</h3>
            <form action="signupprocess.php" method="post">
                <div class="mb-3">
                    <label for="fullName" class="form-label">Full Name</label>
                    <input type="text" placeholder="Enter Full Name" class="form-control" id="fullName" name="fullName">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" placeholder="Enter Email" class="form-control" id="email" name="email">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" placeholder="Enter Password" class="form-control" id="password" name="password">
                </div>
                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" placeholder="Enter Address(optional)" class="form-control" id="address" name="address">
                </div>
                <div class="mb-3">
                    <label for="phoneNumber" class="form-label">Phone Number</label>
                    <input type="tel" placeholder="Enter Phone Number" class="form-control" id="phoneNumber" name="phoneNumber">
                </div>
                <input type="submit" name= 'submit' placeholder="submit" value="Employee Registration" class="btn btn-primary"></input>
            </form>
            <p class="mt-3">Already have an account? <a href="login.php">Login here</a></p>
            <div class="mt-3">
                <a href="signup.php" class="btn btn-secondary">Back to Home</a>
        <?php
        session_start();
        if (isset($_SESSION['msg'])) {
            echo '<div class="alert alert-danger mt-3">' . $_SESSION['msg'] . '</div>';
            unset($_SESSION['msg']);
        }
        ?>
        </div>
    </div>

</body>

</html>