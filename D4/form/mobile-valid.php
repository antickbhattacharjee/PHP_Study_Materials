<?php
/**
 * Mobile Number Validation using Regular Expressions
 */

$mobileErr = "";
$mobile = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["mobile"])) {
        $mobileErr = "Mobile number is required";
    } else {
        $mobile = $_POST["mobile"];
        
        // Regular expression for validating Indian mobile numbers
        // ^[6789] means the string must start with 6, 7, 8, or 9
        // [0-9]{9}$ means the next 9 characters must be digits (total 10)
        if (!preg_match("/^[6789][0-9]{9}$/", $mobile)) {
            $mobileErr = "Invalid mobile number. Must be 10 digits & start with 7, 8, or 9";
        }
    }
    
    // If no errors, output success
    if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($mobileErr)) {
        echo "<h3 style='color: green;'>Valid Mobile Number: $mobile</h3>";
    }
}
?>

<h2>PHP Mobile Number Validation</h2>

<form method="post" action="">
    <span style="color: red;"><?php echo $mobileErr; ?></span><br>
    <!-- htmlspecialchars() prevents XSS when echoing data back into the input field -->
    Mobile Number: <input type="text" name="mobile" value="<?php echo htmlspecialchars($mobile); ?>">
    <input type="submit" value="Validate">
</form>