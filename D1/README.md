# Day 1: PHP Basics

Welcome to Day 1 of the PHP Coaching Curriculum!

## Topics Covered
1. **Introduction to PHP**
2. **Variables and Data Types**
3. **Constants**
4. **String Manipulation**
5. **Basic I/O & HTML Integration**

## Theory

### 1. Variables
In PHP, variables are used to store data. They start with a `$` sign, followed by the variable name.
* Example: `$name = "John";`

### 2. Data Types
PHP supports multiple data types including:
* `string` (text, e.g., "Hello")
* `integer` (whole numbers, e.g., 123)
* `float` (decimal numbers, e.g., 3.14)
* `boolean` (true or false values)

### 3. Constants
Constants are similar to variables except they cannot be changed or redefined once they are set. They are defined using the `define()` function.
* Example: `define("PI", 3.1416);`

### 4. String Manipulation
PHP provides numerous built-in functions to manipulate strings:
* `strlen()`: Gets the length of a string.
* `str_word_count()`: Counts the number of words in a string.
* `strrev()`: Reverses a string.
* `strpos()`: Finds the position of a specific word or character within a string.
* `str_replace()`: Replaces occurrences of a word within a string.

### 5. PHP in HTML
PHP code can be directly embedded into HTML pages. The PHP parser will only execute code that is wrapped between `<?php` and `?>` tags, returning the HTML to the browser.

Explore the `.php` files in this directory to see these concepts in action! Each file has been thoroughly commented to help you understand the logic line-by-line.
