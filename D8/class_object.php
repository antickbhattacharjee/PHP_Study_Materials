<?php
/**
 * Classes and Objects Example
 * Demonstrates basic class definition, property assignment, and method calling.
 */

// Define a class named Car (the blueprint)
class Car { 
    public $brand; // Public Property to hold the brand of the car
    public $color; // Public Property to hold the color of the car

    // Public Method to define a behavior
    public function startEngine() { 
        // $this refers to the current object instance calling the method
        echo "The {$this->brand} engine started!<br>";
    }
}

// Create objects (instances of the class)
$car1 = new Car(); 
// Assigning values to public properties
$car1->brand = "BMW"; 
$car1->color = "Black";
echo "{$car1->brand} car is {$car1->color}.<br>";

// Create a second, independent object
$car2 = new Car(); 
$car2->brand = "Toyota";
$car2->color = "Red";
echo "{$car2->brand} car is {$car2->color}.<br><br>";

// Call the method on the respective objects
$car1->startEngine(); 
$car2->startEngine(); 
?>
