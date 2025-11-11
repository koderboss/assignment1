<?php
// 1. Create constants for app name and author
define("APP_NAME", "Expense Tracker Pro");
define("APP_AUTHOR", "John Doe");

// 2. Print them using echo, print, and printf
echo "App Name: " . APP_NAME . "<br>";
print "Author: " . APP_AUTHOR . "<br>";
printf("Application: %s by %s<br><br>", APP_NAME, APP_AUTHOR);

// 3. Create variables for expenses
$food = 350;
$transport = 200;
$other = 450;

// 4. Calculate total and average expense
$total = $food + $transport + $other;
$average = $total / 3;

echo "Food: $$food<br>";
echo "Transport: $$transport<br>";
echo "Other: $$other<br>";
echo "Total Expense: $$total<br>";
echo "Average Expense: $" . number_format($average, 2) . "<br>";

// 5. Budget check
$budget = 1000;
if ($total > $budget) {
    echo "<strong>Budget Exceeded!</strong><br>";
} else {
    echo "<strong>Within Budget</strong><br>";
}

// 6. Ternary and switch case
$status = ($total > $budget) ? "Over Budget" : "Under Budget";
echo "Status (Ternary): $status<br>";

// Switch case for expense range
switch (true) {
    case ($total <= 500):
        $rangeMessage = "Low Spending";
        break;
    case ($total <= 1000):
        $rangeMessage = "Moderate Spending";
        break;
    default:
        $rangeMessage = "High Spending";
        break;
}
echo "Range: $rangeMessage<br>";

// 7. Function to calculate total expense
function calculateTotalExpense($expenses) {
    return array_sum($expenses);
}

// 8. Function to check budget
function checkBudget($total, $budget) {
    if ($total > $budget) {
        return "Budget Exceeded by $" . ($total - $budget);
    } else {
        return "Within Budget. Remaining: $" . ($budget - $total);
    }
}

// Using the functions
$expensesArray = [$food, $transport, $other];
$calculatedTotal = calculateTotalExpense($expensesArray);
echo "<br>Function Results:<br>";
echo "Calculated Total: $$calculatedTotal<br>";
echo checkBudget($calculatedTotal, $budget);
?>