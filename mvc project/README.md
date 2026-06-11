# Complete MVC Project Implementation

This folder contains a complete, robust implementation of the Model-View-Controller (MVC) architectural pattern in PHP.

## Architecture Deep Dive

This project demonstrates how the theory of MVC translates into a real folder structure.

```mermaid
graph LR
    subgraph Client
        Browser[Web Browser]
    end

    subgraph Application
        Router[index.php<br/>Front Controller]
        
        subgraph Controllers
            UC[UserController.php]
        end
        
        subgraph Models
            UM[User.php<br/>Data Logic]
        end
        
        subgraph Views
            Home[home.php]
            Login[login.php]
        end
    end

    Browser -- "HTTP Request" --> Router
    Router -- "Instantiates" --> UC
    UC -- "Validates Data" --> UM
    UM -. "Returns Status" .-> UC
    UC -- "Loads HTML" --> Views
    Views -- "HTTP Response" --> Browser
```

## Structure Breakdown

### 1. The Front Controller (`index.php`)
In modern MVC frameworks (like Laravel or Symfony), all traffic is directed to a single entry point, usually called `index.php`. 
*   This file acts as a **Router**. It looks at the URL parameters (e.g., `?action=login`) and decides which internal Controller should handle the request.
*   This centralizes application startup, session management, and configuration.

### 2. The Controller (`controller/UserController.php`)
Contains the application flow logic.
*   **Action Methods**: Methods like `login()`, `logout()`, and `home()` correspond to specific actions the user wants to take.
*   **State Management**: It manages `$_SESSION` to keep the user logged in and uses `setcookie()` to remember the user's theme preference across sessions.

### 3. The Model (`model/User.php`)
Simulates the database connection and business logic.
*   The controller asks the model: "Are these credentials valid?". The model checks its data source (in this case, hardcoded properties, but typically a MySQL database) and returns `true` or `false`.

### 4. The View (`view/`)
Contains the presentation layer (HTML).
*   `home.php`: The dashboard view shown after login. Notice how it uses small inline PHP tags `<?= $var ?>` purely for echoing data provided by the session/controller, without performing complex queries.
*   `login.php`: The HTML form.

## Key Concepts Demonstrated
*   **Routing**: The `index.php` uses a `switch` statement to act as a router.
*   **Separation of Concerns**: HTML is strictly in the `view` folder, data logic is strictly in the `model`, and routing/flow is strictly in the `controller`.
