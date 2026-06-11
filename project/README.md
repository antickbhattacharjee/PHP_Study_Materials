# PHP Projects Collection

This folder contains standalone practical projects built using the concepts covered in the coaching repository (D1 - D10).

## Projects Included

1. **Rock Paper Scissors (`rock_paper_scissor.php`)**:
   *   A simple browser-based game.
   *   Demonstrates form handling, array manipulation (`array_rand()`), and conditional logic.

2. **ATM Simulator (`ATM/atm.php`)**:
   *   A session-based banking simulator.
   *   Demonstrates state management across multiple actions (Deposit, Withdraw, Check Balance).
   *   Uses a hardcoded multi-dimensional array as a simulated database.

3. **Database Banking System (`test/`)**:
   *   A more advanced banking simulator that relies on a MySQL database (`students` database, `banking` table).
   *   `login.php`: HTML frontend for authentication.
   *   `auth.php`: Backend logic to verify credentials against the database.
   *   `banking.php`: The dashboard where users can view balance and perform transactions using `UPDATE` SQL queries.
