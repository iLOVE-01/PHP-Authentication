<?php
require_once 'connect.php';
session_start();

$viewContacts = "SELECT * FROM contacts_table";
$result = mysqli_query($connect, $viewContacts);

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="viewcontacts.css">
    
</head>

<body>

    <h1 class="text-primary">All Contacts</h1>

    <?php
    // Check if there are any results
    if ($result->num_rows > 0) {
        echo "<table class='table table-striped'>";
        echo "<tr><th>S/N</th><th>Full Name</th><th>Email</th><th>Country Code</th><th>Phone Number</th><th>Address</th><th>Country Name</th><th>Notes</th></tr>";
        $SN = 1;
        // Loop through each row of the result set
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($SN) . "</td>";
            echo "<td>" . htmlspecialchars($row["fullname"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["country_code"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["phone_number"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["address"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["country_name"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["note"]) . "</td>";
            echo "</tr>";
            $SN++;
        }
        echo "</table>";
    } else {
        echo "<p>No contacts found.</p>";
    }

    // Close the database connection
    $connect->close();
    ?>

</body>

</html>