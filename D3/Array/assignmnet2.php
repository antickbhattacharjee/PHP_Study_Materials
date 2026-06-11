<?php
/**
 * Multidimensional Array (3D Array) Example
 * Calculates total marks for students across different groups.
 */

// 3-dimensional array:
// 1st level: Schools/Groups
// 2nd level: Students
// 3rd level: Subject Marks
$marksheet = [
    [
        [80,75,98,72], // Student 1 in Group 1
        [91,75,69,86], // Student 2 in Group 1
        [58,66,78,98]  // Student 3 in Group 1
    ],
    [
        [77,86,87,95], // Student 1 in Group 2
        [59,68,78,96], // Student 2 in Group 2
        [100,95,77,82] // Student 3 in Group 2
    ]
];

$student_1_total = 0;
$student_2_total = 0;
$student_3_total = 0;

// Triple nested for loop to traverse the 3D array
for ($i=0; $i < count($marksheet); $i++) {
    for ($j=0; $j < count($marksheet[$i]); $j++) {
        for ($k=0; $k < count($marksheet[$i][$j]); $k++) {
            // Check which student we are processing based on index $j
            if ($j == 0) {
                $student_1_total += $marksheet[$i][$j][$k];
            } elseif ($j == 1) {
                $student_2_total += $marksheet[$i][$j][$k];
            } else {
                $student_3_total += $marksheet[$i][$j][$k];
            }
        }
    }
}

// Display results
echo "Student 1 Total Marks: " . $student_1_total . "<br>";
echo "Student 2 Total Marks: " . $student_2_total . "<br>"; 
echo "Student 3 Total Marks: " . $student_3_total . "<br>";

// Logic to determine the highest scorer overall
if($student_1_total > $student_2_total && $student_1_total > $student_3_total) {
    echo "Student 1 has the highest total marks: " . $student_1_total;
} elseif ($student_2_total > $student_1_total && $student_2_total > $student_3_total) {
    echo "Student 2 has the highest total marks: " . $student_2_total;
} else {
    echo "Student 3 has the highest total marks: " . $student_3_total;
}
?>