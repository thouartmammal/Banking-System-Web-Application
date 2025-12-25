<?php
session_start();

$servername = "localhost";
$username   = "hle12";
$password   = "dAbpPE56";
$dbname     = "hle12_1";

if (!isset($_SESSION['Employee_ID'])) {
    die("Access denied. Please log in.");
}

if (($_SESSION['Employee_Type']) !== 'Auditor') {
    die("Access denied. Auditor credentials required.");
}

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$allowed_tables = [
    "Account_Type","Customer","Branch","Employee_Type","Employee_Role",
    "Employee","Account","Bank_Transaction","Loan_Type","Loan","Loan_Transaction"
];

$table  = $_GET['table'] ?? '';
$column = $_GET['column'] ?? '';
$value  = $_GET['value'] ?? '';

if ($table && !in_array($table, $allowed_tables)) {
    die("Invalid table name.");
}

// Fetch filtered results if valid input provided
$rows = [];
if ($table && $column && $value) {
    $sql = "SELECT * FROM `$table` WHERE `$column` LIKE '$value'";
    $result = $conn->query($sql);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Auditor Portal – Banking Database System</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="page">
  <header class="page-header">
    <div>
      <h1 class="page-title">Auditor Portal</h1>
      <p class="page-subtitle">
        Auditors have read-only access to all tables for compliance and investigation.
      </p>
    </div>
    <span class="badge">Figure 8</span>
  </header>

  <section class="card">
    <div class="card-header">
      <h2 class="card-title">Choose an action</h2>
      <span class="chip chip-info">Audit-only</span>
    </div>
    <p class="card-muted">
      Auditors can drill down into individual accounts or filter across branches, dates, and customer types. They cannot edit data.
    </p>

    <form method="GET" action="" class="form-card" data-validate="true">
      <label for="table">Table:</label>
      <select name="table" id="table" required>
        <option value="">Select table</option>
        <?php foreach ($allowed_tables as $t): ?>
          <option value="<?php echo $t ?>" <?php if ($t === $table) echo 'selected'; ?>>
            <?php echo $t ?>
          </option>
        <?php endforeach; ?>
      </select>

      <label for="column">Column to filter:</label>
      <input type="text" name="column" id="column" value="<?php echo htmlspecialchars($column); ?>" required>

      <label for="value">Value:</label>
      <input type="text" name="value" id="value" value="<?php echo htmlspecialchars($value); ?>" required>

      <div class="btn-row">
        <button type="submit" class="btn-primary">Filter</button>
        <a href="auditor-dashboard.php" class="btn-secondary">Reset</a>
      </div>
    </form>

    <?php if (!empty($rows)): ?>
      <h3>Results for <?php echo htmlspecialchars($table); ?></h3>
      <table border="1" cellpadding="5">
        <tr>
          <?php foreach (array_keys($rows[0]) as $col): ?>
            <th><?php echo htmlspecialchars($col); ?></th>
          <?php endforeach; ?>
        </tr>
        <?php foreach ($rows as $row): ?>
          <tr>
            <?php foreach ($row as $val): ?>
              <td><?php echo htmlspecialchars($val); ?></td>
            <?php endforeach; ?>
          </tr>
        <?php endforeach; ?>
      </table>
    <?php elseif ($table): ?>
      <p>No matching records found.</p>
    <?php endif; ?>

  </section>

  <div class="btn-row" style="margin-top:16px;">
    <a href="index.html" class="btn-secondary btn-link">Back to home</a>
  </div>
</main>
<script src="app.js"></script>
</body>
</html>
