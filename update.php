<?php
require_once "db_connect.php";

$employee = [
    'id' => '',
    'name' => '',
    'email' => '',
    'department' => ''
];

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $conn->prepare("SELECT id, name, email, department FROM employees WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    $employee = $result->fetch_assoc();
    $stmt->close();

    if (!$employee) {
        header("Location: index.php");
        exit();
    }
} else if ($_SERVER["REQUEST_METHOD"] != "POST") {

    header("Location: index.php");
    exit();
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $department = $_POST['department'];

  
    $stmt = $conn->prepare("UPDATE employees SET name = ?, email = ?, department = ? WHERE id = ?");
    $stmt->bind_param("sssi", $name, $email, $department, $id);

    if ($stmt->execute()) {
        $stmt->close();
        header("Location: index.php");
        exit();
    } else {
        echo "Error updating record: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Employee - TechVibe</title>
</head>
<body>
    <h2>Edit Employee</h2>
    <form action="update.php" method="POST">
    
        <input type="hidden" name="id" value="<?php echo $employee['id']; ?>">

        <label>Name:</label><br>
        <input type="text" name="name" value="<?php echo $employee['name']; ?>" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="<?php echo $employee['email']; ?>" required><br><br>

        <label>Department:</label><br>
        <input type="text" name="department" value="<?php echo $employee['department']; ?>" required><br><br>

        <button type="submit">Update Employee</button>
        <a href="index.php">Cancel</a>
    </form>
</body>
</html>