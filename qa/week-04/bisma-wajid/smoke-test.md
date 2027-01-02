# Smoke Test - saucedemo.com

Tested in Chrome on a Windows laptop. Logged in as `standard_user` / `secret_sauce`.

| # | Check | What to do | Expected result | Actual result | Pass/Fail |
|---|-------|------------|-----------------|---------------|-----------|
| 1 | Login works | Type the username and password, click Login | The Products page opens | The Products page opened with the products, pictures and prices | Pass |
| 2 | Products load | Look at the Products page | Products, pictures and prices are shown | All the products showed a picture, a name and a price | Pass |
| 3 | Add to cart | Click Add to cart on the Backpack | The button changes to Remove and the cart badge shows 1 | The button changed to Remove and the cart badge showed 1 | Pass |
| 4 | Remove from cart | Click Remove on the Backpack | The button changes back and the badge disappears | The button changed back to Add to cart and the cart badge disappeared | Pass |
| 5 | Cart page | Add the Backpack, click the cart icon | Your Cart opens and lists the Backpack | Your Cart opened and listed the Backpack | Pass |
| 6 | Checkout | Click Checkout, type Ali, Khan, 12345, click Continue | The overview page opens with the total | The overview page opened with the total | Pass |
| 7 | Finish order | Click Finish | "Thank you for your order" is shown | The "Thank you for your order!" page was shown | Pass |
| 8 | Logout | Click the menu, then Logout | The login page is shown | Logout worked and the login page was shown | Pass |

Result: 8 of 8 checks passed.
