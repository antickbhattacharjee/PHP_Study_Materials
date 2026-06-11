<?php
/**
 * Student Grades System
 * Uses an associative array to store and evaluate marks for multiple subjects.
 */

// Define an associative array where keys are subjects and values are marks
$subjectsMarks = [
    "Maths" => 80,
    "Science" => 90,
    "English" => 75,
    "History" => 60,
    "Geography" => 70
];

// Initialize total marks counter
$totalMarks = 0;

// Iterate through the array to sum up the marks
foreach ($subjectsMarks as $subject => $marks) {
    echo "Marks for " . $subject . " is: " . $marks . "<br>";
    $totalMarks += $marks; // Add each subject's mark to the total
}

echo "Total Marks: " . $totalMarks . "<br>";

// Calculate average using the count() function to dynamically get the number of subjects
$subjectCount = count($subjectsMarks);
// Ternary operator prevents division by zero
$averageMarks = ($subjectCount > 0) ? ($totalMarks / $subjectCount) : 0;
// round() restricts the average to 2 decimal places
echo "Average Marks: " . round($averageMarks, 2) . "<br>";

// Evaluate the average to determine the final grade
if ($averageMarks >= 90) {
    echo "Grade: A+";
} elseif ($averageMarks >= 80) {
    echo "Grade: A";
} elseif ($averageMarks >= 70) {
    echo "Grade: B";
} elseif ($averageMarks >= 60) {
    echo "Grade: C";
} elseif ($averageMarks >= 50) {
    echo "Grade: D";
} else {
    echo "Grade: F";
}

?>