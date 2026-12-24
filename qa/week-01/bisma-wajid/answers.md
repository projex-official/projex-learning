SOFTWARE TESTING - SHORT ANSWERS

PART A

1. What is software testing?
Software testing is checking a program to find bugs and make sure it works as expected before users use it.

2. What is a bug?
A bug is a mistake in software that makes it behave wrongly.
Example: In WhatsApp, a message shows as "sent" but the other person never receives it.

3. Why is it better to find a bug before users see it?
Fixing a bug early is cheaper and faster, and users don't lose trust, data or money because of it.

4. Types of testing
- Functional testing: checks that features work.
  Example: Clicking "Add to Cart" actually adds the item.
- UI testing: checks how the screen looks.
  Example: A button is cut off or text overlaps the image.
- Usability testing: checks how easy the app is to use.
  Example: A new user can't find the "Logout" button.
- Compatibility testing: checks that it works on different browsers, devices and OS.
  Example: A website works on Chrome but breaks on Safari.

5. Parts of a test case
Test Case ID, Title, Preconditions, Test Steps, Test Data, Expected Result, Actual Result, Status (Pass/Fail).

6. Parts of a bug report
Bug ID, Title, Steps to Reproduce, Expected Result, Actual Result, Severity, Environment (browser/device/OS), Screenshot or attachment.

7. What does severity mean?
Severity means how badly a bug affects the working of the software.
A "Pay" button that doesn't work is more severe than a spelling mistake, because users cannot complete a purchase.


PART B

8. Five things to try on a login page
1. Valid username and valid password (should log in).
2. Valid username and wrong password (should show an error).
3. Empty username and password fields (should show a required-field message).
4. Very long text or special characters in the fields.
5. Click the "Forgot Password" link, and check whether the password is hidden or can be shown with the eye icon.

9. Rewritten bug report
Title: Login fails with valid credentials
Steps to Reproduce:
  1. Open the login page.
  2. Enter a valid username and password.
  3. Click the "Login" button.
Expected Result: The user is logged in and taken to the home page.
Actual Result: Nothing happens, or an error message appears, and the user stays on the login page.
Severity: High (users cannot access the app).

10. Which testing finds the "Book now" bug?
Compatibility testing (specifically cross-browser testing).
