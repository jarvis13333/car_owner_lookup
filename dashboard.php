<?php
/**
 * 用户仪表板
 * User Dashboard
 */

require_once 'config/database.php';
require_once 'config/security.php';
require_once 'config/language.php';

// 检查用户是否已登录
if (!isLoggedIn()) {
    redirect('login.php');
}

// 检测设备类型，自动重定向到移动端
if (isset($_SESSION['device_type']) && $_SESSION['device_type'] === 'mobile') {
    redirect('dashboard_mobile.php');
}

// 设置设备类型为桌面端
if (!isset($_SESSION['device_type']) || $_SESSION['device_type'] !== 'desktop') {
    $_SESSION['device_type'] = 'desktop';
}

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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('dashboard.title'); ?> - <?php echo t('nav.system_name'); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="nav-logo">🚗 <?php echo t('nav.system_name'); ?></a>
            <div class="nav-menu">
                <a href="scan.php" class="nav-link"><?php echo t('nav.plate_search'); ?></a>
                <a href="dashboard.php" class="nav-link active"><?php echo t('nav.my_info'); ?></a>
                <span class="nav-user"><?php echo t('nav.welcome_user', ['username' => htmlspecialchars($_SESSION['username'])]); ?></span>
                <a href="process/switch_device.php?type=mobile" class="nav-link" title="<?php echo t('nav.switch_to_mobile'); ?>">📱</a>
                <a href="process/logout_process.php" class="nav-link"><?php echo t('common.logout'); ?></a>
                <?php echo getLanguageSwitcher(); ?>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="dashboard-header">
            <h1>👤 <?php echo t('dashboard.title'); ?></h1>
            <p><?php echo t('dashboard.subtitle'); ?></p>
        </div>

        <div class="dashboard-grid">
            <!-- 用户信息卡片 -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h2>📋 <?php echo t('dashboard.personal_info'); ?></h2>
                </div>
                <div class="card-content">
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
                    <div class="info-row">
                        <span class="info-label"><?php echo t('dashboard.register_time'); ?></span>
                        <span class="info-value"><?php echo date('Y-m-d H:i', strtotime($user_info['created_at'])); ?></span>
                    </div>
                </div>
            </div>

            <!-- 车辆信息卡片 -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h2>🚗 <?php echo t('dashboard.my_vehicles'); ?></h2>
                </div>
                <div class="card-content">
                    <?php if (!empty($vehicles)): ?>
                        <?php foreach ($vehicles as $vehicle): ?>
                        <div class="vehicle-item">
                            <div class="vehicle-plate">
                                <strong><?php echo htmlspecialchars($vehicle['plate_number']); ?></strong>
                            </div>
                            <div class="vehicle-details">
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
                                <div class="info-row">
                                    <span class="info-label"><?php echo t('dashboard.vehicle_register_time'); ?></span>
                                    <span class="info-value"><?php echo date('Y-m-d', strtotime($vehicle['created_at'])); ?></span>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted"><?php echo t('dashboard.no_vehicles'); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="dashboard-actions">
            <a href="scan.php" class="btn btn-primary">🔍 <?php echo t('dashboard.btn_search_plate'); ?></a>
            <a href="index.php" class="btn btn-secondary">← <?php echo t('dashboard.btn_back_home'); ?></a>
            <a href="process/logout_process.php" class="btn btn-outline-primary">🚪 <?php echo t('dashboard.btn_logout'); ?></a>
        </div>
    </div>

    <footer class="footer">
        <div class="footer-content">
            <p>&copy; <?php echo date('Y'); ?> <?php echo t('home.footer_copyright'); ?></p>
        </div>
    </footer>

    <script src="assets/js/language.js"></script>
</body>
</html>
