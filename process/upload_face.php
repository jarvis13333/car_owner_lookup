<?php
/**
 * 人脸照片上传处理
 * Face Image Upload Process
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

// 检查用户是否登录
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => t('api.please_login')]);
    exit();
}

$user_id = $_SESSION['user_id'];

// 检查文件上传
if (!isset($_FILES['face_image']) || $_FILES['face_image']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => t('api.upload_face_required')]);
    exit();
}

$file = $_FILES['face_image'];
$fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

// 检查文件类型
if (!in_array($fileExtension, ['jpg', 'jpeg', 'png'])) {
    echo json_encode(['success' => false, 'message' => t('api.image_format')]);
    exit();
}

// 检查文件大小（最大5MB）
if ($file['size'] > 5 * 1024 * 1024) {
    echo json_encode(['success' => false, 'message' => t('api.image_too_large')]);
    exit();
}

// 创建上传目录
$uploadDir = '../uploads/faces/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// 生成唯一文件名
$newFileName = 'face_' . $user_id . '_' . time() . '.' . $fileExtension;
$uploadPath = $uploadDir . $newFileName;

// 移动文件
if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
    echo json_encode(['success' => false, 'message' => t('api.upload_failed')]);
    exit();
}

// 更新数据库
$conn = getDBConnection();
if (!$conn) {
    echo json_encode(['success' => false, 'message' => t('api.db_failed')]);
    exit();
}

// 删除旧照片
$sql = "SELECT face_image FROM users WHERE id = ?";
$stmt = executeQuery($conn, $sql, [$user_id], 'i');
if ($stmt) {
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        if (!empty($row['face_image']) && file_exists('../' . $row['face_image'])) {
            unlink('../' . $row['face_image']);
        }
    }
    $stmt->close();
}

// 更新人脸照片路径
$relativePath = 'uploads/faces/' . $newFileName;
$sql = "UPDATE users SET face_image = ?, face_image_uploaded_at = NOW() WHERE id = ?";
$stmt = executeQuery($conn, $sql, [$relativePath, $user_id], 'si');

if ($stmt) {
    $stmt->close();
    closeDBConnection($conn);
    
    echo json_encode([
        'success' => true,
        'message' => t('api.upload_face_success'),
        'face_image' => $relativePath
    ]);
} else {
    closeDBConnection($conn);
    echo json_encode(['success' => false, 'message' => t('api.db_update_failed')]);
}
?>

