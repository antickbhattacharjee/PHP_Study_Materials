<?php
/**
 * Simple Quiz / Question Paper Simulator
 * This script displays a set of questions, evaluates user answers, and calculates a final score.
 */

// Simulating the user's answers to the questions
$q1 = "a";
$q2 = "b";
$q3 = "c";
$q4 = "d";
$q5 = "a";

// Displaying Question 1
echo "1. What is the capital of France?<br>";
echo "a) Paris<br>b) London<br>c) Berlin<br>d) Madrid<br><br>";

// Displaying Question 2
echo "2. What is 2 + 2?<br>";
echo "a) 3<br>b) 4<br>c) 5<br>d) 6<br><br>";

// Displaying Question 3
echo "3. What is the largest planet in our solar system?<br>";
echo "a) Earth<br>b) Mars<br>c) Jupiter<br>d) Saturn<br><br>";

// Displaying Question 4
echo "4. Who wrote 'Romeo and Juliet'?<br>";
echo "a) Charles Dickens<br>b) Mark Twain<br>c) William Shakespeare<br>d) Jane Austen<br><br>";

// Displaying Question 5
echo "5. What is the chemical symbol for water?<br>";
echo "a) H2O<br>b) CO2<br>c) O2<br>d) NaCl<br>";

// Define correct answers
$a1 = "a";
$a2 = "c";
$a3 = "d";
$a4 = "b";
$a5 = "a";

// Variable to track the final score
$score = 0;

// Evaluate Answer 1
switch($q1) {
    case $a1:
        $score++;
        break;
}

// Evaluate Answer 2
switch($q2) {
    case $a2:
        $score++;
        break;
}

// Evaluate Answer 3
switch($q3) {
    case $a3:
        $score++;
        break;
}

// Evaluate Answer 4
switch($q4) {
    case $a4:
        $score++;
        break;
}

// Evaluate Answer 5
switch($q5) {
    case $a5:
        $score++;
        break;
}

// Calculate and display final score and percentage
echo "<br>Your total score is: " . $score . " out of 5.";
echo "<br>Your percentage is: " . (($score/5) * 100) . "%";
?>