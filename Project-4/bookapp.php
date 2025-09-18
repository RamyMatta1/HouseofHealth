<!DOCTYPE html>
<html>
<head>
  <title>Book a Patient's Appointment</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href = "HOHStyle.css"></a> 
</head>
<body>
<?php

include 'navigate.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once('connectsql.php');

    $firstName = $_POST['first_name'];
    $lastName = $_POST['last_name'];
    $idNumber = $_POST['id_number'];
    $_SESSION['id_number'] = $_POST['id_number'];

    $query = "SELECT * FROM Patients WHERE FirstName = '$firstName' AND LastName = '$lastName' AND PatientID = '$idNumber'";
    $result = mysqli_query($conn, $query);

    if ($result->num_rows > 0) {
        header("Location: bookappsch.php");
        exit();
    } else {
        echo '<script type="text/javascript">'; 
        echo 'alert("Patient could not be found, you will be redirect to create an account");';
        echo 'window.location.href = "acccreate.php";';
        echo '</script>';
        exit();
    }
}
?>
 <div class="login-container">
  <h1>House of Health: Verify Patient Form</h1>
    <form method="post" action="bookapp.php">
        <label for="first_name" placeholder = "Matta">First Name: (REQUIRED)</label>
        <input type="text" name="first_name" required><br><br>

        <label for="last_name" placeholder = "Ramy">Last Name: (REQUIRED)</label>
        <input type="text" name="last_name" required><br><br>
        
        <label for="id_number" placeholder = "15">ID Number: (REQUIRED)</label>
        <input type="text" name="id_number" required><br><br>
        <input type="submit" value="Verify">
    </form>
</div>
</body>
</html>
