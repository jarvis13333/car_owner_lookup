<?php
/**
 * 移动端用户仪表板
 * Mobile User Dashboard
 */

require_once 'config/database.php';
require_once 'config/security.php';
require_once 'config/language.php';

// 检查用户是否已登录
if (!isLoggedIn()) {
    redirect('login.php');
}

// 设置设备类型为移动端
$_SESSION['device_type'] = 'mobile';

$user_id = $_SESSION['user_id'];

// 获取用户信息
$conn = getDBConnection();
if (!$conn) {
    die('Database connection failed');
}

$sql = "SELECT username, email, full_name, phone_number, face_image, face_image_uploaded_at, created_at FROM users WHERE id = ?";
$stmt = executeQuery($conn, $sql, [$user_id], 'i');
$user_info = $stmt->get_result()->fetch_assoc();
$stmt->close();

// 获取用户的车辆信息
$sql = "SELECT plate_number, vehicle_type, brand, color, year, created_at FROM vehicles WHERE user_id = ?";
$stmt = executeQuery($conn, $sql, [$user_id], 'i');
$vehicles = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

closeDBConnection($conn);

$csrf_token = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?php echo t('dashboard.title'); ?> - <?php echo t('nav.system_name'); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/comic-mobile.css">
    <style>
        body { font-size: 16px; padding-bottom: 60px; }
    </style>
</head>
<body>
    <!-- 移动端头部 -->
    <div class="mobile-header">
        <h1>👤 <?php echo t('dashboard.title'); ?></h1>
        <div class="subtitle"><?php echo htmlspecialchars($_SESSION['username']); ?></div>
        <div class="switch-device">
            <a href="process/switch_device.php?type=desktop">💻 <?php echo t('nav.switch_to_desktop'); ?></a>
        </div>
    </div>

    <!-- 主内容 -->
    <div class="mobile-container">
        <!-- 个人信息卡片 -->
        <div class="mobile-card">
            <h2>📋 <?php echo t('dashboard.personal_info'); ?></h2>
            <div class="info-row">
                <span class="info-label"><?php echo t('dashboard.username'); ?></span>
                <span class="info-value"><?php echo htmlspecialchars($user_info['username']); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label"><?php echo t('dashboard.full_name'); ?></span>
                <span class="info-value"><?php echo htmlspecialchars(localizeMultilang($user_info['full_name'])); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label"><?php echo t('dashboard.email'); ?></span>
                <span class="info-value"><?php echo htmlspecialchars($user_info['email']); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label"><?php echo t('dashboard.phone'); ?></span>
                <span class="info-value"><?php echo htmlspecialchars($user_info['phone_number']); ?></span>
            </div>
        </div>

        <!-- 车辆信息卡片 -->
        <div class="mobile-card">
            <h2>🚗 <?php echo t('dashboard.my_vehicles'); ?></h2>
            <?php if (!empty($vehicles)): ?>
                <?php foreach ($vehicles as $vehicle): ?>
                <div class="vehicle-card">
                    <div class="vehicle-plate"><?php echo htmlspecialchars($vehicle['plate_number']); ?></div>
                    <div class="info-row">
                        <span class="info-label"><?php echo t('dashboard.vehicle_type'); ?></span>
                        <span class="info-value"><?php echo htmlspecialchars(localizeMultilang($vehicle['vehicle_type'])); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><?php echo t('dashboard.vehicle_brand'); ?></span>
                        <span class="info-value"><?php echo htmlspecialchars(localizeMultilang($vehicle['brand'])); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><?php echo t('dashboard.vehicle_color'); ?></span>
                        <span class="info-value"><?php echo htmlspecialchars(localizeMultilang($vehicle['color'])); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><?php echo t('dashboard.vehicle_year'); ?></span>
                        <span class="info-value"><?php echo htmlspecialchars($vehicle['year']); ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-muted"><?php echo t('dashboard.no_vehicles'); ?></p>
            <?php endif; ?>
        </div>

        <!-- 操作按钮 -->
        <div class="mobile-actions">
            <a href="scan_mobile.php" class="btn-primary">🔍 <?php echo t('dashboard.btn_search_plate'); ?></a>
            <a href="index_mobile.php" class="btn-secondary">← <?php echo t('dashboard.btn_back_home'); ?></a>
        </div>
    </div>

    <!-- 底部导航 -->
    <div class="mobile-bottom-nav">
        <a href="index_mobile.php">
            <div class="icon">🏠</div>
            <span><?php echo t('common.home'); ?></span>
        </a>
        <a href="scan_mobile.php">
            <div class="icon">🔍</div>
            <span><?php echo t('nav.plate_search'); ?></span>
        </a>
        <a href="dashboard_mobile.php" class="active">
            <div class="icon">📋</div>
            <span><?php echo t('nav.my_info'); ?></span>
        </a>
        <a href="process/logout_process.php">
            <div class="icon">🚪</div>
            <span><?php echo t('common.logout'); ?></span>
        </a>
    </div>

    <script src="assets/js/language.js"></script>
</body>
</html>
