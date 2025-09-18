<!DOCTYPE html>
<html>
<head>
  <title>Request an Appointment</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href = "HOHStyle.css"></a> 
</head>
<body>

<?php
include 'navigate.php';
$idNumber = $_SESSION['id_number'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once('connectsql.php');
    $appointmentDate = $_POST['appointment_date'];
    $appointmentType = $_POST['appointment_type'];
    $doctorID = $_POST['doctor_id'];

    $doctorQuery = "SELECT * FROM Doctors WHERE DoctorID = '$doctorID'";
    $result = $conn->query($doctorQuery);
    
    if ($result->num_rows > 0) {
        $appointmentID = mt_rand(100, 999);
        $confirmSql = "UPDATE Appointments 
        SET AppointmentType = '$appointmentType', 
            AppointmentDate = '$appointmentDate' 
        WHERE AppointmentID = '$appointmentID' AND PatientID = '$idNumber'";
        
            if (mysqli_query($conn, $confirmSql)) {
                echo "<script> if(confirm('Are you sure you want to make an appointment?')) {
                    alert('Appointment has been made. Your appointment ID is $appointmentID')
                }
                if (confirm('Would you like to make a procedure')) {
                    alert('Your appointment of $appointmentID will now proceed to make a procedure.')
                    window.location.href = 'proreq.php';
                }";
                
            }
    } else {
       echo "<script>alert('Not in correct form or DoctorID doesn't exist. Please retry.')</script>;";
    }
}
?>
    <div class="login-container">
    <h2>House of Health: Request Appointment Form</h2>
    <form method="post" action="bookappsch.php.php">
        <label for="appointment_date">Appointment Date: (REQUIRED)</label>
        <input type="date" name="appointment_date" placeholder = "November 5, 2023" required><br><br>
        <label for="appointment_type">Appointment Type: (REQUIRED)</label>
        <input type="text" name="appointment_type" placeholder = "Checkup" required><br><br>
        <label for="id_number">Doctor ID: (REQUIRED)</label>
        <input type="text" name="id_number" placeholder = "105" required><br><br>
        <input type="submit" value="Verify">
    </form>
</div>
</body>
</html>
