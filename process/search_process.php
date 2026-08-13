<?php
/**
 * 车牌查询处理脚本
 * Search Process Script
 */

require_once '../config/database.php';
require_once '../config/security.php';
require_once '../config/language.php';

header('Content-Type: application/json; charset=utf-8');

// 只接受POST请求
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => t('api.invalid_method')]);
    exit();
}

// 验证CSRF令牌
if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
    echo json_encode(['success' => false, 'message' => t('api.invalid_csrf')]);
    exit();
}

// 获取车牌号
$plate_number = strtoupper(sanitizeInput($_POST['plate_number'] ?? ''));

// 验证车牌号
if (empty($plate_number)) {
    echo json_encode(['success' => false, 'message' => t('api.plate_required')]);
    exit();
}

if (!validatePlateNumber($plate_number)) {
    echo json_encode(['success' => false, 'message' => t('api.invalid_plate')]);
    exit();
}

// 连接数据库
$conn = getDBConnection();
if (!$conn) {
    echo json_encode(['success' => false, 'message' => t('api.db_failed')]);
    exit();
}

// 查询车辆和车主信息
$sql = "SELECT 
            v.plate_number,
            v.vehicle_type,
            v.brand,
            v.color,
            v.year,
            u.username,
            u.full_name,
            u.phone_number,
            u.email
        FROM vehicles v
        INNER JOIN users u ON v.user_id = u.id
        WHERE v.plate_number = ?";

$stmt = executeQuery($conn, $sql, [$plate_number], 's');

if (!$stmt) {
    closeDBConnection($conn);
    echo json_encode(['success' => false, 'message' => t('api.query_failed')]);
    exit();
}

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    closeDBConnection($conn);
    echo json_encode([
        'success' => false, 
        'message' => t('scan.no_result'),
        'not_found' => true
    ]);
    exit();
}

$vehicle_info = $result->fetch_assoc();
$stmt->close();

// 记录查询日志
$ip_address = getClientIP();
$sql = "INSERT INTO search_logs (plate_number, ip_address) VALUES (?, ?)";
$stmt = executeQuery($conn, $sql, [$plate_number, $ip_address], 'ss');
if ($stmt) $stmt->close();

closeDBConnection($conn);

// 返回查询结果（按当前语言输出，避免多语言拼接乱码）
echo json_encode([
    'success' => true,
    'message' => t('common.success'),
    'data' => [
        'plate_number' => $vehicle_info['plate_number'],
        'vehicle_type' => localizeMultilang($vehicle_info['vehicle_type']),
        'brand' => localizeMultilang($vehicle_info['brand']),
        'color' => localizeMultilang($vehicle_info['color']),
        'year' => $vehicle_info['year'],
        'owner' => [
            'username' => $vehicle_info['username'],
            'full_name' => localizeMultilang($vehicle_info['full_name']),
            'phone_number' => $vehicle_info['phone_number'],
            'email' => $vehicle_info['email']
        ]
    ]
], JSON_UNESCAPED_UNICODE);
?>

