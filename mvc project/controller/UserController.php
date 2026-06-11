<?php
/**
 * UserController Class
 * Acts as the intermediary between the User Model and the Views.
 */

require_once "model/User.php";

class UserController {
    
    /**
     * Renders the Home Dashboard View
     */
    public function home() {
        include "view/home.php";
    }

    /**
     * Handles the Login process (both viewing the form and processing submission)
     */
    public function login() {
        // If the form was submitted
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            // Ask the Model to validate credentials
            $user = new User();
            if ($user->validate($username, $password)) {
                
                // Login successful: Save state in session
                $_SESSION['username'] = $username;

                // Restore previously saved theme preference from cookie
                if (isset($_COOKIE['theme'])) {
                    $_SESSION['theme'] = $_COOKIE['theme'];
                }

                // Redirect to the front controller (home)
                header("Location: index.php");
                exit();
            } else {
                // In a real app, this error would be passed to the view
                echo "Invalid Credentials!";
            }
        }
        // Load the login view (either on first load, or if login fails)
        include "view/login.php";
    }

    /**
     * Handles the Logout process
     */
    public function logout() {
        session_destroy();
        header("Location: index.php");
        exit();
    }

    /**
     * Handles Theme Switching
     * @param string $theme The selected theme ('dark' or 'light')
     */
    public function changeTheme($theme) {
        // Save immediately for current session
        $_SESSION['theme'] = $theme;
        
        // Save to cookie for future sessions (expires in 30 days)
        setcookie("theme", $theme, time() + (86400 * 30), "/");
        
        // Redirect back to dashboard to apply changes
        header("Location: index.php");
    }
}
?>