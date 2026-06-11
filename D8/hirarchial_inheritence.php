<?php
/**
 * Hierarchical Inheritance Example
 * Demonstrates multiple child classes inheriting from a single parent class.
 */

// Parent Class
class Vehicle {
    public function start() { 
        echo "Vehicle starting...<br>"; 
    }
}

// Child Class 1
class Car extends Vehicle {
    public function drive() { 
        echo "Car driving...<br>"; 
    }
}

// Child Class 2
class Bike extends Vehicle {
    public function ride() { // Changed to ride() for semantic accuracy
        echo "Bike riding...<br>"; 
    }
}

// Both children can access the parent's start() method
$c = new Car();
$b = new Bike();

$c->start(); 
$c->drive();

echo "<br>";

$b->start(); 
$b->ride();
?>
