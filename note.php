<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['submit'])) {
        require 'connect.php';
        $noteTitle = $_POST['noteTitle'];
        $description = $_POST['description'];
        $id = $_SESSION['employeeId'];

        $query = "INSERT INTO `notes` (`note_title`, `description`, `employee_id`) VALUES (?,?,?)";
        $prepare = $connect->prepare($query);
        $prepare->bind_param('ssi', $noteTitle, $description, $id);
        $execute = $prepare->execute();

        if ($execute) {
            $_SESSION['err'] = "Note created successfully.";
            header("Location: note.php");
            exit();
        } else {
            $_SESSION['msg'] = "Failed to create note. Error: " . $connect->error;
            header("Location: note.php");
            exit();
        }
    } else if (isset($_POST['view'])) {
        header("Location: viewnote.php");
        exit();
    } else {
        $_SESSION['msg'] = "Invalid request.";
        header("Location: note.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Note</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
        crossorigin="anonymous"></script>
</head>
<body>
    <div class="container-fluid">
        <div class="mx-auto col-md-7 col-12 shadow p-4">
            <div class="card-body p-2">
                <h3 class="text-muted text-center">Note App!</h3>
            </div>
            <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post">
                <label for="noteTitle">Title: </label>
                <input type="text" placeholder="Enter Note Title" class="form-control my-2 " id="noteTitle" name="noteTitle">
                <label for="description">Description: </label>
                <textarea placeholder="Enter Note" class="form-control my-2 " id="description" name="description"></textarea>
                <input type="submit" name='submit' placeholder="submit" value="Create Note" class="btn btn-primary my-2">
                <input type="submit" name='view' placeholder="submit" value="View Notes" class="btn btn-success my-2 "></input>
            </form>
            <?php
            if (isset($_SESSION['msg'])) {
                echo '<div class="alert alert-danger mt-3">' . $_SESSION['msg'] . '</div>';
                unset($_SESSION['msg']);
            } elseif (isset($_SESSION['err'])) {
                echo '<div class="alert alert-success mt-3">' . $_SESSION['err'] . '</div>';
                unset($_SESSION['err']);
            }
            ?>
        </div>
    </div>
</body>
</html>