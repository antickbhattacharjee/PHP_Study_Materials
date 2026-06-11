# Day 5: State Management & UI Integration

Welcome to Day 5! Today we focus on managing state in a stateless protocol (HTTP) using Sessions and Cookies in PHP.

## Topics Covered
1. **Cookies** (`setcookie()`, `$_COOKIE`)
2. **Sessions** (`session_start()`, `$_SESSION`, `session_destroy()`)
3. **Theme Integration** (Storing user preferences)
4. **Login Validation** (Basic authentication flow)

## Theory

### 1. Cookies
Cookies are small files stored on the client's computer. They are primarily used to remember user preferences.
* Set a cookie using `setcookie(name, value, expire, path)`. 
* Retrieve a cookie using the `$_COOKIE` superglobal array.
* To delete a cookie, set its expiration time to a time in the past.

### 2. Sessions
Sessions are a way to store information (in variables) to be used across multiple pages. Unlike cookies, the data is stored on the server.
* Always call `session_start()` at the very beginning of your PHP script before any HTML or output.
* Store variables in the `$_SESSION` associative array.
* Use `session_destroy()` to remove all session data, typically on logout.

### 3. State-Driven UI
Using cookies and sessions, we can customize a user's experience. For example, storing a preferred "dark" or "light" theme in a cookie, and applying it dynamically on page load.

Explore the `.php` files in this directory to see how cookies, sessions, and login flows are implemented!
