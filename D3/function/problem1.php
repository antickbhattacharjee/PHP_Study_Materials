<?php
/**
 * Mock Login System using Functions
 * Demonstrates how to authenticate a user by checking against an array of profiles.
 */

// Step 1: Static student data (array of associative arrays)
$students = [
    [
        "name" => "Anshu Verma",
        "email" => "anshu@gmail.com",
        "id" => "S101",
        "password" => "pass123"
    ],
    [
        "name" => "Riya Sen",
        "email" => "riya.sen@gmail.com",
        "id" => "S102",
        "password" => "abc456"
    ],
    [
        "name" => "Rahul Roy",
        "email" => "rahul.roy@gmail.com",
        "id" => "S103",
        "password" => "rahul@789"
    ],
    [
        "name" => "Sneha Das",
        "email" => "sneha.das@gmail.com",
        "id" => "S104",
        "password" => "sneha@321"
    ]
];

// Step 2: Static input (simulated user input from a form)
$inputId = "S103";
$inputPassword = "rahul@789";

// Step 3: Function to match credentials
function verifyCredentials($id, $pass, $students) {
    // Loop through all registered students
    foreach ($students as $student) {
        // If both ID and password match, return the student profile array
        if ($student["id"] === $id && $student["password"] === $pass) {
            return $student;
        }
    }
    // If no match is found after the loop finishes, return null
    return null;
}

// Step 4: Call function and show output
$matchedStudent = verifyCredentials($inputId, $inputPassword, $students);

if ($matchedStudent) {
    // Authentication Successful
    echo "Login Successful!<br>";
    echo "Student Profile:<br>";
    echo "Name: " . $matchedStudent["name"] . "<br>";
    echo "Email: " . $matchedStudent["email"] . "<br>";
    echo "ID: " . $matchedStudent["id"] . "<br>";
} else {
    // Authentication Failed
    echo "Invalid ID or Password. Access Denied.";
}

?>
