# Day 4: Forms & Superglobals

Welcome to Day 4! Today we learn how PHP handles user input through HTML forms and how to manage data across requests using PHP superglobals.

## Topics Covered
1. **Forms Handling** (`GET` vs `POST` methods)
2. **Superglobals** (`$_GET`, `$_POST`, `$_REQUEST`, `$_SERVER`)
3. **Form Validation** (Required fields, Email, Mobile, Number validation)
4. **Basic Security** (Cross-Site Scripting (XSS) Prevention, SQL Injection Intro)

## Theory

### 1. PHP Superglobals
Superglobals are built-in variables that are always available in all scopes.
* `$_GET`: An array of variables passed to the current script via the URL parameters.
* `$_POST`: An array of variables passed to the current script via the HTTP POST method.
* `$_REQUEST`: An array containing data from `$_GET`, `$_POST`, and `$_COOKIE`.
* `$_SERVER`: An array containing information such as headers, paths, and script locations.

### 2. Forms Handling
PHP can capture data submitted by HTML forms. 
* Use `method="GET"` for non-sensitive data (e.g., search queries) since parameters are visible in the URL.
* Use `method="POST"` for sensitive data (e.g., passwords, long text) as it sends data in the HTTP body.

### 3. Form Validation
Never trust user input. Always validate data:
* Use `empty()` to check if a required field was left blank.
* Use `filter_var()` to validate specific formats like emails (`FILTER_VALIDATE_EMAIL`) or integers (`FILTER_VALIDATE_INT`).
* Use `preg_match()` for custom Regular Expressions, such as phone number validation.

### 4. Basic Security (XSS)
Cross-Site Scripting (XSS) happens when an application includes untrusted data in a web page without proper validation or escaping.
* **Prevention**: Always use `htmlspecialchars()` to convert special characters to HTML entities before outputting user data.

Explore the `.php` files in this directory to see form submissions and validations in action!
