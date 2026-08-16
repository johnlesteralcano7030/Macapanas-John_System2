<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../config.php';

try {
    $stmt = $pdo->query("SELECT id, name, position FROM employees ORDER BY name");
    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($employees);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
}
