<!--
PHP Loops Introduction

In PHP, there are several types of loops. Here are the 3 main ones:

1. For Loop: 
   Used when we know the number of iterations beforehand.
   It consists of three parts: initialization, condition, and increment/decrement.
   
   Components:
   - $i: This is the typical loop variable initialized and updated each iteration.
   - <=: Comparison operator to check if loop should continue.
   - ++: Increment operator to increase the value by 1.
   
   Syntax:
   for (initialization; condition; increment/decrement) {
       // code to be executed
   }

2. While Loop: 
   Used when we want to execute a block of code as long as a specified condition is true.
   The condition is evaluated *before* each iteration.
   
   Syntax:
   while (condition) {
       // code to be executed
       // (Don't forget to increment your counter!)
   }

3. Do-While Loop: 
   Similar to the while loop, but it guarantees that the code block will execute *at least once*.
   The condition is evaluated *after* the execution of the code block.
   
   Syntax:
   do {
       // code to be executed
   } while (condition);
-->