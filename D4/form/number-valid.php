<?php
/**
 * Integer Validation using Built-in Filter
 */

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $age = $_POST["age"];
    
    // FILTER_VALIDATE_INT checks if the variable is a valid integer number
    if (filter_var($age, FILTER_VALIDATE_INT)) {
         echo "Your Age: $age";
    } else {
       echo "Please enter a valid age!";
    }
}
?>

<form method="POST">
    Age: <input type="text" name="age"><br>
    <button type="submit">Submit</button>
</form>
