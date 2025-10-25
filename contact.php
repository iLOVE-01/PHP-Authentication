<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
        crossorigin="anonymous"></script>
</head>

<body>
    <div class="container-fluid py-lg-5">
        <div class="mx-auto col-lg-7 col-10 shadow p-4">
            <h3 class="text-primary text-center">Contact details collection</h3>
            <form action="contactprocess.php" method="post">
                <input type="text" placeholder="Enter Full Name" class="form-control my-2 " id="fullName"
                    name="fullName">
                <input type="text" placeholder="Enter Country Code" class="form-control my-2 " id="countryCode"
                    name="countryCode" value="+1">
                <input type="tel" placeholder="Enter Phone number" class="form-control my-2 " id="phoneNumber"
                    name="phoneNumber">
                <input type="text" placeholder="Enter Email" class="form-control my-2" id="email" name="email">
                <input type="text" placeholder="Enter Address" class="form-control my-2 " id="address" name="address">
                <input type="text" placeholder="Enter Country Name" class="form-control my-2 " id="countryName"
                    name="countryName">
                <textarea placeholder="Enter Notes" class="form-control my-2 " id="notes" name="notes"></textarea>
                <input type="submit" name='submit' placeholder="submit" value="Create Contact"
                    class="btn btn-primary my-2"></textarea>
                <input type="submit" name='view' placeholder="submit" value="View contacts"
                    class="btn btn-success my-2 "></input>

                <?php 
                session_start();
                if (isset($_SESSION['msg'])) {
                    echo '<div class="alert alert-danger mt-3">' . $_SESSION['msg'] . '</div>';
                    unset($_SESSION['msg']);
                } elseif (isset($_SESSION['err'])) {
                    echo '<div class="alert alert-success mt-3">' . $_SESSION['err'] . '</div>';
                    unset($_SESSION['err']);
                }
                ?>
            </form>
        </div>
    </div>

</body>

</html>