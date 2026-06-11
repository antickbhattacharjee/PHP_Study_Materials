<?php
/**
 * Polymorphism: Method Overloading Example
 * PHP doesn't natively support method overloading (multiple methods with same name but different parameters).
 * We simulate it using the __call() magic method.
 */

class Calculator {
    // __call is triggered when invoking inaccessible or non-existing methods in an object context.
    public function __call($name, $arguments) {
        
        // Simulating overloaded "add" method
        if ($name == "add") {
            $sum = 0;
            foreach ($arguments as $arg) {
                $sum += $arg;
            }
            return $sum;
        }
        
        // Simulating overloaded "mul" method
        if ($name == "mul") {
            $product = 1;
            foreach ($arguments as $arg) {
                $product *= $arg;
            }
            return $product;
        }
    }
}

$calc = new Calculator();

// Calling the same 'method name' with different numbers of arguments
echo "Add 2 numbers: " . $calc->add(2, 3) . "<br>";             // Output: 5
echo "Add 5 numbers: " . $calc->add(1, 2, 3, 4, 5) . "<br>";    // Output: 15

echo "Multiply 3 numbers: " . $calc->mul(1, 2, 3) . "<br>";          // Output: 6
echo "Multiply 5 numbers: " . $calc->mul(1, 2, 3, 4, 5) . "<br>";    // Output: 120
?>