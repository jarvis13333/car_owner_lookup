<?php
/**
 * 用户登录页面
 * User Login Page
 */

require_once 'config/security.php';
require_once 'config/language.php';

// 如果已登录，重定向到首页
if (isLoggedIn()) {
    redirect('index.php');
}

$csrf_token = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('login.title'); ?> - <?php echo t('nav.system_name'); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="device-picker device-picker--page" role="group" aria-label="<?php echo t('login.device_type_label'); ?>">
        <div class="device-picker-options">
            <label class="device-option" title="<?php echo t('login.device_desktop'); ?>">
                <input type="radio" name="device_type" value="desktop" form="loginForm" checked required>
                <span class="device-option-card">
                    <span class="device-option-icon" aria-hidden="true">💻</span>
                    <span class="device-option-text"><?php echo t('login.device_desktop'); ?></span>
                </span>
            </label>
            <label class="device-option" title="<?php echo t('login.device_mobile'); ?>">
                <input type="radio" name="device_type" value="mobile" form="loginForm" required>
                <span class="device-option-card">
                    <span class="device-option-icon" aria-hidden="true">📱</span>
                    <span class="device-option-text"><?php echo t('login.device_mobile'); ?></span>
                </span>
            </label>
        </div>
    </div>

    <div class="container">
        <div class="auth-card">
            <form id="loginForm" method="POST" action="process/login_process.php">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">

                <div class="auth-header">
                    <h1>🚗 <?php echo t('nav.system_name'); ?></h1>
                    <h2><?php echo t('login.title'); ?></h2>
                </div>

                <!-- 语言切换器 -->
                <div style="text-align: center; margin-bottom: 1.5rem;">
                    <?php echo getLanguageSwitcher(); ?>
                </div>

                <div id="message-container"></div>
                
                <div class="form-group">
                    <label for="username"><?php echo t('login.username_label'); ?></label>
                    <input type="text" id="username" name="username" required 
                           value="admin"
                           placeholder="<?php echo t('login.username_placeholder'); ?>">
                </div>

                <div class="form-group">
                    <label for="password"><?php echo t('login.password_label'); ?></label>
                    <input type="password" id="password" name="password" required 
                           value="password"
                           placeholder="<?php echo t('login.password_placeholder'); ?>">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><?php echo t('login.btn_login'); ?></button>
                    <a href="register.php" class="btn btn-secondary"><?php echo t('login.no_account'); ?></a>
                </div>

                <div class="form-footer">
                    <a href="scan.php" class="link"><?php echo t('login.direct_search'); ?></a>
                    <span style="margin: 0 0.5rem;">|</span>
                    <a href="index.php" class="link">← <?php echo t('login.back_home'); ?></a>
                </div>
            </form>
        </div>
    </div>

    <?php echo langBootstrapScript(); ?>
    <script src="assets/js/translations.js?v=3.0.0"></script>
    <script src="assets/js/login.js?v=3.0.0"></script>
    <script src="assets/js/language.js"></script>
</body>
</html>
