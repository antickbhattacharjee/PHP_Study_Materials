<?php
/**
 * Multidimensional Array: Student Marksheet Evaluation
 * Finds the highest total score in each semester across multiple students.
 */

// Define a complex multidimensional array for the marksheet
$marksheet = [
    "student 1" => [
        "sem 1" => [80,90,60],
        "sem 2" => [70,75,90]
    ],
    "student 2" => [
        "sem 1" => [80,96,30],
        "sem 2" => [78,73,80]
    ],
    "student 3" => [
        "sem 1" => [20,70,50],
        "sem 2" => [76,65,40]
    ]
];

$highest_sem_1 = 0;
$highest_sem_2 = 0;
$highest_sem_1_student = "";
$highest_sem_2_student = "";

// Loop through each student and their semesters
foreach ($marksheet as $student => $semesters) {
    // array_sum() easily calculates the sum of an array's values
    $sem_1_total = array_sum($semesters["sem 1"]);
    $sem_2_total = array_sum($semesters["sem 2"]);

    // Update highest for Semester 1
    if ($sem_1_total > $highest_sem_1) {
        $highest_sem_1 = $sem_1_total;
        $highest_sem_1_student = $student;
    }

    // Update highest for Semester 2
    if ($sem_2_total > $highest_sem_2) {
        $highest_sem_2 = $sem_2_total;
        $highest_sem_2_student = $student;
    }
}

// Display the results
echo "Highest total for Semester 1: " . $highest_sem_1 . " by " . $highest_sem_1_student . "<br>";
echo "Highest total for Semester 2: " . $highest_sem_2 . " by " . $highest_sem_2_student . "<br>";
?>