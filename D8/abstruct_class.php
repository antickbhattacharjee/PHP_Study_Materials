<?php
/**
 * Abstract Class Example
 * Demonstrates a base class that cannot be instantiated on its own and requires subclasses to implement its abstract methods.
 */

// Define an abstract class
abstract class Vehicle {
    public $color;

    // Abstract method: Only the signature is defined. Subclasses MUST implement this.
    abstract public function start(); 

    // Concrete method: Has a full implementation and is inherited normally
    public function setColor($color) { 
        $this->color = $color;
    }
}

// Child class extending the abstract class
class Car extends Vehicle {
    // Implementing the required abstract method
    public function start() {
        echo "Car started<br>";
    }
}

class Bike extends Vehicle {
    // Implementing the required abstract method
    public function start() {
        echo "Bike started<br>";
    }
}

// Instantiation and usage
$car = new Car();
$car->setColor("Red"); // Calling concrete method from abstract parent
$car->start();         // Calling implemented abstract method
echo "Car color: " . $car->color . "<br><br>";

$bike = new Bike();
$bike->setColor("Black");
$bike->start();
echo "Bike color: " . $bike->color;
?>
