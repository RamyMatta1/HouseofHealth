<?php
require_once("connectsql.php");

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['appointmentID'])) {
    $appointmentID = $_GET['appointmentID'];

    $deleteQuery = "DELETE FROM Appointments WHERE AppointmentID = '$appointmentID'";
    $conn->query($deleteQuery);
    header("Location: cancelapp.php");
    exit();
} else {
    header("Location: cancelapp.php");
    exit();
}
?> 