<?php
require_once "db_connect.php"; 


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $department = $_POST['department'];

    $stmt = $conn->prepare("INSERT INTO employees (name, email, department) VALUES (?, ?, ?)");
   
    $stmt->bind_param("sss", $name, $email, $department);

    if ($stmt->execute()) {
        $stmt->close();
    
        header("Location: index.php");
        exit();
    } else {
        echo "Error creating employee: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Employee - TechVibe</title>
</head>
<body>
    <h2>Add New Employee</h2>
    <form action="create.php" method="POST">
        <label>Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Department:</label><br>
        <input type="text" name="department" required><br><br>

        <button type="submit">Save Employee</button>
        <a href="index.php">Cancel</a>
    </form>
</body>
</html>