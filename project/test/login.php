<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ATM Login</title>
    <!-- Note: Ensure banking.css exists in the same directory -->
    <link rel="stylesheet" href="banking.css">
</head>
<body class="front">
    
    <h1>ATM Login</h1>
    
    <!-- 
    The form submits data via POST to auth.php.
    auth.php handles the backend authentication against the database.
    -->
    <form method="POST" action="auth.php">
        <label>Your ID</label>
        <input type="text" name="id" required><br>
        
        <label> Your Password</label>
        <!-- type="password" obscures the input characters -->
        <input type="password" name="pass" required><br>
        
        <button type="submit" name="login">Submit</button>
    </form>
  
</body>
</html>