# Day 7: File Handling

Welcome to Day 7! Today we explore how PHP interacts with the file system on the server, allowing you to read, write, append, and delete files.

## Topics Covered
1. **Writing to Files** (`w` mode)
2. **Appending to Files** (`a` mode)
3. **Reading Files** (`r` mode, `fread()`, `fgets()`)
4. **Deleting Files** (`unlink()`)

## Theory

### 1. Opening and Closing Files
* Use `fopen($filename, $mode)` to open a file. The `$mode` determines what you can do (read, write, append).
* Always use `fclose($file)` to close the file and release server resources when you're done.

### 2. File Modes
* `w` (Write): Opens a file for write-only. Erases the contents of the file or creates a new file if it doesn't exist.
* `a` (Append): Opens a file for write-only. Preserves existing content and appends new data to the end. Creates a new file if it doesn't exist.
* `r` (Read): Opens a file for read-only. File pointer starts at the beginning.

### 3. Reading File Contents
* `fread($file, filesize)`: Reads the entire file into a string.
* `fgets($file)`: Reads a single line from the file. Often used in a `while` loop to read line by line.
* `file_exists($filename)`: Always check if a file exists before trying to read or delete it!

### 4. Deleting Files
* Use the `unlink($filename)` function to permanently delete a file from the server.

Explore the `.php` files in this directory to see basic file handling operations and assignments that incorporate HTML forms!
