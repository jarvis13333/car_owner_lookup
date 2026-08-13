<?php
/**
 * 登出处理脚本
 * Logout Process Script
 */

require_once '../config/security.php';

// 清除所有会话变量
$_SESSION = array();

// 删除会话cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// 销毁会话
session_destroy();

// 重定向到车牌扫描页
redirect('../scan.php');
?>

