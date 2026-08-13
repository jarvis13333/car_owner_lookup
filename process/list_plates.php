<?php
/**
 * 返回全部车牌号（供前端本地快速匹配）
 */
require_once '../config/database.php';
require_once '../config/security.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid method']);
    exit();
}

if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
    exit();
}

$conn = getDBConnection();
if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'DB connection failed']);
    exit();
}

$result = $conn->query('SELECT plate_number FROM vehicles');
$plates = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $plates[] = strtoupper($row['plate_number']);
    }
    $result->close();
}

closeDBConnection($conn);

echo json_encode([
    'success' => true,
    'plates' => $plates,
    'count' => count($plates)
]);
