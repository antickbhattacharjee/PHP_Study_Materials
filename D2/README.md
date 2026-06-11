# Day 2: Logic & Flow (Conditional Statements)

Welcome to Day 2! Today we learn how to make our programs "think" by executing different blocks of code based on specific conditions.

## Topics Covered
1. **`if` / `elseif` / `else` Statements**
2. **`switch` Statements**
3. **Logical Operators (`&&`, `||`, `!`)**

## Theory: The Conditional Tree

Conditional statements act as forks in the road for your code's execution path.

### 1. `if / elseif / else` structure
Use this when you have complex, dynamic conditions (e.g., checking if a number is greater than another, or evaluating multiple different variables).

```mermaid
graph TD
    Start((Start)) --> Check1{Is Condition 1 TRUE?}
    
    Check1 -- Yes --> Block1[Execute Block 1]
    Block1 --> Finish((End))
    
    Check1 -- No --> Check2{Is Condition 2 TRUE?}
    Check2 -- Yes --> Block2[Execute Block 2]
    Block2 --> Finish
    
    Check2 -- No --> Block3[Execute Default Else Block]
    Block3 --> Finish
```

### 2. `switch` structure
Use a `switch` statement when you are comparing a **single variable** against **many exact values**. It is often cleaner and slightly faster than a long chain of `if/elseif` statements.

```mermaid
graph TD
    Start((Start)) --> Eval[Evaluate Variable 'X']
    Eval --> Case1{Is X == Value 1?}
    
    Case1 -- Yes --> Exec1[Execute Case 1]
    Exec1 --> Break1[break;]
    Break1 --> Finish((End))
    
    Case1 -- No --> Case2{Is X == Value 2?}
    Case2 -- Yes --> Exec2[Execute Case 2]
    Exec2 --> Break2[break;]
    Break2 --> Finish
    
    Case2 -- No --> Def[Execute Default Case]
    Def --> Finish
```

> [!WARNING]
> **The Importance of `break;`**
> In a `switch` statement, if you forget to include `break;` at the end of a case, PHP will continue executing the code in the *next* case, even if the condition doesn't match! This is called "fall-through".

### Comparison: When to use which?

| Feature | `if / elseif` | `switch` |
| :--- | :--- | :--- |
| **Best Used For** | Complex logic, ranges (`x > 10`), multiple variables. | Single variable checked against specific, exact values. |
| **Readability** | Can get messy if there are many conditions. | Very clean and organized for lists of options. |
| **Speed** | Evaluates conditions sequentially. | Often optimized by the engine via jump tables. |
