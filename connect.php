<?php
$Firstname = $_POST['first_name'];
$Lastname  = $_POST['last_name'];
$DOB       = $_POST['dob'];
$Email     = $_POST['email'];
$Number    = $_POST['mobile'];

$connection = new mysqli('localhost', 'root', '', 'registration form');

if ($connection->connect_error) {
    die("Connection Failed: " . $connection->connect_error);
} else {

    $qp = $connection->prepare(
        "INSERT INTO register (Firstname, Lastname, DOB, Email, Number)
         VALUES (?, ?, ?, ?, ?)"
    );

    $qp->bind_param("sssss", $Firstname, $Lastname, $DOB, $Email, $Number);

  
    if ($qp->execute()) {
        echo "<h2>Data inserted successfully!</h2>";
    } else {
        echo "<h2>Data not inserted.</h2>";
    }

    $qp->close();
    $connection->close();
}
?>
