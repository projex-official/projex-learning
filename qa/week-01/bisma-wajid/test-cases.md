# Test Cases - saucedemo.com Login Page

|ID|Title|Steps|Expected result|Actual result|Pass/Fail|
|-|-|-|-|-|-|
|TC-01|Login with correct user|1. Open site 2. Type standard\_user 3. Type secret\_sauce 4. Click Login|Products page opens|Products page opened|pass |
|TC-02|Login with another valid user|1. Open site 2. Type visual\_user 3. Type secret\_sauce 4. Click Login|Products page opens|Products page opened|pass |
|TC-03|Log out after login|1. Log in as standard\_user 2. Open menu 3. Click Logout|Login page shows|Login page shown|pass|
|TC-04|Empty password|1. Open site 2. Type standard\_user 3. Leave password empty 4. Click Login|Error: Password is required| Password is required|pass |
|TC-05|Wrong password|1. Open site 2. Type standard\_user 3. Type wrong123 4. Click Login|Error: username and password do not match| Username and password do not match any user in this service|pass |
|TC-06|Empty username and password|1. Open site 2. Leave both empty 3. Click Login|Error: Username is required|Username is required|pass |



