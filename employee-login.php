<?php
session_start();

$servername = "localhost";
$username = "hle12";
$password = "dAbpPE56";
$dbname   = "hle12_1";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user = $_POST['Username'];
$pass = $_POST['Password'];

$sql = "
    SELECT Employee.Employee_ID, Employee.First_Name, Employee.Last_Name, Employee.Branch_ID, Employee_Type.Employee_Type
    FROM Employee
    JOIN Employee_Role ON Employee.Employee_Role = Employee_Role.Employee_Role
    JOIN Employee_Type ON Employee_Role.Employee_Type = Employee_Type.Employee_Type
    WHERE Employee.Username='$user' AND Employee.Password='$pass'
";

$result = $conn->query($sql);

if ($result && $row = $result->fetch_assoc()) {
    $_SESSION['Employee_ID'] = $row['Employee_ID'];
    $_SESSION['Employee_Type'] = $row['Employee_Type'];
    $_SESSION['Employee_Name'] = $row['First_Name'] . ' ' . $row['Last_Name'];
    $_SESSION['Branch_ID'] = $row['Branch_ID'];


    if (($row['Employee_Type']) === 'Auditor') {
        header("Location: auditor-dashboard.php");
    } else {
        header("Location: employee-dashboard.php");
    }
    exit();
} else {
    echo "Invalid login.";
}
?>
