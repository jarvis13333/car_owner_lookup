<?php
/**
 * 人脸识别查询处理
 * Face Recognition Search Process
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

// 获取所有上传了人脸照片的用户
$conn = getDBConnection();
if (!$conn) {
    echo json_encode(['success' => false, 'message' => t('api.db_failed')]);
    exit();
}

$sql = "SELECT 
            u.id,
            u.username,
            u.full_name,
            u.phone_number,
            u.email,
            u.face_image,
            v.plate_number,
            v.vehicle_type,
            v.brand,
            v.color,
            v.year
        FROM users u
        INNER JOIN vehicles v ON u.id = v.user_id
        WHERE u.face_image IS NOT NULL AND u.face_image != ''
        ORDER BY u.id";

$result = $conn->query($sql);

if (!$result) {
    closeDBConnection($conn);
    echo json_encode(['success' => false, 'message' => t('api.query_failed')]);
    exit();
}

$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = [
        'id' => $row['id'],
        'username' => $row['username'],
        'full_name' => localizeMultilang($row['full_name']),
        'phone_number' => $row['phone_number'],
        'email' => $row['email'],
        'face_image' => $row['face_image'],
        'vehicle' => [
            'plate_number' => $row['plate_number'],
            'vehicle_type' => localizeMultilang($row['vehicle_type']),
            'brand' => localizeMultilang($row['brand']),
            'color' => localizeMultilang($row['color']),
            'year' => $row['year']
        ]
    ];
}

closeDBConnection($conn);

// 返回所有有人脸照片的用户数据
echo json_encode([
    'success' => true,
    'total' => count($users),
    'users' => $users
], JSON_UNESCAPED_UNICODE);
?>

