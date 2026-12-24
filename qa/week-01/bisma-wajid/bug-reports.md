# Bug Reports - saucedemo.com

## BUG-01: Wrong-password error message is cut off in its red box
- **Steps to repeat:**
  1. Open saucedemo.com in Chrome (zoom 100%, window maximized).
  2. Type `standard_user` in Username.
  3. Type `wrong123` in Password.
  4. Click Login.
- **Expected result:** The full error message is shown in the red box and all lines can be read.
- **Actual result:** The login is blocked, but the message "Epic sadface: Username and password do not match any user in this service" is too long for the box. The first line ("Epic sadface: Username and") and the last line ("this service") are cut off at the top and bottom.
- **Severity:** Low
- **Screenshot:** ![bug 1](images/bug-01.png)

## BUG-02: problem_user sees the same dog picture for every product
- **Steps to repeat:**
  1. Open saucedemo.com in Chrome.
  2. Type `problem_user` in Username.
  3. Type `secret_sauce` in Password.
  4. Click Login.
  5. Look at the product pictures on the Products page.
- **Expected result:** Each product (Backpack, Bike Light, Bolt T-Shirt, Fleece Jacket) shows its own product picture.
- **Actual result:** All the products show the same picture of a dog holding a tennis ball. The names, descriptions and prices are correct.
- **Severity:** Medium
- **Screenshot:** ![bug 2](images/bug-02.png)
