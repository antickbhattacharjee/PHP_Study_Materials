<?php
/**
 * Controller: UserController
 * Handles user interactions, updates the model, and selects the view.
 */

// The controller needs access to the Model to perform business logic
require_once 'model/User.php';

class UserController {
    
    // The main action method for handling login requests
    public function login() {
        // Check if the user submitted the form (POST request)
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            
            // Instantiate the Model
            $user = new User();
            
            // Ask the Model to validate the data using business logic
            $isValid = $user->validate($_POST["username"], $_POST["password"]);

            // Output result based on Model's response
            // In a real app, this would likely redirect or load a 'success' View
            echo $isValid ? "Login Successful!" : "Invalid Credentials!";
        } 
        else {
            // If it's a GET request, the user just wants to see the page.
            // Include the View to render the HTML form.
            include 'view/login.php';
        }
    }
}
?>
