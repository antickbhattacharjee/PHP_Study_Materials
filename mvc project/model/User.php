<?php
/**
 * User Model Class
 * Represents the data structure and business logic for a User.
 * This class interacts with data sources (e.g., databases) and is independent of the UI.
 */

class User {
    // Hardcoded credentials simulating a database record for 'admin'
    private $valid_username = "admin";
    private $valid_password = "1234";

    /**
     * Validates if the provided credentials match the stored credentials.
     * @param string $username
     * @param string $password
     * @return bool
     */
    public function validate($username, $password) {
        return $username === $this->valid_username && $password === $this->valid_password;
    }
}
?>