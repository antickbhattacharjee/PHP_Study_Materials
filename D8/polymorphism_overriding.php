<?php
/**
 * Polymorphism: Method Overriding Example
 * Demonstrates a child class providing a specific implementation of a method defined in its parent.
 */

// Base Class
class Animal {
    public function sound() {
        echo "Some generic sound<br>";
    }
}

// Child Class overrides the sound() method
class Dog extends Animal {
    public function sound() {
        echo "Dog barks<br>";
    }
}

// Another Child Class overrides the sound() method
class Cat extends Animal {
    public function sound() {
        echo "Cat meows<br>";
    }
}

// Child Class that does NOT override the sound() method
class Cow extends Animal {
    // Falls back to parent implementation
}

// Even though the method called is 'sound()' in all cases, the behavior is polymorphic (it changes based on the object type).
$a1 = new Dog();
$a1->sound(); // Output: Dog barks

$a2 = new Cat();
$a2->sound(); // Output: Cat meows

$a3 = new Cow();
$a3->sound(); // Output: Some generic sound
?>
