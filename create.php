<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $position = trim($_POST['position'] ?? '');

    if ($name && $position) {
        $stmt = $pdo->prepare("INSERT INTO employees (name, position) VALUES (?, ?)");
        $stmt->execute([$name, $position]);
        header('Location: index.php');
        exit;
    } else {
        $error = 'All fields are required.';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Employee</title>
</head>
<body>
    <h1>Add Employee</h1>
    <?php if (isset($error)) echo "<p style='color:red;'>" . htmlspecialchars($error) . "</p>"; ?>
    <form method="post">
        <label>Name: <input type="text" name="name" required></label><br>
        <label>Position: <input type="text" name="position" required></label><br>
        <button type="submit">Create</button>
    </form>
    <a href="index.php">Back</a>
</body>
</html>
