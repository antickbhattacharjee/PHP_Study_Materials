<?php
/**
 * Assignment: Online Payment Gateway System
 * Demonstrates the use of an Abstract Class and an Interface.
 */

// ------------------------------
// Interface: Defines a contract for refunds
// ------------------------------
interface Refundable {
    // Any class implementing this MUST define a refund method
    public function refund($amount);
}

// ------------------------------
// Abstract Class: Defines base behavior and requires specific implementation
// ------------------------------
abstract class PaymentGateway {
    protected $amount;

    public function setAmount($amount) {
        $this->amount = $amount;
    }

    // Abstract method: Child classes MUST implement this
    abstract public function processPayment($amount);

    public function showAmount() {
        return "Amount: $" . number_format($this->amount, 2);
    }
}

// ------------------------------
// Class 1: CreditCardPayment
// Inherits from PaymentGateway AND implements Refundable
// ------------------------------
class CreditCardPayment extends PaymentGateway implements Refundable {

    public function processPayment($amount) {
        $fee = $amount * 0.02; // 2% fee
        $total = $amount + $fee;
        return "Paid $$amount using Credit Card. Processing Fee: $$fee. Total Deducted: $$total";
    }

    public function refund($amount) {
        return "Refund of $$amount processed to Credit Card.";
    }
}

// ------------------------------
// Class 2: UPIPayment
// Inherits from PaymentGateway AND implements Refundable
// ------------------------------
class UPIPayment extends PaymentGateway implements Refundable {

    public function processPayment($amount) {
        $fee = $amount * 0.005; // 0.5% fee
        $total = $amount + $fee;
        return "Paid $$amount using UPI. Processing Fee: $$fee. Total Deducted: $$total";
    }

    public function refund($amount) {
        return "Refund of $$amount processed to UPI.";
    }
}

// ------------------------------
// Backend Form Handling
// ------------------------------
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $amount = floatval($_POST['amount']);
    $method = $_POST['method'];
    $action = $_POST['action'];

    // Selecting payment method object (Polymorphism in action)
    if ($method == "credit") {
        $payment = new CreditCardPayment();
    } else {
        $payment = new UPIPayment();
    }

    $payment->setAmount($amount);

    if ($action == "pay") {
        $message = $payment->processPayment($amount);
    } elseif ($action == "refund") {
        $message = $payment->refund($amount);
    }
}

?>

<!DOCTYPE html>
<html>
<head><title>Payment Gateway</title></head>
<body>

<h2>Online Payment Gateway (Abstract Class + Interface)</h2>

<form method="POST">

    <label>Enter Amount:</label><br>
    <input type="number" name="amount" step="0.01" required><br><br>

    <label>Select Payment Method:</label><br>
    <input type="radio" name="method" value="credit" required> Credit Card<br>
    <input type="radio" name="method" value="upi" required> UPI<br><br>

    <button type="submit" name="action" value="pay">Pay Now</button>
    <button type="submit" name="action" value="refund">Refund</button>

</form>

<?php
if ($message != "") {
    echo "<h3>Result:</h3>";
    echo "<p>$message</p>";
}
?>

</body>
</html>