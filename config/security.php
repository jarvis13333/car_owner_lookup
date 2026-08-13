<?php
/**
 * 安全配置文件
 * Security Configuration File
 */

// 会话安全设置
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // 在HTTPS环境下设置为1

// 启动会话
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * 密码加密
 * @param string $password
 * @return string
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

/**
 * 密码验证
 * @param string $password
 * @param string $hash
 * @return bool
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * 清理输入数据
 * @param string $data
 * @return string
 */
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * 验证电子邮件格式
 * @param string $email
 * @return bool
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * 验证电话号码
 * @param string $phone
 * @return bool
 */
function validatePhone($phone) {
    // 允许任意格式的电话号码，至少包含7个数字
    // 可以包含 +、-、空格、括号等常见符号
    $cleaned = preg_replace('/[^\d]/', '', $phone);
    return strlen($cleaned) >= 7 && strlen($phone) <= 30;
}

/**
 * 验证马来西亚车牌号
 * @param string $plate
 * @return bool
 */
function validatePlateNumber($plate) {
    // 马来西亚车牌格式：通常为字母+数字组合
    return preg_match('/^[A-Z]{1,3}\d{1,4}[A-Z]?$/i', str_replace(' ', '', $plate));
}

/**
 * 生成CSRF令牌
 * @return string
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * 验证CSRF令牌
 * @param string $token
 * @return bool
 */
function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * 检查用户是否已登录
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['username']);
}

/**
 * 获取客户端IP地址
 * @return string
 */
function getClientIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}

/**
 * 重定向到指定页面
 * @param string $url
 */
function redirect($url) {
    header("Location: $url");
    exit();
}
?>

