# Week 2 Practice Questions

### 1. Why do we write functions? Give 2 reasons.
1. **Code Reusability:** Write logic once and reuse it multiple times instead of copying and pasting the same code.
2. **Organization & Readability:** Breaks a large program into smaller, named blocks that are easier to read, test, and fix.

### 2. What does `return` do in a function?
`return` immediately stops the function from running and sends a final value back to the place where the function was called, so it can be stored in a variable or printed.

### 3. What is the difference between `$_GET` and `$_POST`? When would you use each?
* **`$_GET`** sends data visibly inside the URL query string (e.g., `?city=Mardan`). Use it for search queries, filters, or sharing links to specific pages.
* **`$_POST`** sends data hidden inside the HTTP request body. Use it for sensitive information (passwords), login forms, or submitting larger amounts of data.

### 4. Why must we check form input before using it?
Users might leave required fields blank, enter the wrong data type (like text instead of numbers), or submit malicious code. Checking input prevents errors, broken calculations, and security vulnerabilities.

### 5. What does `htmlspecialchars()` protect against?
It protects against **Cross-Site Scripting (XSS)** attacks by converting special HTML characters (like `<`, `>`, and `"`) into safe plain-text entities so malicious scripts cannot execute in the browser.

### 6. Write a function `fullName($first, $last)` that returns both names joined with a space.
```php
<?php
function fullName(\(first,\)last) {
    return \(first . " " . \)last;
}
?>
```
