<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP in HTML</title>
</head>
<body>
    <h1>Welcome to PHP</h1>
    
    <!-- 
      You can embed PHP code anywhere inside HTML. 
      Here, we use it to dynamically generate the current date. 
    -->
    <p>Today's date is: 
        <?php 
            // The date() function formats a local date and time.
            // 'd' = day, 'm' = month, 'y' = 2-digit year.
            echo date('d-m-y'); 
        ?>
    </p>
</body>
</html>