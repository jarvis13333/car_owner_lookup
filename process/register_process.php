<?php
/**
 * 注册处理脚本
 * Registration Process Script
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

// 获取并清理输入数据
$username = sanitizeInput($_POST['username'] ?? '');
$email = sanitizeInput($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';
$full_name = sanitizeInput($_POST['full_name'] ?? '');
$phone_number = sanitizeInput($_POST['phone_number'] ?? '');
$plate_number = strtoupper(sanitizeInput($_POST['plate_number'] ?? ''));
$vehicle_type = sanitizeInput($_POST['vehicle_type'] ?? '');
$brand = sanitizeInput($_POST['brand'] ?? '');
$color = sanitizeInput($_POST['color'] ?? '');
$year = intval($_POST['year'] ?? 0);

// 验证必填字段
if (empty($username) || empty($email) || empty($password) || empty($full_name) || 
    empty($phone_number) || empty($plate_number) || empty($vehicle_type) || 
    empty($brand) || empty($color) || empty($year)) {
    echo json_encode(['success' => false, 'message' => t('api.all_fields_required')]);
    exit();
}

// 验证用户名格式
if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) {
    echo json_encode(['success' => false, 'message' => t('api.invalid_username')]);
    exit();
}

// 验证电子邮件
if (!validateEmail($email)) {
    echo json_encode(['success' => false, 'message' => t('api.invalid_email')]);
    exit();
}

// 验证密码
if (strlen($password) < 8) {
    echo json_encode(['success' => false, 'message' => t('api.password_too_short')]);
    exit();
}

// 验证密码确认
if ($password !== $confirm_password) {
    echo json_encode(['success' => false, 'message' => t('api.password_mismatch')]);
    exit();
}

// 验证电话号码
if (!validatePhone($phone_number)) {
    echo json_encode(['success' => false, 'message' => t('api.invalid_phone')]);
    exit();
}

// 验证车牌号
if (!validatePlateNumber($plate_number)) {
    echo json_encode(['success' => false, 'message' => t('api.invalid_plate')]);
    exit();
}

// 验证年份
$current_year = date('Y');
if ($year < 1900 || $year > ($current_year + 1)) {
    echo json_encode(['success' => false, 'message' => t('api.invalid_year')]);
    exit();
}

// 连接数据库
$conn = getDBConnection();
if (!$conn) {
    echo json_encode(['success' => false, 'message' => t('api.db_failed')]);
    exit();
}

// 检查用户名是否已存在
$sql = "SELECT id FROM users WHERE username = ?";
$stmt = executeQuery($conn, $sql, [$username], 's');
if ($stmt && $stmt->get_result()->num_rows > 0) {
    $stmt->close();
    closeDBConnection($conn);
    echo json_encode(['success' => false, 'message' => t('api.username_taken')]);
    exit();
}
if ($stmt) $stmt->close();

// 检查电子邮件是否已存在
$sql = "SELECT id FROM users WHERE email = ?";
$stmt = executeQuery($conn, $sql, [$email], 's');
if ($stmt && $stmt->get_result()->num_rows > 0) {
    $stmt->close();
    closeDBConnection($conn);
    echo json_encode(['success' => false, 'message' => t('api.email_taken')]);
    exit();
}
if ($stmt) $stmt->close();

// 检查车牌号是否已存在
$sql = "SELECT id FROM vehicles WHERE plate_number = ?";
$stmt = executeQuery($conn, $sql, [$plate_number], 's');
if ($stmt && $stmt->get_result()->num_rows > 0) {
    $stmt->close();
    closeDBConnection($conn);
    echo json_encode(['success' => false, 'message' => t('api.plate_taken')]);
    exit();
}
if ($stmt) $stmt->close();

// 开始事务
$conn->begin_transaction();

try {
    // 处理人脸照片上传（可选）
    $face_image_path = null;
    if (isset($_FILES['face_image']) && $_FILES['face_image']['error'] === UPLOAD_ERR_OK) {
        $face_file = $_FILES['face_image'];
        $face_extension = strtolower(pathinfo($face_file['name'], PATHINFO_EXTENSION));
        
        if (in_array($face_extension, ['jpg', 'jpeg', 'png']) && $face_file['size'] <= 5 * 1024 * 1024) {
            $upload_dir = '../uploads/faces/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $face_filename = 'face_temp_' . time() . '.' . $face_extension;
            $face_upload_path = $upload_dir . $face_filename;
            
            if (move_uploaded_file($face_file['tmp_name'], $face_upload_path)) {
                $face_image_path = 'uploads/faces/' . $face_filename;
            }
        }
    }
    
    // 加密密码
    $hashed_password = hashPassword($password);
    
    // 插入用户数据
    $sql = "INSERT INTO users (username, email, password, full_name, phone_number, face_image, face_image_uploaded_at) VALUES (?, ?, ?, ?, ?, ?, " . ($face_image_path ? "NOW()" : "NULL") . ")";
    $stmt = executeQuery($conn, $sql, [$username, $email, $hashed_password, $full_name, $phone_number, $face_image_path], 'ssssss');
    
    if (!$stmt) {
        throw new Exception('用户数据插入失败');
    }
    
    $user_id = $stmt->insert_id;
    $stmt->close();
    
    // 重命名人脸照片文件（使用实际用户ID）
    if ($face_image_path) {
        $old_path = '../' . $face_image_path;
        $new_filename = 'face_' . $user_id . '_' . time() . '.' . $face_extension;
        $new_path = '../uploads/faces/' . $new_filename;
        
        if (rename($old_path, $new_path)) {
            $face_image_path = 'uploads/faces/' . $new_filename;
            
            // 更新数据库中的路径
            $sql_update = "UPDATE users SET face_image = ? WHERE id = ?";
            $stmt_update = executeQuery($conn, $sql_update, [$face_image_path, $user_id], 'si');
            if ($stmt_update) $stmt_update->close();
        }
    }
    
    // 插入车辆数据
    $sql = "INSERT INTO vehicles (user_id, plate_number, vehicle_type, brand, color, year) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = executeQuery($conn, $sql, [$user_id, $plate_number, $vehicle_type, $brand, $color, $year], 'issssi');
    
    if (!$stmt) {
        throw new Exception('车辆数据插入失败');
    }
    
    $stmt->close();
    
    // 提交事务
    $conn->commit();
    
    // 自动登录
    $_SESSION['user_id'] = $user_id;
    $_SESSION['username'] = $username;
    
    closeDBConnection($conn);
    
    echo json_encode([
        'success' => true, 
        'message' => t('api.register_success'),
        'redirect' => 'scan.php'
    ]);
    
} catch (Exception $e) {
    // 回滚事务
    $conn->rollback();
    closeDBConnection($conn);
    
    error_log('注册失败: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => t('api.register_failed')]);
}
?>

