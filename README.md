# PHP Study Materials

Welcome to the **PHP Study Materials** repository! This comprehensive coaching curriculum is designed to take you from the absolute basics of PHP programming to advanced architectural patterns like MVC.

---

## 🚀 How PHP Works

Unlike HTML, CSS, or JavaScript (which run in the user's browser), PHP is a **Server-Side Scripting Language**. 

```mermaid
sequenceDiagram
    participant User as Web Browser (Client)
    participant Server as Web Server (Apache/Nginx)
    participant PHP as PHP Engine
    participant DB as MySQL Database
    
    User->>Server: 1. HTTP Request (e.g., index.php)
    Server->>PHP: 2. Forward .php file for processing
    PHP->>DB: 3. (Optional) Query Data
    DB-->>PHP: 4. Return Data
    PHP-->>Server: 5. Generate final HTML output
    Server-->>User: 6. HTTP Response (HTML/CSS/JS)
```

1. **Request**: The user types a URL and sends an HTTP request to the server.
2. **Processing**: The web server sees the `.php` extension and passes the file to the PHP interpreter.
3. **Execution**: PHP executes the code. It might do calculations, read files, or talk to a database.
4. **Response**: PHP outputs raw HTML. The server sends this HTML back to the user's browser. **The user never sees the raw PHP code.**

---

## 📚 Curriculum Roadmap

Follow the directories sequentially to build your knowledge step-by-step. Each directory contains detailed theory, practical examples, and line-by-line comments.

*   **[D1: Basics](./D1)** - Variables, Data Types, and Operators.
*   **[D2: Logic & Flow](./D2)** - `if/else` conditions, `switch` statements, and logic trees.
*   **[D3: Arrays & Functions](./D3)** - Data structures, memory maps, and loop comparisons (`for`, `while`, `do-while`, `foreach`).
*   **[D4: Forms & Superglobals](./D4)** - Handling user input via `$_GET` and `$_POST`.
*   **[D5: State Management](./D5)** - Remembering users with Sessions and Cookies.
*   **[D6: Database CRUD](./D6)** - Connecting to MySQL (`mysqli`), creating, reading, updating, and deleting data.
*   **[D7: File Handling](./D7)** - Uploading, reading, and writing files to the server.
*   **[D8: OOP (Object-Oriented Programming)](./D8)** - The 4 Pillars of OOP, Classes, Objects, Inheritance, and Interfaces.
*   **[D9: Web Security](./D9)** - Preventing Cross-Site Scripting (XSS) and SQL Injection.
*   **[D10: MVC Architecture](./D10)** - Structuring applications using the Model-View-Controller pattern.

---

## 🛠️ Advanced Projects

After completing the core curriculum, explore the standalone practical implementations:

*   **[Project Collection](./project)** - Practical applications like ATM simulators, Banking database systems, and games.
*   **[Complete MVC Project](./mvc%20project)** - A full, router-driven MVC application demonstrating proper separation of concerns.
*   **[Themes](./theme)** - HTML themes ready for PHP backend integration.
