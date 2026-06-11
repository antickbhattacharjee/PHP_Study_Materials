# Day 6: Database Operations (CRUD)

Welcome to Day 6! In this module, we connect PHP to a MySQL database and perform fundamental operations: Create, Read, Update, and Delete (CRUD).

## Topics Covered
1. **Database Connection** (Using `mysqli`)
2. **Create (Insert)** (Inserting data into tables)
3. **Read (Select)** (Fetching and displaying data)
4. **Update** (Modifying existing records)
5. **Delete** (Removing records)
6. **Prepared Statements** (Secure way to interact with databases)

## Theory

### 1. Database Connection
To interact with a MySQL database, PHP needs to establish a connection using the `mysqli` object.
* Required parameters: Hostname (usually `localhost`), Username, Password, Database Name.
* Example: `$conn = new mysqli($host, $user, $pass, $db);`

### 2. CRUD Operations
* **Create**: Use the SQL `INSERT INTO` statement.
* **Read**: Use the SQL `SELECT` statement. PHP uses `fetch_assoc()` to read rows one by one.
* **Update**: Use the SQL `UPDATE` statement. Always use a `WHERE` clause!
* **Delete**: Use the SQL `DELETE` statement. Always use a `WHERE` clause!

### 3. Prepared Statements
When accepting user input from forms, direct insertion into SQL queries can lead to **SQL Injection**. Prepared statements protect against this by separating the SQL logic from the data.
* `prepare()`: Prepares the SQL statement.
* `bind_param()`: Binds the variables to the parameters (represented by `?`).
* `execute()`: Runs the query securely.
* `password_hash()` / `password_verify()`: Securely store and verify passwords.

Explore the `.php` files to see these CRUD operations and a complete login/registration assignment!
