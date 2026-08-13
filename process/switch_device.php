<?php
/**
 * 切换设备类型处理脚本
 * Switch Device Type Process Script
 */

require_once '../config/security.php';

// 检查用户是否已登录
if (!isLoggedIn()) {
    redirect('../login.php');
}

// 获取请求的设备类型
$device_type = $_GET['type'] ?? 'desktop';

// 验证设备类型
if (!in_array($device_type, ['desktop', 'mobile'])) {
    $device_type = 'desktop';
}

// 更新会话中的设备类型
$_SESSION['device_type'] = $device_type;

// 重定向到对应扫描页
$redirect_url = ($device_type === 'mobile') ? '../scan_mobile.php' : '../scan.php';
redirect($redirect_url);
?>

