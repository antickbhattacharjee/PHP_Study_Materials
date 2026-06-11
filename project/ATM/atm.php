<?php
/**
 * Simple ATM Simulator
 * Demonstrates Session management and multi-action form handling.
 */

session_start(); // Initialize session

// Store account data in an array (simulating a database)
$accounts = [
    "1001" => ["password" => "pass123", "balance" => 5000],
    "1002" => ["password" => "abc456", "balance" => 8000],
    "1003" => ["password" => "xyz789", "balance" => 10000],
];

// 1. Handle Login attempt from index.html (assumed)
if (isset($_POST['login'])) {
    $id = $_POST['id'];
    $password = $_POST['password'];

    // Verify credentials against the simulated database
    if (isset($accounts[$id]) && $accounts[$id]['password'] == $password) {
        // Store account state in the session
        $_SESSION['id'] = $id;
        $_SESSION['balance'] = $accounts[$id]['balance'];
    } else {
        // Invalid login, redirect with alert
        echo "<script>alert('Invalid ID or Password!'); window.location='index.html';</script>";
        exit;
    }
}

// 2. Handle Exit/Logout action
if (isset($_POST['exit'])) {
    session_destroy();
    header("Location: index.html");
    exit;
}

// 3. Process ATM Operations (Only if user is logged in)
if (isset($_SESSION['id'])) {
    $balance = $_SESSION['balance'];

    // Action: Check Balance
    if (isset($_POST['check_balance'])) {
        echo "<h3>Your Current Balance: $" . htmlspecialchars($balance) . "</h3>";
    }

    // Action: Withdraw
    if (isset($_POST['withdraw'])) {
        $amount = (float)$_POST['amount'];
        if ($amount > $balance) {
            echo "<h3>Insufficient Balance!</h3>";
        } elseif ($amount <= 0) {
            echo "<h3>Invalid withdrawal amount!</h3>";
        } else {
            // Update balance and save back to session
            $balance -= $amount;
            $_SESSION['balance'] = $balance;
            echo "<h3>$$amount withdrawn successfully!<br>Your New Balance: $$balance</h3>";
        }
    }

    // Action: Deposit
    if (isset($_POST['deposit'])) {
        $amount = (float)$_POST['amount'];
        if ($amount <= 0) {
            echo "<h3>Invalid deposit amount!</h3>";
        } else {
            // Update balance and save back to session
            $balance += $amount;
            $_SESSION['balance'] = $balance;
            echo "<h3>$$amount deposited successfully!<br>Your New Balance: $$balance</h3>";
        }
    }
    ?>
    
    <!-- ATM Interface rendering -->
    <center>
        <h2>Welcome, Account ID: <?= htmlspecialchars($_SESSION['id']) ?></h2>
        
        <!-- Action Form -->
        <form method="post">
            <button type="submit" name="check_balance">1. Check Balance</button>
            <br><br>

            <label>Enter Amount:</label>
            <input type="number" name="amount" placeholder="Enter Amount" step="0.01">
            <br>
            <button type="submit" name="withdraw">2. Withdraw</button>
            <button type="submit" name="deposit">3. Deposit</button>
            <br><br>

            <button type="submit" name="exit">4. Exit</button>
        </form>
    </center>

    <?php
} else {
    // Fallback: If session doesn't exist, boot them to login
    echo "<script>window.location='index.html';</script>";
}
?>