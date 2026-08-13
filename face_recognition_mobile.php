<?php
/**
 * 人脸识别已移除 — 重定向到车牌扫描
 */
require_once 'config/security.php';
$_SESSION['device_type'] = 'mobile';
redirect('scan_mobile.php');
