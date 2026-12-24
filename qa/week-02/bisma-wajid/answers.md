# Week 2 - Practice Questions

## 1. What is the difference between a test scenario and a test case?

Answer:

- Test Scenario: Describes what needs to be tested. It focuses on the overall functionality.
- Test Case: Describes how to test a particular functionality with specific steps, inputs, and expected results.

Example:

- Test Scenario: Check the login functionality.
- Test Case: Enter a valid username and password, click Login, and verify that the user successfully logs in.

## 2. A field accepts a password of 8 to 16 characters. Which lengths would you test with boundary value analysis?

Answer:

Using Boundary Value Analysis (BVA), we test values around the minimum and maximum limits.

We would test:

- 7 characters – Below minimum (Invalid).
- 8 characters – Minimum limit (Valid).
- 9 characters – Just above minimum (Valid).
- 15 characters – Just below maximum (Valid).
- 16 characters – Maximum limit (Valid).
- 17 characters – Above maximum (Invalid).

## 3. A hotel's guests field accepts 1 to 10 people. Split this into equivalence groups and pick one value from each.

Answer:

Equivalence Partitioning divides inputs into groups that are expected to behave similarly.

| Equivalence Group | Values | Example |
|-------------------|--------|---------|
| Invalid group 1 | Less than 1 | 0 |
| Valid group | 1 to 10 | 5 |
| Invalid group 2 | Greater than 10 | 11 |

## 4. Why can't we test every possible input?

Answer:

We cannot test every possible input because there are too many combinations. Testing everything would take too much time, money, and effort. Therefore, testers select important test cases using techniques such as Boundary Value Analysis and Equivalence Partitioning.

## 5. Write 3 test scenarios for a "search hotels by city" feature.

Answer:

1. Verify that the user can successfully search for hotels by entering a valid city name.
2. Verify that an appropriate message is displayed when the user enters a city with no available hotels.
3. Verify that an error message is displayed when the user searches without entering a city name.

## 6. What is a negative test? Give 2 examples for a sign-up form.

Answer:

A negative test checks how a system behaves when a user enters invalid or incorrect information. It ensures that the system handles errors properly.

Examples:

1. Enter an invalid email address (e.g., abc123) and verify that an error message is displayed.
2. Leave the password field empty and click Sign Up. Verify that the system asks the user to enter a password.
