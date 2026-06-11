# Day 8: Object-Oriented Programming (OOP)

Welcome to Day 8! Today we transition from Procedural PHP (writing lines of code sequentially) to Object-Oriented Programming (OOP). OOP is a paradigm that organizes code into "Objects" that contain both data (properties) and behavior (methods).

## The Four Pillars of OOP

OOP is built upon four fundamental principles. Understanding these is critical to mastering modern software design.

### 1. Encapsulation (Data Hiding)
Encapsulation is the practice of bundling data (properties) and the methods that operate on that data into a single unit (the Class), while restricting direct access to some of the object's components.

We use **Access Modifiers** to enforce this boundary:

```mermaid
classDiagram
    class BankAccount {
        +String accountHolder (Public)
        #String routingNumber (Protected)
        -Float balance (Private)
        +deposit(amount)
        +getBalance()
    }
    note for BankAccount "Public: Anyone can access\nProtected: Class + Children can access\nPrivate: Only this specific class can access"
```

*By making `$balance` private, external code cannot accidentally set the balance to a negative number. It MUST go through the public `deposit()` method, which can contain validation logic.*

### 2. Inheritance (Code Reuse)
Inheritance allows a new class (Child/Subclass) to adopt the properties and methods of an existing class (Parent/Superclass). This prevents code duplication.

```mermaid
graph TD
    Animal[Animal Class <br/> +eat() +sleep()] --> Dog[Dog Class <br/> +bark()]
    Animal --> Cat[Cat Class <br/> +meow()]
    
    note1[Dog inherits eat and sleep, <br/> and adds bark] -.- Dog
```
*(Note: PHP supports Single Inheritance natively. A class can only `extend` one parent. To share code across multiple unrelated classes, PHP uses `Traits`).*

### 3. Polymorphism (Many Forms)
Polymorphism allows objects of different classes to be treated as objects of a common superclass. It also allows a child class to provide its own unique implementation of a method defined by its parent.

*   **Method Overriding**: A child class redefines a method from its parent.
*   **Method Overloading**: Using magic methods like `__call()` in PHP to allow a method to accept different numbers of parameters.

```mermaid
graph TD
    Shape[Shape <br/> +calculateArea()] --> Circle[Circle <br/> +calculateArea: πr²]
    Shape --> Square[Square <br/> +calculateArea: w*h]
```
*If you have a list of `Shape` objects, you can call `calculateArea()` on all of them without knowing if they are Circles or Squares. The correct method executes automatically.*

### 4. Abstraction (Simplifying Complexity)
Abstraction hides complex implementation details and only shows the essential features of an object. 

*   **Abstract Classes**: A class that has partial implementation but requires child classes to fill in the missing pieces (abstract methods). It cannot be instantiated directly.
*   **Interfaces**: A strict contract. An interface contains NO implementation, only method signatures. Any class that `implements` the interface MUST write the code for those methods.

| Feature | Abstract Class (`abstract`) | Interface (`interface`) |
| :--- | :--- | :--- |
| **Implementation** | Can contain actual code (concrete methods) AND abstract methods. | Cannot contain any actual code, only method signatures. |
| **Properties** | Can define properties (variables). | Cannot define properties. |
| **Inheritance** | A class can `extend` only **ONE** abstract class. | A class can `implements` **MULTIPLE** interfaces. |
| **Purpose** | Establishing a core identity ("A Dog *is an* Animal"). | Defining capabilities ("A Dog *can be* Walker, Barker"). |

Explore the `.php` files in this directory and its `Assignment` subfolder for practical implementations of these concepts!
