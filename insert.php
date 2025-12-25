<?php
session_start();

if (!isset($_SESSION['Employee_ID'])) {
    die("Access denied. Please log in.");
}

if ($_SESSION['Employee_Type'] !== 'Staff') {
    die("Access denied. Staff only.");
}

$servername = "localhost";
$username   = "hle12"; 
$password   = "dAbpPE56"; 
$dbname     = "hle12_1";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$table = $_GET['table'];

$columns = [];
$values  = [];

$result = $conn->query("SHOW COLUMNS FROM $table");

foreach ($result as $col) {
    $colName = $col['Field'];
    $extra   = $col['Extra'];

    if ($colName === "Transaction_Date") {
        $columns[] = $colName;
        $values[]  = "CURRENT_DATE()";
        continue;
    }
    if (strpos($extra, "auto_increment") !== false) {
        continue;
    }
    
    if (isset($_POST[$colName]) && $_POST[$colName] !== "") {
        $columns[] = $colName;
        $values[]  = "'" . $_POST[$colName] . "'";
    } elseif (isset($_SESSION[$colName])) { 
        $columns[] = $colName;
        $values[]  = "'" . $_SESSION[$colName] . "'";
    } else {
        // Default to 'None' if nothing is provided
        $columns[] = $colName;
        $values[]  = "'None'";
    }
}


$columnList = implode(",", $columns);
$valueList  = implode(",", $values);

$sql = "INSERT INTO $table ($columnList) VALUES ($valueList)";

if ($conn->query($sql) === TRUE) {
    echo "New record created successfully in $table";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
