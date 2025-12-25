<?php
$servername = "localhost";
$username = "hle12";
$password = "dAbpPE56";
$dbname = "hle12_1";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$table = $_GET['table'] ?? '';
if (!$table) die("No table selected.");

$result = $conn->query("SELECT * FROM `$table`");
if (!$result) die("Query error: " . $conn->error);

echo "<h1>Table: $table</h1>";
echo "<table border='1' cellpadding='6'>";
echo "<tr>";
while ($field = $result->fetch_field()) {
    echo "<th>{$field->name}</th>";
}
echo "</tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    foreach ($row as $value) { echo "<td>$value</td>"; }
    echo "</tr>";
}
echo "</table>";

$conn->close();
?>
