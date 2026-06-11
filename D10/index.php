<?php
/**
 * MVC Entry Point (Front Controller)
 * This is the first file loaded by the user. It delegates the request to the appropriate Controller.
 */

// Include the Controller class file
require_once 'controller/UserController.php';

// Instantiate the Controller
$controller = new UserController();

// Call the default action (login)
$controller->login();
?>
