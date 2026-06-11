<?php
/**
 * Electric Bill Calculator
 * Calculates an electric bill based on a tiered pricing structure.
 */

$meter_charge = 50; // Fixed meter charge
$units = 550; // Total units consumed
$total_bill = $meter_charge; // Start bill with the base meter charge

// Calculate bill based on usage tiers
if ($units <= 50) {
    // First 50 units
    $total_bill += $units * 0.50;
} 
elseif ($units <= 100) {
    // Up to 100 units
    $total_bill += (50 * 0.50) + (($units - 50) * 1);
} 
elseif ($units <= 200) {
    // Up to 200 units
    $total_bill += (50 * 0.50) + (50 * 1) + (($units - 100) * 1.5);
} 
elseif ($units <= 400) {
    // Up to 400 units
    $total_bill += (50 * 0.50) + (50 * 1) + (100 * 1.5) + (($units - 200) * 2);
} 
else {
    // Above 400 units
    $total_bill += (50 * 0.50) + (50 * 1) + (100 * 1.5) + (200 * 2) + (($units - 400) * 2.5);
    
    // If usage exceeds 500 units, add an 18% surcharge
    if ($units > 500) {
        $total_bill += $total_bill * 0.18; // Adding 18% surcharge
    }
}

// Display the final calculation
echo "Total electric bill for $units units is: Rp $total_bill";
?>