<?php
session_start();

$servername = "localhost";
$username = "hle12";
$password = "dAbpPE56";
$dbname   = "hle12_1";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$username = trim($_POST['Username']);
$pass     = trim($_POST['Password']);

$sql = "SELECT Customer_ID 
        FROM Customer
        WHERE Username = '$username'
        AND Password = '$pass'";

$result = $conn->query($sql);

if ($result && $row = $result->fetch_assoc()) {
    $_SESSION['customer_id'] = $row['Customer_ID']; # storing Customer_ID for customer-view.php
    header("Location: customer-view.php");
    exit();
} else {
    echo "Invalid login.";
}
?>
