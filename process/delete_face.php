<?php
/**
 * 删除人脸照片
 * Delete Face Image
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

// 连接数据库
$conn = getDBConnection();
if (!$conn) {
    echo json_encode(['success' => false, 'message' => t('api.db_failed')]);
    exit();
}

// 获取当前人脸照片路径
$sql = "SELECT face_image FROM users WHERE id = ?";
$stmt = executeQuery($conn, $sql, [$user_id], 'i');
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user || empty($user['face_image'])) {
    closeDBConnection($conn);
    echo json_encode(['success' => false, 'message' => t('api.no_face_to_delete')]);
    exit();
}

// 删除文件
$filePath = '../' . $user['face_image'];
if (file_exists($filePath)) {
    unlink($filePath);
}

// 更新数据库
$sql = "UPDATE users SET face_image = NULL, face_image_uploaded_at = NULL WHERE id = ?";
$stmt = executeQuery($conn, $sql, [$user_id], 'i');

if ($stmt) {
    $stmt->close();
    closeDBConnection($conn);
    echo json_encode(['success' => true, 'message' => t('api.face_deleted')]);
} else {
    closeDBConnection($conn);
    echo json_encode(['success' => false, 'message' => t('api.delete_failed')]);
}
?>

