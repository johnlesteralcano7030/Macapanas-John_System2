<?php
require_once 'config.php';

$id = $_GET['id'] ?? 0;
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->execute([$id]);
$employee = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$employee) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $position = trim($_POST['position'] ?? '');

    if ($name && $position) {
        $stmt = $pdo->prepare("UPDATE employees SET name = ?, position = ? WHERE id = ?");
        $stmt->execute([$name, $position, $id]);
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
    <title>Update Employee</title>
</head>
<body>
    <h1>Update Employee</h1>
    <?php if (isset($error)) echo "<p style='color:red;'>" . htmlspecialchars($error) . "</p>"; ?>
    <form method="post">
        <label>Name: <input type="text" name="name" value="<?= htmlspecialchars($employee['name']) ?>" required></label><br>
        <label>Position: <input type="text" name="position" value="<?= htmlspecialchars($employee['position']) ?>" required></label><br>
        <button type="submit">Update</button>
    </form>
    <a href="index.php">Back</a>
</body>
</html>
