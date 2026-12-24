# Week 1 - QA - Bisma

I tested the login page of saucedemo.com in Chrome on a Windows laptop. I ran 6 test cases (valid logins, logout, empty password, wrong password and empty fields) and logged in with the different users.
I found 2 bugs: the wrong-password error message is cut off in its box, and problem_user sees the same dog picture for every product.

---

## 1. Test Cases - saucedemo.com Login Page

|ID|Title|Steps|Expected result|Actual result|Pass/Fail|
|-|-|-|-|-|-|
|TC-01|Login with correct user|1. Open site 2. Type standard\_user 3. Type secret\_sauce 4. Click Login|Products page opens|Products page opened|pass|
|TC-02|Login with another valid user|1. Open site 2. Type visual\_user 3. Type secret\_sauce 4. Click Login|Products page opens|Products page opened|pass|
|TC-03|Log out after login|1. Log in as standard\_user 2. Open menu 3. Click Logout|Login page shows|Login page shown|pass|
|TC-04|Empty password|1. Open site 2. Type standard\_user 3. Leave password empty 4. Click Login|Error: Password is required|Password is required|pass|
|TC-05|Wrong password|1. Open site 2. Type standard\_user 3. Type wrong123 4. Click Login|Error: username and password do not match|Username and password do not match any user in this service|pass|
|TC-06|Empty username and password|1. Open site 2. Leave both empty 3. Click Login|Error: Username is required|Username is required|pass|

---

## 2. Bug Reports - saucedemo.com

### BUG-01: Wrong-password error message is cut off in its red box
- **Steps to repeat:**
  1. Open saucedemo.com in Chrome (zoom 100%, window maximized).
  2. Type `standard_user` in Username.
  3. Type `wrong123` in Password.
  4. Click Login.
- **Expected result:** The full error message is shown in the red box and all lines can be read.
- **Actual result:** The login is blocked, but the message "Epic sadface: Username and password do not match any user in this service" is too long for the box. The first line ("Epic sadface: Username and") and the last line ("this service") are cut off at the top and bottom.
- **Severity:** Low
- **Screenshot:** ![bug 1](images/bug-01.png)

### BUG-02: problem_user sees the same dog picture for every product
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

---

## 3. Software Testing - Short Answers

### Part A

**1. What is software testing?**
Software testing is checking a program to find bugs and make sure it works as expected before users use it.

**2. What is a bug?**
A bug is a mistake in software that makes it behave wrongly.
Example: In WhatsApp, a message shows as "sent" but the other person never receives it.

**3. Why is it better to find a bug before users see it?**
Fixing a bug early is cheaper and faster, and users don't lose trust, data or money because of it.

**4. Types of testing**
- **Functional testing:** checks that features work. Example: Clicking "Add to Cart" actually adds the item.
- **UI testing:** checks how the screen looks. Example: A button is cut off or text overlaps the image.
- **Usability testing:** checks how easy the app is to use. Example: A new user can't find the "Logout" button.
- **Compatibility testing:** checks that it works on different browsers, devices and OS. Example: A website works on Chrome but breaks on Safari.

**5. Parts of a test case**
Test Case ID, Title, Preconditions, Test Steps, Test Data, Expected Result, Actual Result, Status (Pass/Fail).

**6. Parts of a bug report**
Bug ID, Title, Steps to Reproduce, Expected Result, Actual Result, Severity, Environment (browser/device/OS), Screenshot or attachment.

**7. What does severity mean?**
Severity means how badly a bug affects the working of the software.
A "Pay" button that doesn't work is more severe than a spelling mistake, because users cannot complete a purchase.

### Part B

**8. Five things to try on a login page**
1. Valid username and valid password (should log in).
2. Valid username and wrong password (should show an error).
3. Empty username and password fields (should show a required-field message).
4. Very long text or special characters in the fields.
5. Click the "Forgot Password" link, and check whether the password is hidden or can be shown with the eye icon.

**9. Rewritten bug report**
- **Title:** Login fails with valid credentials
- **Steps to Reproduce:**
  1. Open the login page.
  2. Enter a valid username and password.
  3. Click the "Login" button.
- **Expected Result:** The user is logged in and taken to the home page.
- **Actual Result:** Nothing happens, or an error message appears, and the user stays on the login page.
- **Severity:** High (users cannot access the app).

**10. Which testing finds the "Book now" bug?**
Compatibility testing (specifically cross-browser testing).
