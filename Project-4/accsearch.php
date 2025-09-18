<html>
  <head>
  <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href = "HOHStyle.css"></a> 
  <title>Search Account</title>
    
  </head>
  <body>
    
<?php
// done 
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: homepage.php");
    exit();
}
include 'navigate.php';
require_once('connectsql.php');


$receptionistID = $_SESSION['id'];

    $sql = "SELECT 
    R.FirstName AS ReceptionistFirstName, 
    R.LastName AS ReceptionistLastName, 
    R.ReceptionistID AS ReceptionistIDNumber, 
    R.PhoneNumber AS ReceptionistPhoneNumber, 
    R.EmailAddress AS ReceptionistEmail,
    P.FirstName AS PatientsFirstName,
    P.LastName AS PatientsLastName,
    P.PatientID AS PatientsID,
    MR.DateOfBirth AS PatientsDateOfBirth,
    MR.Age AS MedicalRecordsAge,
    MR.AddressAndPhoneNumber AS MedicalRecordsPhoneNumber,
    Mr.ShotsGiven AS MedicalRecordsImmunizationRecord,
    MR.Illnesses AS MedicalRecordsIllnessRecord,
    A.AppointmentDate AS PatientAppointmentDate,
    A.AppointmentType AS PatientAppointmentType,
    Pr.ProcedureDate AS PatientProcedureDate,
    Pr.ProcedureType AS PatientProcedureType,
    D.DoctorName AS PatientDoctorName,
    D.DoctorID AS DoctorID
    FROM 
    Receptionists R
    INNER JOIN 
    Patients P ON R.ReceptionistID = P.ReceptionistID
    LEFT JOIN 
    MedicalRecords MR ON P.PatientID = MR.PatientID
    LEFT JOIN 
    Appointments A ON P.PatientID = A.PatientID
    LEFT JOIN 
    Procedures Pr ON P.PatientID = Pr.PatientID
    LEFT JOIN 
    Doctors D ON P.PatientID = D.PatientID
    WHERE
    R.ReceptionistID = '$receptionistID'";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table><tr><th>Receptionist Name</th><th>Receptionist ID</th><th>Receptionist Phone</th><th>Receptionist Email</th><th>Patient Name</th><th>Patient ID</th><th>Date Of Birth</th><th>Age</th><th>Patient Phone</th><th>Immunization Record</th><th>Illness Record</th><th>Appointment Date</th><th>Appointment Type</th><th>Procedure Date</th><th>Procedure Type</th><th>Doctor's Name</th><th>Doctor ID</th></tr>";
    
    while($row = $result->fetch_assoc()) {
        echo "<tr><td>".$row["ReceptionistFirstName"]." ".$row["ReceptionistLastName"]."</td><td>".$row["ReceptionistIDNumber"]."</td><td>".$row["ReceptionistPhoneNumber"]."</td><td>".$row["ReceptionistEmail"]."</td><td>".$row["PatientFirstName"]." ".$row["PatientLastName"]."</td><td>".$row["PatientID"]."</td><td>".$row["PatientDateOfBirth"]."</td><td>".$row["PatientAge"]."</td><td>".$row["PatientPhoneNumber"]."</td><td>".$row["PatientImmunizationRecord"]."</td><td>".$row["PatientIllnessRecord"]."</td><td>".$row["PatientAppointmentDate"]."</td><td>".$row["PatientAppointmentType"]."</td><td>".$row["PatientProcedureDate"]."</td><td>".$row["PatientProcedureType"]."</td><td>".$row["PatientDoctorName"]."</td><td>".$row["DoctorID"]."</td></tr>";
    }
    echo "</table>";
} else {
    echo "0 results";
}


$conn->close();
?>
</body>
</html>

