<?php
require_once 'config.php';
$stmt = $pdo->query("SELECT * FROM employees ORDER BY id DESC");
$employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head><title>Employee Management</title></head>
<body>
    <h1>Employees</h1>
    <a href="create.php">Add Employee</a>
    <table border="1">
        <tr><th>ID</th><th>Name</th><th>Position</th><th>Actions</th></tr>
        <?php foreach ($employees as $emp): ?>
        <tr>
            <td><?= htmlspecialchars($emp['id']) ?></td>
            <td><?= htmlspecialchars($emp['name']) ?></td>
            <td><?= htmlspecialchars($emp['position']) ?></td>
            <td>
                <a href="update.php?id=<?= $emp['id'] ?>">Edit</a>
                <a href="delete.php?id=<?= $emp['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
