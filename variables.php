<?php
// ==========================================
// 1. Formatted Bio Paragraph
// ==========================================
$name = "Iviwe";
$age = 21;
$favColour = "pink";
$favHobby = "playing football";

echo "<h2>Developer Bio</h2>";

echo "<p>Hi, my name is $name. I am $age years old, my favourite colour is $favColour, and I love $favHobby in my spare time.</p>";

$heightInMetres = 1.5; 
$weightInKg = 55;      

$bmi = $weightInKg / ($heightInMetres * $heightInMetres);

if ($bmi < 18.5) {
    $category = "Underweight";
} elseif ($bmi >= 18.5 && $bmi <= 24.9) {
    $category = "Normal weight";
} elseif ($bmi >= 25 && $bmi <= 29.9) {
    $category = "Overweight";
} else {
    $category = "Obese";
}

echo "<h2>BMI Calculator</h2>";
echo "<p>Height: {$heightInMetres}m | Weight: {$weightInKg}kg</p>";
echo "<p>Calculated BMI: " . number_format($bmi, 2) . "</p>";
echo "<p>Weight Category: <strong>$category</strong></p>";


$floatVar = 45.89;

$intVar = intval($floatVar);

echo "<h2>Type Conversion</h2>";
echo "<p>Original Float: $floatVar</p>";
echo "<p>Converted Integer: $intVar</p>";

$intSample = 10;
$floatSample = 12.5;
$stringSample = "Hello TechVibe";
$arraySample = [1, 2, 3];

echo "<h2>Data Type Inspection</h2>";
echo "<p>\$intSample is of type: " . gettype($intSample) . "</p>";
echo "<p>\$floatSample is of type: " . gettype($floatSample) . "</p>";
echo "<p>\$stringSample is of type: " . gettype($stringSample) . "</p>";
echo "<p>\$arraySample is of type: " . gettype($arraySample) . "</p>";
?>