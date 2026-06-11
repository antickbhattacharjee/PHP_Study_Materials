<?php
/**
 * Multilevel Inheritance Example
 * Demonstrates a chain of inheritance: Grandparent -> Parent -> Child.
 */

// Grandparent Class
class LivingBeing {
    public function live() { 
        echo "I am alive<br>"; 
    }
}

// Parent Class
class Animal extends LivingBeing {
    public function move() { 
        echo "I can move<br>"; 
    }
}

// Child Class
class Bird extends Animal {
    public function fly() { 
        echo "I can fly<br>"; 
    }
}

$b = new Bird();

// The Bird object has access to methods all the way up the chain
$b->live(); // From LivingBeing
$b->move(); // From Animal
$b->fly();  // From Bird
?>
