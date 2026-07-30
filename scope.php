<?php

$companyName = "TechVibe"; // Global variable

function displayCompany() {
     global $companyName;
    echo "Company Name (Global): " . $companyName . "<br>";
}

echo "<h2>1. Global Scope</h2>";
displayCompany();


function checkLocalScope() {
    $localMsg = "I only exist inside this function!";
    echo $localMsg . "<br>";
}

echo "<h2>2. Local Scope</h2>";
checkLocalScope();

function visitorCounter() {
     static $count = 0;
    $count++;
    echo "Visitor count: " . $count . "<br>";
}

echo "<h2>3. Static Scope</h2>";
visitorCounter(); // Count: 1
visitorCounter(); // Count: 2
visitorCounter(); // Count: 3
?>