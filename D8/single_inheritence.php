<?php
/**
 * Single Inheritance Example
 * Demonstrates a single child class inheriting from a parent class.
 */

// Parent Class
class Animal {
    public function eat() { 
        echo "Eating...<br>"; 
    }
}

// Child Class inherits from Animal using 'extends'
class Dog extends Animal {
    public function bark() { 
        echo "Barking...<br>"; 
    }
}

$d = new Dog();

// The Dog object has access to its inherited method
$d->eat();

// The Dog object has access to its own method
$d->bark();
?>