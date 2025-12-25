<?php
$servername = "localhost";
$username   = "hle12";
$password   = "dAbpPE56";
$dbname     = "hle12_1";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Database connection failed.");
}

$table = $_GET['table'];
$column = $_GET['column'];
$value = $_GET['value'];


$sql = "SELECT * FROM `$table` WHERE `$column` LIKE '%$value%'";
$result = $conn->query($sql);

if (!$result || $result->num_rows === 0) {
    echo "<p>No matching results found.</p>";
    exit;
}

echo "<table class='styled-table'>";
echo "<thead><tr>";

# create column headers
$fields = $result->fetch_fields();
foreach ($fields as $field) {
    echo "<th>" . htmlspecialchars($field->name) . "</th>";
}
echo "</tr></thead><tbody>";

# print rows
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    foreach ($row as $val) {
        echo "<td>" . htmlspecialchars($val) . "</td>";
    }
    echo "</tr>";
}

echo "</tbody></table>";

$conn->close();
?>
