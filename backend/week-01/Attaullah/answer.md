# Week 1: Practice questions

## Part A: Short answers

**1. What is the difference between frontend and backend? Give one example of each from a hotel booking website.**
- **Frontend** is the visual part of a website that users see and interact with directly in their browser. Example: The search bar, room photos, and "Book Now" button on a hotel website.
- **Backend** is the behind-the-scenes part that runs on a server to process data and talk to the database. Example: Checking if a room is available on your chosen dates and saving your booking details.

**2. What is XAMPP, and why do we need Apache running?**
- **XAMPP** is a free software package that turns your computer into a local web server so you can build and test websites offline.
- **Apache** is the web server software inside XAMPP. We need it running because browsers cannot read PHP code on their own—Apache processes the PHP code and sends the output to your browser.

**3. What is a variable? Write one example in PHP.**
A variable is a named container used to store data (like text or numbers) so you can use or change it later in your program.

```php
\$hotelName = "Pearl Continental";
```

**4. What does `echo` do?**
`echo` is a PHP command used to display text, numbers, or variable values onto the webpage screen.

**5. What does the `.` (dot) do between two pieces of text in PHP?**
In PHP, the dot (`.`) is used to join (concatenate) two or more pieces of text together into one single string.

**6. What is the difference between `=` and `==`?**
- `=` is used to assign a value to a variable (e.g., `$x = 5;` puts 5 inside `$x`).
- `==` is used to compare two values to check if they are equal (e.g., `$x == 5` checks if `$x` is equal to 5).

**7. What is a loop used for? Give one real example.**
A loop is used to repeat the same block of code multiple times automatically until a condition is met.
Example: Displaying a list of 50 available hotel rooms on a search results page without writing the HTML code 50 separate times.

**8. What is an array? Write one example in PHP.**
An array is a special variable that can hold multiple values inside a single name instead of just one.

```php
\$cities = ["Islamabad", "Hunza", "Mardan"];
```

---

## Part B: Write the code

**9. Make 2 variables, `$name` and `$city`, and print: My name is Ali and I live in Mardan. (use your own name and city).**
```php
<?php
\$name = "Your Name";
\$city = "Your City";

echo "My name is " . \$name . " and I live in " . \$city . ".";
?>
```

**10. Make a variable `$age`. If it is 18 or more, print "Adult", otherwise print "Not adult".**
```php
<?php
\$age = 20;

if (\$age >= 18) {
    echo "Adult";
} else {
    echo "Not adult";
}
?>
```

**11. Use a `for` loop to print the numbers 1 to 10.**
```php
<?php
for (\$i = 1; \(i <= 10; \)i++) {
    echo \$i . "<br>";
}
?>
```

**12. Find the 3 mistakes in this code and write the fixed version:**
Mistakes:
1. Missing semicolon (`;`) at the end of line 2 (`$city = "Hunza"`).
2. Used `+` instead of `.` (dot) to join text on line 4.
3. Forgot the `$` sign in front of `city` on line 4.

Fixed version:
```php
<?php
\$city = "Hunza";
\$price = 4000;
echo "Stay in " . \$city;
?>
```
