<?php
// 1. Create an array with categories and expenses
$expenses = [
    "Food" => 350,
    "Transport" => 200,
    "Entertainment" => 150,
    "Utilities" => 300
];

echo "<h3>Original Expenses Array:</h3>";
print_r($expenses);

// 2. Array functions
echo "<h3>Array Functions:</h3>";

// array_push (for indexed array)
$indexedExpenses = array_values($expenses);
array_push($indexedExpenses, 100);
echo "After array_push: ";
print_r($indexedExpenses);

// array_pop
$lastExpense = array_pop($indexedExpenses);
echo "array_pop removed: $$lastExpense<br>";
echo "After array_pop: ";
print_r($indexedExpenses);

// array_merge
$newExpenses = ["Shopping" => 250, "Healthcare" => 180];
$mergedExpenses = array_merge($expenses, $newExpenses);
echo "After array_merge: ";
print_r($mergedExpenses);

// array_sum
$totalExpenses = array_sum($mergedExpenses);
echo "Total Expenses (array_sum): $$totalExpenses<br>";

// 3. Convert string to array and back
echo "<h3>String to Array Conversion:</h3>";
$expensesString = "350,200,150,300,250";
echo "Original String: $expensesString<br>";

// explode
$expensesArray = explode(",", $expensesString);
echo "After explode: ";
print_r($expensesArray);

// implode
$newString = implode(" | ", $expensesArray);
echo "After implode: $newString<br>";

// 4. String functions
echo "<h3>String Functions:</h3>";
$category = "monthly expenses";
echo "Original: $category<br>";
echo "strtoupper: " . strtoupper($category) . "<br>";
echo "strlen: " . strlen($category) . "<br>";
echo "substr: " . substr($category, 0, 7) . "<br>";
echo "str_replace: " . str_replace("monthly", "weekly", $category) . "<br>";

// 5. File handling
echo "<h3>File Handling:</h3>";

// Create and write to file
$filename = "expenses.txt";
$file = fopen($filename, "w");
if ($file) {
    fwrite($file, "Initial Expenses:\n");
    foreach ($expenses as $category => $amount) {
        fwrite($file, "$category: $$amount\n");
    }
    fwrite($file, "Total: $$totalExpenses\n");
    fclose($file);
    echo "File '$filename' created and initial data written.<br>";
}

// 6. Append new expense and read file
$file = fopen($filename, "a");
if ($file) {
    fwrite($file, "New Expense: Miscellaneous: $75\n");
    fclose($file);
    echo "New expense appended to file.<br>";
}

// Read and display file contents
echo "<h4>File Contents:</h4>";
if (file_exists($filename)) {
    $contents = file_get_contents($filename);
    echo "<pre>" . htmlspecialchars($contents) . "</pre>";
} else {
    echo "File not found!";
}
?>