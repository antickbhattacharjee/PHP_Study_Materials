# Day 9: Web Security Basics

Welcome to Day 9! Security is paramount in web development. Today we cover two of the most common web vulnerabilities: Cross-Site Scripting (XSS) and SQL Injection, and more importantly, how to prevent them.

## Topics Covered
1. **Cross-Site Scripting (XSS)**
2. **Preventing XSS** (`htmlspecialchars()`)
3. **SQL Injection**
4. **Preventing SQL Injection** (Prepared Statements)

## Theory

### 1. Cross-Site Scripting (XSS)
XSS occurs when an application includes untrusted data in a web page without proper validation or escaping. If an attacker submits a script (e.g., `<script>alert('Hacked')</script>`), the browser will execute it.
* **Prevention**: Always use `htmlspecialchars($input, ENT_QUOTES, 'UTF-8')` before outputting user input. This converts special characters (like `<` and `>`) into HTML entities (like `&lt;` and `&gt;`), rendering them harmless.

### 2. SQL Injection
SQL Injection occurs when untrusted user input is directly concatenated into a database query string. An attacker can manipulate the input to change the query's logic (e.g., bypassing login by inputting `' OR '1'='1' -- `).
* **Prevention**: Never trust user input. Always use **Prepared Statements** (via `mysqli` or `PDO`). Prepared statements ensure that the database treats user input as data, not as executable SQL code.

Explore the `.php` files in this directory to see these attacks in action and learn how to secure your code against them!
