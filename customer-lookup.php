<?php
session_start();

if (!isset($_SESSION['Employee_ID'])) {
    die("Access denied. Please log in.");
}

$customer_id = $_GET['Customer_ID'];

$servername = "localhost";
$username   = "hle12";
$password   = "dAbpPE56";
$dbname     = "hle12_1";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$accounts = [];
$account_result = $conn->query("SELECT * FROM Account WHERE Customer_ID = '$customer_id'");
if ($account_result) {
    while ($row = $account_result->fetch_assoc()) {
        $accounts[] = $row;
    }
}

$transactions = [];
if (!empty($accounts)) {
    $account_numbers = array_map(fn($a) => $a['Account_Number'], $accounts);
    $account_numbers_str = "'" . implode("','", $account_numbers) . "'";

    $transactions_sql = "
        SELECT Bank_Transaction.Transaction_Date, Bank_Transaction.Transaction_Type, Bank_Transaction.Amount AS Transaction_Amount, Account.Account_Number
        FROM Bank_Transaction 
        JOIN Account ON Bank_Transaction.Account_Number = Account.Account_Number
        WHERE Account.Account_Number IN ($account_numbers_str)
        ORDER BY Bank_Transaction.Transaction_Date DESC
        LIMIT 20
    ";

    $transactions_result = $conn->query($transactions_sql);
    if ($transactions_result) {
        while ($t = $transactions_result->fetch_assoc()) {
            $transactions[] = $t;
        }
    }
}

$loans = [];
$loan_sql = "SELECT Loan.*, Loan_Type.Interest_Rate, Loan_Type.Loan_Term 
            FROM Loan 
            LEFT JOIN Loan_Type 
            ON Loan.Loan_Type = Loan_Type.Loan_Type 
            WHERE Loan.Customer_ID='$customer_id'";
            
$loans_result = $conn->query($loan_sql);
if ($loans_result) {
    while ($loan = $loans_result->fetch_assoc()) {
        $loans[] = $loan;
    }
}

$loan_transactions = [];
if (!empty($loans)) {
    $loan_ids = array_map(fn($l) => $l['Loan_ID'], $loans);
    $loan_ids_str = "'" . implode("','", $loan_ids) . "'";

    $loan_transactions_sql = "
        SELECT lt.Loan_Transaction_ID, lt.Loan_ID, lt.Transaction_Date, lt.Amount, lt.Transaction_Type, lt.Notes, l.Loan_Type
        FROM Loan_Transaction lt
        JOIN Loan l ON lt.Loan_ID = l.Loan_ID
        WHERE lt.Loan_ID IN ($loan_ids_str)
        ORDER BY lt.Transaction_Date DESC
        LIMIT 20
    ";

    $loan_transactions_result = $conn->query($loan_transactions_sql);
    if ($loan_transactions_result) {
        while ($lt = $loan_transactions_result->fetch_assoc()) {
            $loan_transactions[] = $lt;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Customer Lookup – Banking Database System</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="page">
  <header class="page-header">
    <div>
      <h1 class="page-title">Customer Banking Overview</h1>
      <p class="page-subtitle">
        Viewing data for customer ID <?php echo htmlspecialchars($customer_id); ?>.
      </p>
    </div>
    <span class="badge">Figures 3–5</span>
  </header>

  <!-- Accounts Table -->
  <section class="card">
    <div class="card-header">
      <h2 class="card-title">Accounts</h2>
    </div>
    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>Account Number</th>
            <th>Type</th>
            <th>Balance</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($accounts as $acc): ?>
          <tr>
            <td><?php echo $acc['Account_Number']; ?></td>
            <td><?php echo $acc['Account_Type']; ?></td>
            <td>$<?php echo number_format($acc['Account_Balance'],2); ?></td>
            <td>
              <span class="chip <?php echo $acc['Account_Status']=='Open'?'chip-success':'chip-info'; ?>">
                <?php echo $acc['Account_Status']; ?>
              </span>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($accounts)): ?>
          <tr><td colspan="5">No accounts found for this customer.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>

  <!-- Bank Transactions Table -->
  <section class="card">
    <div class="card-header">
      <h2 class="card-title">Recent Bank Transactions</h2>
    </div>
    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>Account</th>
            <th>Date</th>
            <th>Type</th>
            <th>Amount</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($transactions as $t): ?>
          <tr>
            <td><?php echo $t['Account_Number']; ?></td>
            <td><?php echo $t['Transaction_Date']; ?></td>
            <td><?php echo $t['Transaction_Type']; ?></td>
            <td>$<?php echo number_format($t['Transaction_Amount'],2); ?></td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($transactions)): ?>
          <tr><td colspan="5">No transactions found for this customer.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>

  <!-- Loans Table -->
  <section class="card">
    <div class="card-header">
      <h2 class="card-title">Loans</h2>
    </div>
    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>Loan ID</th>
            <th>Type</th>
            <th>Principal</th>
            <th>Interest Rate</th>
            <th>Term (Days)</th>
            <th>Status</th>
            <th>Current Balance</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($loans as $loan): ?>
          <tr>
            <td><?php echo $loan['Loan_ID']; ?></td>
            <td><?php echo $loan['Loan_Type']; ?></td>
            <td>$<?php echo number_format($loan['Principal_Amount'],2); ?></td>
            <td><?php echo $loan['Interest_Rate']; ?></td>
            <td><?php echo $loan['Loan_Term']; ?></td>
            <td><?php echo $loan['Status']; ?></td>
            <td>$<?php echo number_format($loan['Current_Balance'],2); ?></td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($loans)): ?>
          <tr><td colspan="7">No loans found for this customer.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>

  <!-- Loan Transactions Table -->
  <section class="card">
    <div class="card-header">
      <h2 class="card-title">Recent Loan Transactions</h2>
    </div>
    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>Loan ID</th>
            <th>Type</th>
            <th>Date</th>
            <th>Amount</th>
            <th>Transaction Type</th>
            <th>Notes</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($loan_transactions as $lt): ?>
          <tr>
            <td><?php echo $lt['Loan_ID']; ?></td>
            <td><?php echo $lt['Loan_Type']; ?></td>
            <td><?php echo $lt['Transaction_Date']; ?></td>
            <td>$<?php echo number_format($lt['Amount'],2); ?></td>
            <td><?php echo $lt['Transaction_Type']; ?></td>
            <td><?php echo $lt['Notes']; ?></td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($loan_transactions)): ?>
          <tr><td colspan="6">No loan transactions found for this customer.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>

  <div class="btn-row" style="margin-top:16px;">
    <a href="employee-dashboard.php" class="btn-secondary btn-link">Back to Employee Portal</a>
  </div>
</main>
</body>
</html>
