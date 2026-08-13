<?php
/**
 * 登录处理脚本
 * Login Process Script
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

// 获取输入数据
$username = sanitizeInput($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$device_type = sanitizeInput($_POST['device_type'] ?? 'desktop');

// 验证必填字段
if (empty($username) || empty($password)) {
    echo json_encode(['success' => false, 'message' => t('api.login_required')]);
    exit();
}

// 验证设备类型
if (!in_array($device_type, ['desktop', 'mobile'])) {
    $device_type = 'desktop';
}

// 连接数据库
$conn = getDBConnection();
if (!$conn) {
    echo json_encode(['success' => false, 'message' => t('api.db_failed')]);
    exit();
}

// 查询用户（可以使用用户名或电子邮件登录）
$sql = "SELECT id, username, email, password, full_name FROM users WHERE username = ? OR email = ?";
$stmt = executeQuery($conn, $sql, [$username, $username], 'ss');

if (!$stmt) {
    closeDBConnection($conn);
    echo json_encode(['success' => false, 'message' => t('api.login_failed')]);
    exit();
}

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    closeDBConnection($conn);
    echo json_encode(['success' => false, 'message' => t('api.login_invalid')]);
    exit();
}

$user = $result->fetch_assoc();
$stmt->close();
closeDBConnection($conn);

// 验证密码
if (!verifyPassword($password, $user['password'])) {
    echo json_encode(['success' => false, 'message' => t('api.login_invalid')]);
    exit();
}

// 登录成功，设置会话
$_SESSION['user_id'] = $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['full_name'] = localizeMultilang($user['full_name']);
$_SESSION['device_type'] = $device_type;

// 重新生成会话ID，防止会话固定攻击
session_regenerate_id(true);

// 根据设备类型决定跳转页面
$redirect_url = ($device_type === 'mobile') ? 'scan_mobile.php' : 'scan.php';

echo json_encode([
    'success' => true, 
    'message' => t('api.login_success'),
    'redirect' => $redirect_url
], JSON_UNESCAPED_UNICODE);
?>
