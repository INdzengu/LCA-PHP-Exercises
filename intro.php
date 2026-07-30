<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TechVibe - Intro</title>
</head>
<body>

    <h1><?php echo "Welcome to PHP Programming!"; ?></h1>

    <?php
    echo "<p>My name is Iviwe and my favourite programming language is JS.</p>";
    $num1 = 10;
    $num2 = 6;
    $sum = $num1 + $num2;
    echo "<p>The sum of $num1 and $num2 is: $sum</p>";

    $currentDate = date("l, F j, Y");
    echo "<p>Today is " . $currentDate . "</p>";

    $luckyNumber = rand(1, 100);
    echo "<p>Your lucky number today is: " . $luckyNumber . "</p>";
    ?>

</body>
</html>