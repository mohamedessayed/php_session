# PHP Fundamentals: 5 Problem-Solving Exercises

Topics covered:
- Variables & basic arithmetic/string operations
- Conditional statements (`if`, `elseif`, `else`, comparison & logical operators)
- Loops (`for`, `foreach`, `while`)
- Indexed arrays
- Associative arrays

---

## Problem 1: Order Discount & Shipping Calculator

### Problem
Calculate the final checkout total for an online order based on item prices, a discount threshold, and a shipping rule.

### Rules
1. Compute the **subtotal** by summing all prices in the `$prices` indexed array using a loop.
2. Apply a **15% discount** on the subtotal if the subtotal is greater than or equal to `100`. Otherwise, apply **0% discount**.
3. Compute `discountedTotal = subtotal - discountAmount`.
4. Shipping cost rule on `discountedTotal`:
   - If `discountedTotal` is greater than or equal to `75`, shipping is `0` (Free Shipping).
   - Otherwise, shipping is `10`.
5. Compute `finalTotal = discountedTotal + shippingCost`.

### Initial Data
```php
$prices = [25.50, 40.00, 18.00, 22.50];
Expected Output
Plaintext
Subtotal: 106
Discount: 15.9
After Discount: 90.1
Shipping: 0
Final Total: 90.1
Problem 2: Student Grade & Pass/Fail Report
Problem
Evaluate a list of student scores, assign a letter grade and pass/fail status to each student, and count how many passed.

Rules
Loop through the $scores associative array (studentName => score).

Assign a grade using conditional checks:

score >= 90: "A"

score >= 80: "B"

score >= 70: "C"

score >= 60: "D"

score < 60: "F"

A student Passes if score >= 60, and Fails if score < 60.

Print each student's name, score, grade, and status, then print the total count of passing students at the end.

Initial Data
PHP
$scores = [
    "Ali" => 92,
    "Mona" => 58,
    "Omar" => 74,
    "Sara" => 85,
    "Youssef" => 60,
];
Expected Output
Plaintext
Ali: 92 | Grade: A | Status: Pass
Mona: 58 | Grade: F | Status: Fail
Omar: 74 | Grade: C | Status: Pass
Sara: 85 | Grade: B | Status: Pass
Youssef: 60 | Grade: D | Status: Pass
Total Passed: 4
Problem 3: Inventory Stock Alert & Restock List
Problem
Inspect a store's product stock levels and build a separate indexed array of product names that need restocking.

Rules
Loop through the $inventory associative array (productName => stockCount).

Classify each item's status:

stockCount === 0: "Out of Stock" -> add product name to $restockList.

stockCount < 10: "Low Stock" -> add product name to $restockList.

stockCount >= 10: "In Stock" -> do not add to $restockList.

Print each product's stock count and status.

After the loop, print all items in $restockList separated by ", ". If $restockList is empty, print "None".

Initial Data
PHP
$inventory = [
    "USB Cable" => 24,
    "Wireless Mouse" => 6,
    "Mechanical Keyboard" => 0,
    "HDMI Adapter" => 15,
    "Webcam" => 3,
];
Expected Output
Plaintext
USB Cable: 24 (In Stock)
Wireless Mouse: 6 (Low Stock)
Mechanical Keyboard: 0 (Out of Stock)
HDMI Adapter: 15 (In Stock)
Webcam: 3 (Low Stock)
Restock Needed: Wireless Mouse, Mechanical Keyboard, Webcam
Problem 4: First Budget Exceeding Target
Problem
Track daily expenses sequentially and stop processing once cumulative spending exceeds the daily budget cap.

Rules
Initialize $spent = 0 and $day = 0.

Use a while loop while $day < count($dailyExpenses) and $spent <= $budgetLimit.

In each iteration, add $dailyExpenses[$day] to $spent and increment $day by 1.

After the loop ends, report how many days were processed ($day), total $spent, and whether $spent exceeded $budgetLimit.

Initial Data
PHP
$budgetLimit = 120;
$dailyExpenses = [30, 45, 35, 50, 20];
Expected Output
Plaintext
Days Processed: 4
Total Spent: 160
Exceeded Budget: Yes
Problem 5: Shopping Cart Total & Category Filter
Problem
Calculate the total value of a shopping cart where each item is an associative array, and print only items belonging to a target category.

Rules
Loop through the $cart indexed array (each element has "name", "category", "price", and "qty").

For each item, compute lineTotal = price * qty and add it to $cartTotal.

If $item["category"] === $targetCategory, print the item's name, quantity, and line total.

At the end, print the overall $cartTotal formatted to 2 decimal places (number_format($cartTotal, 2)).

Initial Data
PHP
$targetCategory = "Books";
$cart = [
    ["name" => "PHP Guide", "category" => "Books", "price" => 29.99, "qty" => 1],
    ["name" => "Coffee Mug", "category" => "Kitchen", "price" => 12.50, "qty" => 2],
    ["name" => "SQL Pocket Reference", "category" => "Books", "price" => 19.50, "qty" => 2],
    ["name" => "Desk Lamp", "category" => "Office", "price" => 34.00, "qty" => 1],
];
Expected Output
Plaintext
Books in cart:
- PHP Guide (x1): 29.99
- SQL Pocket Reference (x2): 39.00
Cart Total: 127.99