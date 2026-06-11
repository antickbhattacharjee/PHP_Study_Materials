# Day 3: Arrays, Loops & Functions

Welcome to Day 3! Today we cover how to store multiple pieces of data (Arrays), how to iterate over them repeatedly (Loops), and how to package code into reusable blocks (Functions).

## Topics Covered
1. **Arrays** (Indexed, Associative, Multidimensional)
2. **Loops** (`for`, `while`, `do-while`, `foreach`)
3. **Functions** (Parameters, Return values)

---

## Theory 1: Arrays in Memory

An array is a data structure that allows you to store multiple values in a single variable.

*   **Indexed Arrays**: Use numeric keys (0, 1, 2...). Good for lists.
*   **Associative Arrays**: Use named string keys (e.g., 'name', 'age'). Good for key-value pairs, similar to a dictionary.

```mermaid
block-beta
  columns 4
  block:Title:4
    %% Title block
    T1["Indexed Array Memory Map: $colors = ['Red', 'Blue', 'Green']"]
  end
  space:4
  Key0["Index 0"] Value0("Red")
  Key1["Index 1"] Value1("Blue")
  Key2["Index 2"] Value2("Green")
```

---

## Theory 2: Differences Between Loops

Loops are used to execute the same block of code a specified number of times. Choosing the right loop depends on *what* you are trying to iterate over.

### Loop Comparison Table

| Loop Type | How it Works | Best Used For |
| :--- | :--- | :--- |
| **`for`** | Runs a specific number of times. You define the start, condition, and increment upfront. | When you know **exactly** how many times the loop should run (e.g., counting 1 to 10). |
| **`while`** | Checks a condition *before* running the code block. If false initially, it never runs. | When you want to loop **until a condition changes** (e.g., reading a file until the end is reached). |
| **`do-while`** | Runs the code block once *before* checking the condition. | When the code **MUST run at least once**, regardless of the condition (e.g., prompting a user for input). |
| **`foreach`** | Automatically loops through every item in an array. | When iterating over **Arrays or Objects**. No need to track index numbers. |

### Execution Flows

#### The `while` Loop vs `do-while` Loop

Notice how the `do-while` loop executes the action *before* the first condition check.

```mermaid
graph TD
    subgraph While Loop
        W_Start((Start)) --> W_Cond{Condition TRUE?}
        W_Cond -- Yes --> W_Exec[Execute Code]
        W_Exec --> W_Cond
        W_Cond -- No --> W_End((End))
    end

    subgraph Do-While Loop
        D_Start((Start)) --> D_Exec[Execute Code]
        D_Exec --> D_Cond{Condition TRUE?}
        D_Cond -- Yes --> D_Exec
        D_Cond -- No --> D_End((End))
    end
```

#### The `foreach` Loop
The easiest way to traverse arrays in PHP.

```mermaid
graph TD
    Start((Start)) --> Check{More items in Array?}
    Check -- Yes --> Extract[Extract current Key/Value]
    Extract --> Execute[Execute Code with Key/Value]
    Execute --> Next[Move internal pointer to next item]
    Next --> Check
    Check -- No --> End((Finish))
```

Explore the `.php` files in this directory to see these concepts in action!
