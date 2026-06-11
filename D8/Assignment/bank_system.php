<?php
/**
 * Assignment: Bank System (Encapsulation)
 * Demonstrates OOP Encapsulation by controlling access to account properties.
 */

class BankAccount {
    // Private properties: Cannot be accessed directly from outside
    private $accountNumber;
    private $password;
    private $balance;

    public function __construct($accountNumber, $password, $initialBalance = 0) {
        $this->accountNumber = $accountNumber;
        $this->password = $password;
        $this->balance = $initialBalance;
    }

    // Public method: Deposit DOES NOT require a password, but performs validation
    public function deposit($accountNumber, $amount) {
        if ($this->accountNumber === $accountNumber) {
            if ($amount > 0) {
                $this->balance += $amount;
                return "Deposited: $$amount. New balance: $$this->balance.";
            } else {
                return "Deposit amount must be positive.";
            }
        }
        return "Invalid Account Number.";
    }

    // Private helper method: Centralized authentication logic
    private function authenticate($accountNumber, $password) {
        return $this->accountNumber === $accountNumber &&
               $this->password === $password;
    }

    // Public method: Withdrawal requires authentication and validation
    public function withdraw($accountNumber, $password, $amount) {
        if (!$this->authenticate($accountNumber, $password)) {
            return "Authentication failed. Invalid account number or password.";
        }

        if ($amount > 0 && $amount <= $this->balance) {
            $this->balance -= $amount;
            return "Withdrew: $$amount. New balance: $$this->balance.";
        }
        return "Insufficient balance or invalid withdrawal amount.";
    }

    // Public method: Checking balance requires authentication
    public function getBalance($accountNumber, $password) {
        if ($this->authenticate($accountNumber, $password)) {
            return "Current balance: $$this->balance.";
        }
        return "Authentication failed. Invalid account number or password.";
    }
}

// Simulating a database with an array of objects
$accounts = [
    "123456" => new BankAccount("123456", "password123", 1000),
    "987654" => new BankAccount("987654", "securepass", 500)
];

$message = "";

// Form Handling
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $accountNumber = $_POST['accountNumber'];
    $password = $_POST['password'] ?? "";
    $amount = isset($_POST['amount']) ? floatval($_POST['amount']) : 0;
    $action = $_POST['action'];

    if (isset($accounts[$accountNumber])) {
        // Retrieve the specific account object
        $account = $accounts[$accountNumber];

        if ($action == "deposit") {
            $message = $account->deposit($accountNumber, $amount);
        } 
        elseif ($action == "withdraw") {
            $message = $account->withdraw($accountNumber, $password, $amount);
        } 
        elseif ($action == "balance") {
            $message = $account->getBalance($accountNumber, $password);
        }
    } else {
        $message = "Account does not exist.";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Bank System</title></head>
<body>

<h2>Bank Account Simulator</h2>

<!-- Display Result Message -->
<?php if ($message): ?>
    <h3><?php echo htmlspecialchars($message); ?></h3>
<?php endif; ?>

<form method="post">
    <label>Account Number:</label>
    <input type="text" name="accountNumber" required><br><br>

    <label>Password (Not needed for Deposit):</label>
    <input type="password" name="password"><br><br>

    <label>Amount:</label>
    <input type="number" name="amount" step="0.01"><br><br>

    <button type="submit" name="action" value="deposit">Deposit</button>
    <button type="submit" name="action" value="withdraw">Withdraw</button>
    <button type="submit" name="action" value="balance">Check Balance</button>
</form>

</body>
</html>
