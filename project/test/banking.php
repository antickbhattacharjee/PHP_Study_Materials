<?php
/**
 * Banking Dashboard
 * Provides user interface for transactions and updates database.
 */

session_start();

// 1. Security Check: If not logged in, send back to login page
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

// Establish Database connection
$conn = new mysqli("localhost", "root", "", "students");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

// 2. Handle Transactions (Deposit or Withdraw)
if (isset($_POST["submit_transaction"])) {
    $amount = (int)$_POST["amount"];
    $action = $_POST["action"]; // Hidden input determines if it's Deposit or Withdraw
    $acc_id = $_SESSION['id'];

    if ($amount <= 0) {
        $message = "Please enter a valid amount.";
    } else {
        if ($action == "Deposit") {
            // Update Database: Increment balance
            $conn->query("UPDATE banking SET Balance = Balance + $amount WHERE acc_id = '$acc_id'");
            
            // Update Session so the UI updates immediately
            $_SESSION['balance'] += $amount;
            $message = "Successfully deposited $$amount.";
        } 
        elseif ($action == "Withdraw") {
            // Prevent overdrafts
            if ($amount > $_SESSION['balance']) {
                $message = "Error: Insufficient funds.";
            } else {
                // Update Database: Decrement balance
                $conn->query("UPDATE banking SET Balance = Balance - $amount WHERE acc_id = '$acc_id'");
                
                // Update Session
                $_SESSION['balance'] -= $amount;
                $message = "Successfully withdrew $$amount.";
            }
        }
    }
}

// 3. Handle Exit/Logout
if (isset($_POST["exit"])) {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Account</title>
    <link rel="stylesheet" href="banking.css">
    <style>
        .transaction-box {
            margin-top: 20px;
            padding: 15px;
            border: 1px solid #ccc;
            display: none; /* Hidden by default, opened via JS */
        }
        .message {
            color: blue;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h1>Banking Dashboard</h1>
    
    <p>Logged in as ID: <strong><?php echo htmlspecialchars($_SESSION['id']); ?></strong></p>
    
    <?php if ($message): ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST" action="banking.php">
        <button type="button" onclick="alert('Your current balance is: $<?php echo $_SESSION['balance']; ?>')">Check Balance</button>
        
        <button type="button" onclick="openTransaction('Deposit')">Deposit</button>
        <button type="button" onclick="openTransaction('Withdraw')">Withdraw</button>
        
        <button type="submit" name="exit">Exit</button>

        <!-- Hidden Transaction Area -->
        <div id="transactionArea" class="transaction-box">
            <h3 id="displayAction">Action</h3>
            <input type="hidden" name="action" id="actionInput">
            <input type="number" name="amount" placeholder="Enter Amount" required>
            <br><br>
            <button type="submit" name="submit_transaction">Confirm Transaction</button>
        </div>
    </form>

    <script>
        // JavaScript to toggle the transaction input box
        function openTransaction(type) {
            // Show the hidden div
            document.getElementById('transactionArea').style.display = 'block';
            // Set the heading text to "Deposit Funds" or "Withdraw Funds"
            document.getElementById('displayAction').innerText = type + " Funds";
            // Set the hidden input value so PHP knows which action to execute on submit
            document.getElementById('actionInput').value = type;
        }
    </script> 
</body>
</html>