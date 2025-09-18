<?php
require_once("connectsql.php");

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['procedure_id'])) {
    $procedureID = $_GET['procedure_id'];

    $deleteQuery = "DELETE FROM Procedures WHERE ProcedureID = '$procedureID'";
    $conn->query($deleteQuery);

    header("Location: homepage.php");
    exit();
} else {
    header("Location: cancelpro.php");
    exit();
}
?>