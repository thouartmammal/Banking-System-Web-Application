<?php 
session_start();

if (!isset($_SESSION['Employee_ID'])) {
    die("Access denied. Please log in.");
}

if ($_SESSION['Employee_Type'] !== 'Staff') {
    die("Access denied. Staff credentials required.");
}

$servername = "localhost";
$username = "hle12";
$password = "dAbpPE56";
$dbname = "hle12_1";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Employee Portal – Banking Database System</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="page">
    <header class="page-header">
      <div>
        <h1 class="page-title">Employee Portal</h1>
        <p class="page-subtitle">
          Staff can create transactions, edit customer info, and view customer accounts and loans.
        </p>
      </div>
      <span class="badge">Staff Only</span>
    </header>

    <!-- Single Customer Search -->
    <section class="card">
      <div class="card-header">
        <h2 class="card-title">Search Customer</h2>
      </div>
      <p class="card-muted">Enter a Customer ID to view accounts, transactions, and loans.</p>
      <form action="customer-lookup.php" method="get" class="form-card">
        <label for="customer-id">Customer ID</label>
        <input type="number" id="customer-id" name="Customer_ID" required>
        <div class="btn-row">
          <button type="submit" class="btn-primary">Search Customer</button>
        </div>
      </form>
    </section>

    <!-- Edit & Insert Records Section -->
    <section class="card">
      <div class="card-header">
        <h2 class="card-title">Edit & Insert Records</h2>
      </div>

      <div class="nav-row">
        <button class="nav-pill active" data-tab-target="tab-edit-customer">Edit Customer</button>
        <button class="nav-pill" data-tab-target="tab-insert-transaction">Insert Account Transaction</button>
        <button class="nav-pill" data-tab-target="tab-insert-loan-transaction">Insert Loan Transaction</button>
      </div>

      <!-- Edit Customer Tab -->
      <div id="tab-edit-customer" class="tab-panel active">
        <form action="update.php?table=Customer&where_col=Customer_ID" method="post">
          <label for="edit-customer-id">Customer ID</label>
          <input id="edit-customer-id" name="Customer_ID" type="number" required>
          <label for="edit-first-name">First Name</label>
          <input id="edit-first-name" name="First_Name" type="text">
          <label for="edit-last-name">Last Name</label>
          <input id="edit-last-name" name="Last_Name" type="text">
          <label for="edit-phone">Phone</label>
          <input id="edit-phone" name="Phone_Number" type="tel">
          <label for="edit-email">Email</label>
          <input id="edit-email" name="Email" type="email">
          <label for="edit-street">Street</label>
          <input id="edit-street" name="Street" type="text">
          <label for="edit-city">City</label>
          <input id="edit-city" name="City" type="text">
          <label for="edit-state">State</label>
          <input id="edit-state" name="State" type="text">
          <button type="submit" class="btn-primary">Save Changes</button>
        </form>
      </div>

      <!-- Insert Account Transaction Tab -->
      <div id="tab-insert-transaction" class="tab-panel">
        <form action="insert.php?table=Bank_Transaction" method="post">
          <input type="hidden" name="Employee_ID" value="<?= $_SESSION['Employee_ID']; ?>">
          <input type="hidden" name="Branch_ID" value="<?= $_SESSION['Branch_ID']; ?>">
          <label for="tx-account-number">Account Number</label>
          <input id="tx-account-number" name="Account_Number" type="number" required>
          <label for="tx-type">Transaction Type</label>
          <select id="tx-type" name="Transaction_Type" required>
            <option value="">Select type</option>
            <option>Deposit</option>
            <option>Withdrawal</option>
            <option>Transfer</option>
            <option>Payment</option>
          </select>
          <label for="tx-amount">Amount</label>
          <input id="tx-amount" name="Amount" type="number" step="0.01" required>
          <button type="submit" class="btn-primary">Record Transaction</button>
        </form>
      </div>

      <!-- Insert Loan Transaction Tab -->
      <div id="tab-insert-loan-transaction" class="tab-panel">
        <form action="insert.php?table=Loan_Transaction" method="post">
          <input type="hidden" name="Employee_ID" value="<?= $_SESSION['Employee_ID']; ?>">
          <label for="loan-id">Loan ID</label>
          <input id="loan-id" name="Loan_ID" type="number" required>
          <label for="loan-tx-type">Transaction Type</label>
          <select id="loan-tx-type" name="Transaction_Type" required>
            <option value="">Select type</option>
            <option>Payment</option>
            <option>Disbursement</option>
            <option>Interest</option>
          </select>
          <label for="loan-amount">Amount</label>
          <input id="loan-amount" name="Amount" type="number" step="0.01" required>
          <label for="loan-notes">Notes</label>
          <input id="loan-notes" name="Notes" type="text">
          <button type="submit" class="btn-primary">Record Loan Transaction</button>
        </form>
      </div>
    </section>

    <div class="btn-row" style="margin-top: 16px;">
      <a href="logout.php" class="btn-secondary btn-link">Logout</a>
    </div>
  </main>

  <script src="app.js"></script>
</body>
</html>
