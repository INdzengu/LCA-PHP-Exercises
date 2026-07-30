<?php
// 1. Budget Calculator

$totalBudget = 29000;
$groceries = 10000;
$transport = 1000;
$entertainment = 900;

$totalExpenses = $groceries + $transport + $entertainment;
$balance = $totalBudget - $totalExpenses;

echo "<h2>1. Budget Calculator</h2>";
echo "Total Budget: R" . $totalBudget . "<br>";
echo "Total Expenses: R" . $totalExpenses . "<br>";
echo "Remaining Balance: R" . $balance . "<br><br>";

// 2. Age Category Checker
$age = 22; 

echo "<h2>2. Age Category Checker</h2>";
if ($age < 12) {
    echo "Age $age: Child<br><br>";
} elseif ($age >= 13 && $age <= 17) {
    echo "Age $age: Teen<br><br>";
} elseif ($age >= 18 && $age <= 64) {
    echo "Age $age: Adult<br><br>";
} else {
    echo "Age $age: Senior<br><br>";
}

// 3. Simple Interest Calculator
$principal = 10000;
$rate = 0.05; // 5%
$years = 3;

$interest = $principal * $rate * $years;
$totalAmount = $principal + $interest;

echo "<h2>3. Simple Interest Calculator</h2>";
echo "Principal Amount: R" . $principal . "<br>";
echo "Interest Earned: R" . $interest . "<br>";
echo "Total Amount: R" . $totalAmount . "<br><br>";

// 4. Voter Eligibility Check
$voterAge = 24;
$isRegistered = true;

echo "<h2>4. Voter Eligibility Check</h2>";
if ($voterAge >= 18 && $voterAge <= 35 && $isRegistered) {
    echo "Status: Eligible to vote in the youth demographic.<br>";
} else {
    echo "Status: Not eligible to vote.<br>";
}
?>