<?php
/**
 * 移动端首页 — 直接进入车牌扫描
 * Mobile home redirects to plate scan
 */

require_once 'config/security.php';
require_once 'config/language.php';

$_SESSION['device_type'] = 'mobile';
redirect('scan_mobile.php');
