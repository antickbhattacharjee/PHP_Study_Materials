<?php
/**
 * MVC Front Controller (index.php)
 * This is the single entry point for the application.
 * All requests are routed through this file.
 */

session_start();

// Include the Controller class
require_once "controller/UserController.php";

// Instantiate the Controller
$controller = new UserController();

// Determine the requested action from the URL (e.g., index.php?action=login)
// Default to 'home' if no action is specified
$action = $_GET['action'] ?? 'home';

// Basic Router: Call the appropriate controller method based on the action
switch ($action) {
    case 'login':
        $controller->login();
        break;
    case 'logout':
        $controller->logout();
        break;
    case 'theme':
        // Ensure a theme was selected and the user is logged in
        if (isset($_GET['theme']) && isset($_SESSION['username'])) {
            $controller->changeTheme($_GET['theme']);
        } else {
            // Redirect unauthorized theme change attempts
            header("Location: index.php");
        }
        break;
    default:
        // Default action is loading the home dashboard
        $controller->home();
        break;
}
?>
