<?php
/**
 * Max and Min Value Finder
 * This script finds the maximum and minimum among four variables using nested conditionals.
 */

// Define four variables to compare
$a = 100;
$b = 200;
$c = 500;
$d = 10;

// Logic: Check if $a is the maximum
if ($a > $b && $a > $c && $a > $d) {
    // If $a is max, find the minimum among the rest
    if ($b < $c && $b < $d) {
        echo "$a is maximum and $b is minimum";
    }
    elseif ($c < $b && $c < $d) {
        echo "$a is maximum and $c is minimum";
    }
    else {
        echo "$a is maximum and $d is minimum";
    }
}
// Logic: Check if $b is the maximum
elseif ($b > $a && $b > $c && $b > $d) {
    // If $b is max, find the minimum among the rest
    if ($a < $c && $a < $d) {
        echo "$b is maximum and $a is minimum";
    }
    elseif ($c < $a && $c < $d) {
        echo "$b is maximum and $c is minimum";
    }
    else {
        echo "$b is maximum and $d is minimum";
    }
}
// Logic: Check if $c is the maximum
elseif ($c > $a && $c > $b && $c > $d) {
    // If $c is max, find the minimum among the rest
    if ($a < $b && $a < $d) {
        echo "$c is maximum and $a is minimum";
    }
    elseif ($b < $a && $b < $d) {
        echo "$c is maximum and $b is minimum";
    }
    else {
        echo "$c is maximum and $d is minimum";
    }
}
// Logic: If none of the above, $d must be the maximum
else {
    // If $d is max, find the minimum among the rest
    if ($a < $b && $a < $c) {
        echo "$d is maximum and $a is minimum";
    }
    elseif ($b < $a && $b < $c) {
        echo "$d is maximum and $b is minimum";
    }
    else {
        echo "$d is maximum and $c is minimum";
    }
}
?>