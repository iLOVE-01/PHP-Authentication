<?php
require_once 'connect.php';
session_start();

$viewNotes = "SELECT * FROM notes";
$con = mysqli_query($connect, $viewNotes);


if ($id = $_SESSION['employeeId']) {
    $viewNotes = "SELECT * FROM notes WHERE employee_id = ?";
    $stmt = $connect->prepare($viewNotes);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $con = $stmt->get_result();
} else {
    $_SESSION['msg'] = "No employee ID found.";
    header("Location: note.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Notes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="viewnote.css">
</head>

<body>
    <h1 class="text-warning mb-4 text-center">All Notes</h1>
    <div class="container">
        <div class="row g-3">
            <?php
            if ($con->num_rows > 0) { 
                while ($row = $con->fetch_assoc()) {
                    ?>
                    <div class="col-md-4">
                        <div class="card h-100 shadow">
                            <div class="card-body">
                                <h3 class="card-title fw-bold"><?php echo htmlspecialchars($row["note_title"]); ?></h3>
                                <p class="card-text"><?php echo htmlspecialchars($row["description"]); ?></p>
                            </div>
                            <div class="card-footer">
                                <small class="text-muted">Employee ID:
                                    <?php echo htmlspecialchars($row["employee_id"]); ?></small>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<p>No notes found.</p>";
            }
            ?>
        </div>
    </div>
    <?php $connect->close(); ?>
</body>

</html>