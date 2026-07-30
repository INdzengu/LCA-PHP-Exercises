<?php
echo "<h2>1. For Loop (0 to 10)</h2>";
for ($i = 0; $i <= 10; $i++) {
    echo "i is equal to $i<br>";
}

echo "<h2>2. Foreach Loop (SA Cities)</h2>";
$cities = ["Cape Town", "Johannesburg", "Qonce", "Pretoria", "Komani"];

foreach ($cities as $city) {
    echo $city . "<br>";
}

echo "<h2>3. While Loop (Countdown 10 to 0)</h2>";
$y = 10;

while ($y >= 0) {
    echo "X is equal to: $y<br>";
    $y--; 
}

echo "<h2>4. Do-While Loop</h2>";
$counter = 6;
do {
    echo "Counter value: $counter<br>";
    $counter++;
} while ($counter <= 5);
?>