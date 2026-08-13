<?php
/**
 * 系统首页 — 直接进入车牌扫描
 * Home redirects to plate scan
 */

require_once 'config/security.php';
require_once 'config/language.php';

// 检测设备类型，跳转到对应扫描页
if (isset($_SESSION['device_type']) && $_SESSION['device_type'] === 'mobile') {
    redirect('scan_mobile.php');
}

$_SESSION['device_type'] = 'desktop';
redirect('scan.php');
