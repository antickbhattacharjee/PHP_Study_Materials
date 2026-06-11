# Day 10: Model-View-Controller (MVC) Architecture

Welcome to Day 10! The final day covers MVC, the industry-standard software design pattern for developing robust, scalable user interfaces. It divides the program logic into three interconnected elements to ensure a clean **Separation of Concerns**.

## Theory: The MVC Architecture

When you build applications without MVC (often called "Spaghetti Code"), your database queries, HTML design, and processing logic are all jumbled together in one file. This makes the code incredibly hard to read, test, and maintain as the project grows.

MVC solves this by separating responsibilities:

### 1. The Model (Data Layer)
The Model is the brain of the application. It represents your data structures and business rules.
*   **Responsibilities**: Querying the database, saving data, validating input, and returning results.
*   **Rule**: The Model should **NEVER** contain HTML or worry about how data is displayed to the user.

### 2. The View (Presentation Layer)
The View is what the user sees and interacts with.
*   **Responsibilities**: Rendering HTML, CSS, and UI elements.
*   **Rule**: The View should **NEVER** talk directly to the database or contain complex logic. It should only receive data from the Controller and display it.

### 3. The Controller (Logic/Routing Layer)
The Controller is the traffic cop. It acts as the intermediary between the user, the View, and the Model.
*   **Responsibilities**: Receiving user input (e.g., clicking a button or submitting a form), asking the Model to process the data, and deciding which View to load next based on the result.

---

## Data Flow Block Diagram

Here is how data flows through a typical MVC application when a user logs in:

```mermaid
graph TD
    User((User Browser)) -- "1. Submits Login Form (POST)" --> Router[index.php / Router]
    Router -- "2. Routes to appropriate Controller" --> Controller[UserController.php]
    
    Controller -- "3. Passes username/password" --> Model[User.php (Model)]
    Model -- "4. Queries Database" --> DB[(MySQL Database)]
    DB -- "5. Returns user data" --> Model
    
    Model -- "6. Returns True/False validation" --> Controller
    
    Controller -- "7. Selects Success View or Error View" --> View[login.php or home.php (View)]
    View -- "8. Renders HTML output" --> User
```

### Why use MVC?
1. **Teamwork**: A frontend developer can work on the `View` while a backend developer works on the `Model` simultaneously without stepping on each other's toes.
2. **Reusability**: You can change the entire UI (the View) without ever touching the core database logic (the Model).
3. **Maintainability**: Bugs are easier to find because logic is strictly categorized.

Explore the `.php` files in this directory to see a minimal, functional example of the MVC pattern!
