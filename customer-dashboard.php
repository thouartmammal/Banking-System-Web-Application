<?php
session_start();

if (!isset($_SESSION['customer_id'])) {
    die("Access denied. Please log in.");
}

$customer_id = intval($_SESSION['customer_id']);

$servername = "localhost";
$username   = "hle12"; 
$password   = "dAbpPE56"; 
$dbname     = "hle12_1"; 

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$accounts_sql = "
    SELECT Account_Number, Account_Type, Account_Balance, Account_Status, Date_Opened
    FROM Account
    WHERE Customer_ID = $customer_id
";
$accounts = $conn->query($accounts_sql);
if (!$accounts) die("Account query failed: " . $conn->error);


$transactions_sql = "
    SELECT Transaction_ID, Account_Number, Transaction_Type, Amount, Transaction_Date
    FROM Bank_Transaction
    WHERE Account_Number IN (
        SELECT Account_Number FROM Account WHERE Customer_ID = $customer_id
    )
    ORDER BY Transaction_Date DESC
";
$transactions = $conn->query($transactions_sql);
if (!$transactions) die("Transaction query failed: " . $conn->error);


$loans_sql = "
    SELECT Loan_ID, Branch_ID, Loan_Type, Principal_Amount, Current_Balance, Status, Start_Date, End_Date
    FROM Loan
    WHERE Customer_ID = $customer_id
";
$loans = $conn->query($loans_sql);
if (!$loans) die("Loan query failed: " . $conn->error);


$loan_transactions_sql = "
    SELECT Loan_Transaction_ID, Loan_ID, Transaction_Date, Amount, Transaction_Type, Notes
    FROM Loan_Transaction
    WHERE Loan_ID IN (
        SELECT Loan_ID FROM Loan WHERE Customer_ID = $customer_id
    )
    ORDER BY Transaction_Date DESC
";
$loan_transactions = $conn->query($loan_transactions_sql);
if (!$loan_transactions) die("Loan transaction query failed: " . $conn->error);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your Accounts & Loans – Customer Portal</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="page">
  <header class="page-header">
    <div>
      <h1 class="page-title">Your Accounts & Loans</h1>
      <p class="page-subtitle">Viewing your account balances, transactions, loans, and loan history.</p>
    </div>
    <span class="badge">Customer Portal</span>
  </header>

  <!-- ACCOUNTS -->
  <section class="card">
    <div class="card-header">
      <h2 class="card-title">Accounts</h2>
    </div>
    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>Account Number</th>
            <th>Account Type</th>
            <th>Balance</th>
            <th>Status</th>
            <th>Date Opened</th>
          </tr>
        </thead>
        <tbody>
        <?php if ($accounts->num_rows > 0): ?>
            <?php while ($row = $accounts->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['Account_Number']); ?></td>
                <td><?= htmlspecialchars($row['Account_Type']); ?></td>
                <td><?= htmlspecialchars($row['Account_Balance']); ?></td>
                <td><?= htmlspecialchars($row['Account_Status']); ?></td>
                <td><?= htmlspecialchars($row['Date_Opened']); ?></td>
              </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5" style="text-align:center;">None</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>

  <!-- BANK TRANSACTIONS -->
  <section class="card" style="margin-top:24px;">
    <div class="card-header">
      <h2 class="card-title">Recent Account Transactions</h2>
    </div>
    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>Transaction ID</th>
            <th>Account Number</th>
            <th>Type</th>
            <th>Amount</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
        <?php if ($transactions->num_rows > 0): ?>
            <?php while ($row = $transactions->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['Transaction_ID']); ?></td>
                <td><?= htmlspecialchars($row['Account_Number']); ?></td>
                <td><?= htmlspecialchars($row['Transaction_Type']); ?></td>
                <td><?= htmlspecialchars($row['Amount']); ?></td>
                <td><?= htmlspecialchars($row['Transaction_Date']); ?></td>
              </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5" style="text-align:center;">None</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>

  <!-- LOANS -->
  <section class="card" style="margin-top:24px;">
    <div class="card-header">
      <h2 class="card-title">Loans</h2>
    </div>
    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>Loan ID</th>
            <th>Branch ID</th>
            <th>Loan Type</th>
            <th>Principal Amount</th>
            <th>Current Balance</th>
            <th>Status</th>
            <th>Start Date</th>
            <th>End Date</th>
          </tr>
        </thead>
        <tbody>
        <?php if ($loans->num_rows > 0): ?>
            <?php while ($row = $loans->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['Loan_ID']); ?></td>
                <td><?= htmlspecialchars($row['Branch_ID']); ?></td>
                <td><?= htmlspecialchars($row['Loan_Type']); ?></td>
                <td><?= htmlspecialchars($row['Principal_Amount']); ?></td>
                <td><?= htmlspecialchars($row['Current_Balance']); ?></td>
                <td><?= htmlspecialchars($row['Status']); ?></td>
                <td><?= htmlspecialchars($row['Start_Date']); ?></td>
                <td><?= htmlspecialchars($row['End_Date']); ?></td>
              </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="8" style="text-align:center;">None</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>

  <!-- LOAN TRANSACTIONS -->
  <section class="card" style="margin-top:24px;">
    <div class="card-header">
      <h2 class="card-title">Loan Transactions</h2>
    </div>
    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>Loan Transaction ID</th>
            <th>Loan ID</th>
            <th>Date</th>
            <th>Amount</th>
            <th>Type</th>
            <th>Notes</th>
          </tr>
        </thead>
        <tbody>
        <?php if ($loan_transactions->num_rows > 0): ?>
            <?php while ($row = $loan_transactions->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['Loan_Transaction_ID']); ?></td>
                <td><?= htmlspecialchars($row['Loan_ID']); ?></td>
                <td><?= htmlspecialchars($row['Transaction_Date']); ?></td>
                <td><?= htmlspecialchars($row['Amount']); ?></td>
                <td><?= htmlspecialchars($row['Transaction_Type']); ?></td>
                <td><?= htmlspecialchars($row['Notes']); ?></td>
              </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="6" style="text-align:center;">None</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>

  <div class="btn-row" style="margin-top:16px;">
    <a href="index.html" class="btn-outlined btn-link">Logout</a>
  </div>
</main>
</body>
</html>

<?php $conn->close(); ?>
