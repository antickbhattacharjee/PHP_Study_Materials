<?php
/**
 * Model: User
 * Represents the data and business logic of the application.
 * This class should know nothing about HTML or how data is displayed.
 */

class User {
    // Encapsulated data (Simulating a database record)
    private $validUsername = "admin";
    private $validPassword = "1234";

    /**
     * Business logic method to validate user credentials
     * @param string $username
     * @param string $password
     * @return bool True if valid, False otherwise
     */
    public function validate($username, $password) {
        return $username === $this->validUsername && $password === $this->validPassword;
    }
}
?>
