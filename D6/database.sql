--for creating database
CREATE DATABASE my_database;

--for using database
USE my_database;

--create table to store data with constraints
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY, --set primary key
    username VARCHAR(100) NOT NULL, --set name field
    email VARCHAR(100) NOT NULL UNIQUE, --set email field
    age INT NOT NULL --set age
);

--for selecting a row from table using id
select* from users where id = 1;

--Sub qurey WHERE
SELECT name FROM employees
WHERE salary > (SELECT AVG(salary) FROM employees);

--Sub query FROM
SELECT dept, avg_salary
FROM (
  SELECT department AS dept, AVG(salary) AS avg_salary
  FROM employees
  GROUP BY department
) AS dept_avg;

--for Inner-joins
SELECT orders.id, customers.name, orders.amount
FROM orders
INNER JOIN customers ON orders.customer_id = customers.id;

--for Left-joins
SELECT customers.name, orders.amount
FROM customers
LEFT JOIN orders ON customers.id = orders.customer_id;

--Full Outer join
SELECT a.id, a.name, b.salary
FROM employees a
LEFT JOIN salaries b ON a.id = b.emp_id

UNION

SELECT a.id, a.name, b.salary
FROM employees a
RIGHT JOIN salaries b ON a.id = b.emp_id;

--Self join
SELECT e.name AS employee, m.name AS manager
FROM employees e
LEFT JOIN employees m ON e.manager_id = m.id;

--Count Group by
SELECT department, COUNT(*) AS total_employees
FROM employees
GROUP BY department;

--Count Having
SELECT department, COUNT(*) AS total_employees
FROM employees
GROUP BY department
HAVING COUNT(*) > 5;

--SUM Group by
SELECT customer_id, SUM(amount) AS total_spent
FROM orders
GROUP BY customer_id;

--SUM having
SELECT customer_id, SUM(amount) AS total_spent
FROM orders
GROUP BY customer_id
HAVING SUM(amount) > 10000;

--AVG group by
SELECT department, AVG(salary) AS avg_salary
FROM employees
GROUP BY department;

--AVG having
SELECT department, AVG(salary) AS avg_salary
FROM employees
GROUP BY department
HAVING AVG(salary) > 50000;

--MIN group by
SELECT department, MIN(salary) AS min_salary
FROM employees
GROUP BY department;

--MIN having
SELECT department, MIN(salary) AS min_salary
FROM employees
GROUP BY department
HAVING MIN(salary) >= 30000;

--MAX group by
SELECT department, MAX(salary) AS max_salary
FROM employees
GROUP BY department;

--MAX having
SELECT department, MAX(salary) AS max_salary
FROM employees
GROUP BY department
HAVING MAX(salary) < 100000;

--UNION
SELECT name FROM students
UNION
SELECT name FROM teachers;

--INTERSECT
SELECT name FROM students
INTERSECT
SELECT name FROM teachers;

--Create VIEW
CREATE VIEW high_salary_employees AS
SELECT name, salary FROM employees
WHERE salary > 50000;

--SELECT FROM VIEW
SELECT * FROM high_salary_employees;

--INDEX one col
CREATE INDEX idx_student_name ON students(name);

--Index multi col
CREATE INDEX idx_name_email ON students(name, email);

--UNIQUE INDEX
CREATE UNIQUE INDEX idx_unique_email ON students(email);

--DROP INDEX
DROP INDEX idx_student_name ON students;

--VIEW INDEX ON TABLE
SHOW INDEX FROM students;

--Transaction - ATOMICITY
-- Start a transaction
BEGIN;

-- Sample transactional operations
UPDATE accounts SET balance = balance - 1000 WHERE id = 1;
UPDATE accounts SET balance = balance + 1000 WHERE id = 2;

-- Commit the transaction
COMMIT;
--or
-- Rollback if something goes wrong
ROLLBACK;

--Transaction - CONSISTENCY
BEGIN;

-- Only transfer if balance is sufficient
UPDATE accounts
SET balance = balance - 500
WHERE id = 1 AND balance >= 500;

UPDATE accounts
SET balance = balance + 500
WHERE id = 2;

COMMIT;
-- Ensures total amount remains same → consistent state

--Transaction - ISOLATION
-- Session 1
BEGIN;
SELECT * FROM accounts WHERE id = 1 FOR UPDATE;

-- Session 2 (will wait until Session 1 commits/rollbacks)
BEGIN;
UPDATE accounts SET balance = balance + 100 WHERE id = 1;

--Transaction - DURABILITY
BEGIN;

UPDATE accounts SET balance = balance - 100 WHERE id = 1;
UPDATE accounts SET balance = balance + 100 WHERE id = 2;

COMMIT;
-- Power loss or crash? Data is still saved after COMMIT.
