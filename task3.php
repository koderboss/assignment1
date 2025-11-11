<?php
// Start session
session_start();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['name']) && isset($_POST['budget'])) {
        $_SESSION['user_name'] = htmlspecialchars($_POST['name']);
        $_SESSION['user_budget'] = floatval($_POST['budget']);
    }
    
    // Delete session
    if (isset($_POST['delete_session'])) {
        session_destroy();
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
}

// Handle discount calculation
if (isset($_POST['apply_discount'])) {
    $originalAmount = floatval($_POST['amount']);
    $discountRate = floatval($_POST['discount_rate']);
    
    // Callback function for discount
    function applyDiscount($amount, $discountRate, $callback) {
        $discounted = $callback($amount, $discountRate);
        return $discounted;
    }
    
    $discountCallback = function($amount, $rate) {
        return $amount * (1 - $rate/100);
    };
    
    $_SESSION['discounted_amount'] = applyDiscount($originalAmount, $discountRate, $discountCallback);
}

// Handle division
if (isset($_POST['divide'])) {
    $numerator = floatval($_POST['numerator']);
    $denominator = floatval($_POST['denominator']);
    
    $_SESSION['division_result'] = divideNumbers($numerator, $denominator);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Session and Exception Handling</title>
    <style>
        .container { max-width: 600px; margin: 20px auto; padding: 20px; }
        .form-group { margin: 10px 0; }
        label { display: inline-block; width: 150px; }
        input, button { padding: 5px; margin: 5px; }
        .result { background: #f0f0f0; padding: 10px; margin: 10px 0; }
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Session Management</h2>
        
        <?php if (isset($_SESSION['user_name'])): ?>
            <div class="result success">
                <strong>Welcome, <?php echo $_SESSION['user_name']; ?>! 
                Your budget is $<?php echo $_SESSION['user_budget']; ?>.</strong>
            </div>
            
            <form method="post">
                <button type="submit" name="delete_session">Delete Session</button>
            </form>
        <?php else: ?>
            <form method="post">
                <div class="form-group">
                    <label>Your Name:</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Your Budget:</label>
                    <input type="number" name="budget" step="0.01" required>
                </div>
                <button type="submit">Save to Session</button>
            </form>
        <?php endif; ?>

        <hr>

        <h3>4. Recursive Sum Function</h3>
        <?php
        function recursiveSum($array, $index = 0) {
            if ($index >= count($array)) {
                return 0;
            }
            return $array[$index] + recursiveSum($array, $index + 1);
        }
        
        $testArray = [10, 20, 30, 40, 50];
        echo "Array: " . implode(", ", $testArray) . "<br>";
        echo "Recursive Sum: " . recursiveSum($testArray) . "<br>";
        ?>

        <h3>5. Discount Callback Function</h3>
        <form method="post">
            <div class="form-group">
                <label>Amount:</label>
                <input type="number" name="amount" step="0.01" required>
            </div>
            <div class="form-group">
                <label>Discount Rate (%):</label>
                <input type="number" name="discount_rate" step="0.01" required>
            </div>
            <button type="submit" name="apply_discount">Apply Discount</button>
        </form>
        
        <?php if (isset($_SESSION['discounted_amount'])): ?>
            <div class="result">
                Discounted Amount: $<?php echo number_format($_SESSION['discounted_amount'], 2); ?>
            </div>
        <?php endif; ?>

        <h3>6. Division with Exception Handling</h3>
        <form method="post">
            <div class="form-group">
                <label>Numerator:</label>
                <input type="number" name="numerator" step="0.01" required>
            </div>
            <div class="form-group">
                <label>Denominator:</label>
                <input type="number" name="denominator" step="0.01" required>
            </div>
            <button type="submit" name="divide">Divide</button>
        </form>
        
        <?php
        function divideNumbers($a, $b) {
            try {
                if ($b == 0) {
                    throw new Exception("Division by zero is not allowed.");
                }
                if (!is_numeric($a) || !is_numeric($b)) {
                    throw new Exception("Both values must be numbers.");
                }
                $result = $a / $b;
                return "Result: " . number_format($result, 2);
            } catch (Exception $e) {
                return "Error: " . $e->getMessage();
            } finally {
                echo "<div class='result'>Division operation completed.</div>";
            }
        }
        
        if (isset($_SESSION['division_result'])) {
            echo "<div class='result'>" . $_SESSION['division_result'] . "</div>";
        }
        ?>
    </div>
</body>
</html>