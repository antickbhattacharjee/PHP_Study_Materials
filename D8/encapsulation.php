<?php
/**
 * Encapsulation & Access Modifiers Example
 * Demonstrates hiding internal states and requiring methods to interact with data.
 */

class Account {
    public $accountHolder;     // Public: Accessible from anywhere
    protected $accountNumber;  // Protected: Accessible from within this class and subclasses
    private $balance;          // Private: Accessible ONLY from within this class

    public function __construct($holder, $number, $balance) {
        $this->accountHolder = $holder;
        $this->accountNumber = $number;
        $this->balance       = $balance;
    }

    // Getter method (allows reading private data safely)
    public function getBalance() {
        return $this->balance;
    }

    // Setter method (allows updating private data securely with validation)
    public function deposit($amount) {
        // Validation logic prevents negative deposits
        if ($amount > 0) {
            $this->balance += $amount;
        }
    }
}

$acc = new Account("Antick", "12345", 1000);

// Using the public interface to modify the balance safely
$acc->deposit(500);

// Using the public interface to read the balance safely
echo "Balance: $" . $acc->getBalance();   

// The following lines would cause Fatal Errors if uncommented because of their access modifiers:
// echo $acc->balance;       // Fatal Error: Cannot access private property
// echo $acc->accountNumber; // Fatal Error: Cannot access protected property
?>
