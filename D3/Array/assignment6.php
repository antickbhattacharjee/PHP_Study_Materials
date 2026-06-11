<?php
/**
 * ATM System Simulation using Associative Arrays
 * Simulates check balance, deposit, and withdraw operations.
 */

// Dataset containing account details
$accounts = [
    [
        "accountNumber" => "1234567890",
        "accountPassword" => "password123",
        "accountHolder" => "John Doe",
        "balance" => 5000
    ],
    [
        "accountNumber" => "0987654321",
        "accountPassword" => "password456",
        "accountHolder" => "Jane Smith",
        "balance" => 3000
    ],
    [
        "accountNumber" => "1122334455",
        "accountPassword" => "password789",
        "accountHolder" => "Alice Johnson",
        "balance" => 7000
    ]
];

// Test Inputs
$acc_no = "1234567890"; // Example account number
$acc_password = "password123"; // Example account password
$operation = "check_balance"; // Example operation: check_balance, deposit, withdraw
$account = null;

// Search for the matching account
foreach ($accounts as $acc) {
    if ($acc['accountNumber'] === $acc_no && $acc['accountPassword'] === $acc_password) {
        $account = $acc; // Store the found account data
        break; // Stop looping once found
    }
}

// If authentication was successful
if ($account) {
    echo "Welcome " . $account['accountNumber'] . " (" . $account['accountHolder'] . ")<br>";
    
    // Handle operation logic
    if ($operation === "check_balance") {
        echo "Your current balance is: $" . $account['balance'] . "<br>";
    } 
    elseif ($operation === "deposit") {
        $deposit_amount = 1000; // Simulated deposit
        $account['balance'] += $deposit_amount;
        echo "You have deposited $" . $deposit_amount . ". Your new balance is: $" . $account['balance'] . "<br>";
    } 
    elseif ($operation === "withdraw") {
        $withdraw_amount = 2000; // Simulated withdrawal
        // Prevent overdrawing the account
        if ($account['balance'] >= $withdraw_amount) {
            $account['balance'] -= $withdraw_amount;
            echo "You have withdrawn $" . $withdraw_amount . ". Your new balance is: $" . $account['balance'] . "<br>";
        } else {
            echo "Insufficient balance to withdraw $" . $withdraw_amount . ". Your current balance is: $" . $account['balance'] . "<br>";
        }
    } 
    else {
        echo "Invalid operation selected.<br>";
    }
} else {
    // Failed authentication
    echo "Invalid account number or password.<br>";
}
?>