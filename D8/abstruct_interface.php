<?php
/**
 * Interface Example
 * Demonstrates a contract where classes agree to implement specific methods.
 * Unlike abstract classes, interfaces cannot contain any concrete methods or properties.
 */

// Define the interface
interface Payment {
    // Method signature (no body allowed)
    public function pay($amount); 
}

// Class implementing the interface
class PayPal implements Payment { 
    // Must provide the exact method signature defined in the interface
    public function pay($amount) { 
        echo "Paid $$amount via PayPal<br>";
    }
}

// Another class implementing the same interface
class Stripe implements Payment { 
    public function pay($amount) { 
        echo "Paid $$amount via Stripe<br>";
    }
}

// Using the classes
$p = new PayPal(); 
$p->pay(500);

$q = new Stripe(); 
$q->pay(300);
?>