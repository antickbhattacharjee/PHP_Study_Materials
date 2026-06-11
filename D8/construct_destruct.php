<?php
/**
 * Constructor and Destructor Example
 * Demonstrates Magic Methods that run automatically during an object's lifecycle.
 */

class Student {
    public $name;
    public $age;
    
    // The Constructor is called automatically when the object is created
    // Useful for setting initial property values
    public function __construct($name, $age) {
        $this->name = $name;
        $this->age  = $age;
        echo "Constructor called for {$this->name}<br>";
    }
    
    // A regular custom method
    public function showInfo() {
        echo "Name: {$this->name}, Age: {$this->age}<br>";
    }
    
    // The Destructor is called automatically when the script ends or the object is unset
    // Useful for cleanup tasks (closing database connections, etc.)
    public function __destruct() {
        echo "Destructor called for {$this->name}<br>";
    }
}

// Creating an object triggers the __construct() method
$s1 = new Student("Antick", 25);
$s1->showInfo();
// Script ends here -> __destruct() is automatically called
?>
