<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="HOHStyle.css">
    <script src = 'Hohtest.js'></script>
    
</head>
<body>
    <div class='phone-number'>Call Us: +1-888-222-3333</div>

    <div class="login-container">
        <h1>House of Health</h1>
        <form id="form" method="post" action="homepage.php">
            <label for="first-name">Receptionist's First Name: (REQUIRED)</label>
            <input type="text" id="first-name" name="first-name" placeholder = "Please Enter Your First Name">

            <label for="last-name">Receptionist's Last Name: (REQUIRED)</label>
            <input type="text" id="last-name" name="last-name" placeholder = "Please Enter Your Last Name">

            <label for="phone">Phone Number: (REQUIRED)</label>
            <input type="text" id="phone" name="phone" placeholder = "Please Enter Your  Phone Number">
            
            <label for="password">Password: (REQUIRED)</label>
            <input type="password" id="password" name="password" placeholder = "Please Enter Your password" >

            <label for="receptionist-id">ID #: (REQUIRED)</label>
            <input type="text" id="receptionist-id" name="receptionist-id" placeholder = "Please Enter ID">


            <label for="email-confirmation">Check Email Confirmation Below:</label>
            <input type="checkbox" id="email-confirmation" name="email-confirmation" onclick="toggleEmailInput()">
            <div id="email-container" style="display: none;">
            <label for="email">Receptionist's Email Address:</label>
            <input type="text" id="email" name="email" placeholder="Please Enter Your Email Address">
            </div>

            <label for="transaction-type">Select a Transaction Type:</label>
            <select id="transaction-type" name="transaction-type">
                <option value="search-account">Search Account</option>
                <option value="book-appointment">Book Appointment</option>
                <option value="cancel-appointment">Cancel Appointment</option>
                <option value="request-procedure">Request Procedure</option>
                <option value="cancel-procedure">Cancel Procedure</option>
                <option value="update-info">Update Patient Information</option>
                <option value="create-account">Create New Patient Account</option>
            </select>

            <input type="submit" name = 'submit' id = 'submit' class = 'submit'></input>
            <input type="reset" id = 'reset' class = 'reset'></input>
        </form>
    </div>
    
    <?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start();
    require_once('connectsql.php');
    $passwordPattern = '/^(?=.*[A-Z])(?=.*\d)(?=.*[@#$%^&!])[A-Za-z\d@#$%^&!]{8,16}$/';
    $idPattern = '/^\d{4}$/';
    $emailPattern = '/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,5}$/';
    $phonePattern = '/^(\()?\d{3}(\))?(-|\s)?\d{3}(-|\s)\d{4}$/';

    if (empty($firstName)) {
        echo "<script>alert('Receptionist\'s First Name is required.');</script>";
        echo "<script>document.getElementById('first-name').focus();</script>";
    } elseif (empty($lastName)) {
        echo "<script>alert('Receptionist\'s Last Name is required.');</script>";
        echo "<script>document.getElementById('last-name').focus();</script>";
    } elseif (!preg_match($phonePattern, $phone)) {
        echo "<script>alert('Phone Number is not valid.');</script>";
        echo "<script>document.getElementById('phone').focus();</script>";
    } elseif (!preg_match($passwordPattern, $password)) {
        echo "<script>alert('Password must be 8-16 characters and contain at least 1 uppercase letter, 1 numeric character, and 1 special character.');</script>";
        echo "<script>document.getElementById('password').focus();</script>";
    } elseif (!preg_match($idPattern, $id)) {
        echo "<script>alert('Receptionist\'s ID must be a 4-digit number.');</script>";
        echo "<script>document.getElementById('receptionist-id').focus();</script>";
    } elseif ($emailConfirmation && !preg_match($emailPattern, $email)) {
        echo "<script>alert('Receptionist\'s Email Address is not in the correct format.');</script>";
        echo "<script>document.getElementById('email').focus();</script>";
    }
    
    $firstName = $_POST['first-name'];
    $lastName = $_POST['last-name'];
    $password = $_POST['password'];
    $phoneNumber = $_POST['phone'];
    $id = $_POST['receptionist-id'];
    $selectedOption = $_POST['transaction-type'];

    if ($email = isset($_POST['email-confirmation']) ? $_POST['email'] : '') {
        $sql = "SELECT * FROM Receptionists WHERE ReceptionistID = '$id' AND FirstName = '$firstName' AND LastName = '$lastName' AND Password = '$password' 
        AND PhoneNumber = '$phoneNumber' AND EmailAddress = '$email' ";  
    } else {
        $sql = "SELECT * FROM Receptionists WHERE ReceptionistID = '$id' AND FirstName = '$firstName' AND LastName = '$lastName' AND Password = '$password' 
        AND PhoneNumber = '$phoneNumber'";    
    }
  
    $result = $conn->query($sql);
    
    $_SESSION['firstName'] = $_POST['first-name'];
    $_SESSION['lastName'] = $_POST['last-name'];
    $_SESSION['password'] = $_POST['password'];
    $_SESSION['phoneNumber'] = $_POST['phone'];
    $_SESSION['id'] = $_POST['receptionist-id'];
    $_SESSION['email'] = $_POST['email'];

    if ($result->num_rows > 0) {
        if ($selectedOption === 'search-account') {
            header("Location: accsearch.php");
            exit();
        } elseif ($selectedOption === 'book-appointment') {
            header("Location: bookapp.php");
            exit();
        } elseif ($selectedOption === 'cancel-appointment') {
            header("Location: cancelapp.php");
            exit();
        } elseif ($selectedOption === 'request-procedure') {
            header("Location: proreq.php");
            exit();
        } elseif ($selectedOption === 'cancel-procedure') {
            header("Location: cancelpro.php");
            exit();
        } elseif ($selectedOption === 'update-info') {
            header("Location: updateinfo.php");
            exit();
        } elseif ($selectedOption === 'create-account') {
            header("Location: acccreate.php");
            exit();
        } else {
            echo '<script>alert("Incorrect option selected");</script>';
        }
    } else {
        echo '<script>alert("Could not find receptionist");</script>';
    }

    $conn->close();
}
?>
</body>
</html>
