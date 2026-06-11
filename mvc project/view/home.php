<?php
/**
 * Home Dashboard View
 * Renders the main user interface. Variables like $_SESSION are available here.
 */

// Determine current theme
$theme = $_SESSION['theme'] ?? 'light';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
    <!-- Dynamic inline styling based on the active theme -->
    <style>
        body {
            background-color: <?= ($theme == 'dark') ? '#333' : '#fff' ?>;
            color: <?= ($theme == 'dark') ? '#fff' : '#000' ?>;
            font-family: Arial;
            text-align: center;
            padding: 20px;
        }
        a {
            color: <?= ($theme == 'dark') ? '#ff0' : '#00f' ?>;
            text-decoration: none;
            font-weight: bold;
            margin: 10px;
        }
    </style>
</head>
<body>
    <!-- Display greeting -->
    <h2>Welcome <?= htmlspecialchars($_SESSION['username'] ?? 'Guest') ?>!</h2>
    
    <!-- Conditional rendering based on authentication state -->
    <?php if (isset($_SESSION['username'])): ?>
        <!-- Theme selection routes through the Front Controller (action=theme) -->
        <a href="?action=theme&theme=dark">Dark Mode</a>
        <a href="?action=theme&theme=light">Light Mode</a><br><br>
        
        <!-- Logout routes through the Front Controller (action=logout) -->
        <a href="?action=logout">Logout</a>
    <?php else: ?>
        <!-- Login routes through the Front Controller (action=login) -->
        <a href="?action=login">Login</a>
    <?php endif; ?>
</body>
</html>