# Exploratory Testing Notes - saucedemo.com Checkout

- **Website:** https://www.saucedemo.com/ (user: standard_user)
- **Goal:** Find problems in checkout
- **Session length:** 30 minutes
- **Browser / device:** Chrome, Windows laptop

## What I tried and what I found

| # | What I tried | What I found | Result |
|---|--------------|--------------|--------|
| 1 | Left First Name empty | Error "First Name is required" was shown | Pass |
| 2 | Entered `john` as First Name and left Last Name empty | Error "Last Name is required" was shown | Pass |
| 3 | Left Postal Code empty, then entered `123` | Error "Postal Code is required" was shown. With `123` checkout continued | Pass |
| 4 | Entered `123` and `@@@` in the name fields | No error appeared and both inputs were accepted | Observation |
| 5 | Checked the total with the Backpack ($29.99) and the Bike Light ($9.99) | Item total $39.98, tax $3.20, total $43.18. Correct | Pass |
| 6 | Removed the Backpack | Only the Bike Light remained. Item total $9.99, tax $0.80, total $10.79. Correct | Pass |
| 7 | Pressed the browser Back button during checkout | No problem seen | Pass |
| 8 | Clicked Cancel during checkout | Returned to the Products page, the remaining item was kept and the cart badge showed 1 | Pass |

## Summary

Required-field validation, cart totals, item removal, browser navigation and Cancel worked as expected. No confirmed bugs were found.

Numbers and symbols (`123`, `@@@`) were accepted in the name fields. I am not sure this is a bug, because I don't have a requirement for the format of names.

## My questions

1. Should the name fields reject numbers and symbols?
2. Is there a rule for the postal code length or format? `123` was accepted.
