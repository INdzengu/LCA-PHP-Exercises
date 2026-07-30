<?php


function printGreeting($name) {
    echo "Hello, $name! Welcome to TechVibe.<br>";
}

echo "<h2>1. printGreeting() Output</h2>";
printGreeting("Iviwe");

function multiply($a, $b)
{
    return $a * $b;
}
echo "<h2>2. multiply() Output</h2>";
$product = multiply(6, 10);
echo "6 * 10 = " . $product . "<br>";
function arrayLooper($array)
{
    foreach ($array as $item) {
        echo htmlspecialchars($item) . PHP_EOL;
    }
}
echo "<h2>3. arrayLooper() Output</h2>";
$fruits = ["Orange", "Apple", "Banana", "Grapes", "Mango"];
arrayLooper($fruits);

function calculateDiscount($amount)
{
    if ($amount > 1000) {
        $discount = 0.10;
    } elseif ($amount >= 500) {
        $discount = 0.05;
    } elseif ($amount >= 250) {
        $discount = 0.02;
    } else {
        $discount = 0;
    }

    $finalAmount = $amount - ($amount * $discount);
    echo "Discount: " . ($discount * 100) . "%\n";
    echo "Final amount after discount: R" . number_format($finalAmount, 2);

    return $discount;
}
echo "<h2>4. calculateDiscount() Output</h2>";
$purchaseAmount = 1200;

$discountRate = calculateDiscount($purchaseAmount);

$discountAmount = $purchaseAmount * $discountRate;
$finalAmount = $purchaseAmount - $discountAmount;

echo "Original Amount: R" . $purchaseAmount . "<br>";
echo "Discount Applied: " . ($discountRate * 100) . "%<br>";
echo "Final Amount After Discount: R" . $finalAmount . "<br>";
?>