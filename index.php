<?php
require_once "db_connect.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TechVibe - Employee Management System</title>
</head>
<body>
    <h1>TechVibe Employee Management System</h1>
    
    <p><a href="create.php">+ Add New Employee</a></p>

    <?php include_once "read.php"; ?>

</body>
</html>