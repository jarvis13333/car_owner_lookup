<?php
/**
 * 移动端车牌扫描/查询页面
 * Mobile License Plate Scan/Search Page
 */

require_once 'config/security.php';
require_once 'config/language.php';

// 设置设备类型为移动端
$_SESSION['device_type'] = 'mobile';

$csrf_token = generateCSRFToken();
$is_logged_in = isLoggedIn();
?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?php echo t('scan.title'); ?> - <?php echo t('nav.system_name'); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Tesseract.js for OCR - 使用最新版本提高准确率 -->
    <script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>
    <link rel="stylesheet" href="assets/css/comic-mobile.css">
    <style>
        body { font-size: 16px; padding-bottom: 60px; }
    </style>
</head>
<body>
    <!-- 移动端头部 -->
    <div class="mobile-header">
        <h1>🔍 <?php echo t('scan.title'); ?></h1>
        <?php if ($is_logged_in): ?>
            <div class="user-info">
                <?php echo t('nav.welcome_user', ['username' => htmlspecialchars($_SESSION['username'])]); ?>
                <a href="process/switch_device.php?type=desktop" style="margin-left: 0.5rem;" title="<?php echo t('nav.switch_to_desktop'); ?>">💻</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- 主内容 -->
    <div class="mobile-container">
        <div class="mobile-card">
            <h2>🔍 <?php echo t('scan.title'); ?></h2>
            <p><?php echo t('scan.subtitle'); ?></p>

            <!-- 查询方式选择：摄像头优先 -->
            <div class="search-tabs">
                <button class="tab-btn active" data-tab="camera"><?php echo t('scan.camera_scan'); ?></button>
                <button class="tab-btn" data-tab="manual"><?php echo t('scan.manual_input'); ?></button>
                <button class="tab-btn" data-tab="upload"><?php echo t('scan.upload_image'); ?></button>
            </div>

            <div id="message-container"></div>

            <!-- 摄像头扫描方式 -->
            <div id="camera-tab" class="tab-content active">
                <div class="camera-container">
                    <div class="camera-notice">
                        <h3>📷 <?php echo t('scan.camera_scan'); ?></h3>
                        <p><?php echo t('scan.camera_hint'); ?></p>
                    </div>
                    
                    <!-- 摄像头视频流 -->
                    <div id="videoContainer" class="video-scan-wrapper" style="display: none;">
                        <div class="video-scan-frame">
                            <video id="cameraVideo" autoplay playsinline></video>
                        </div>
                        <canvas id="cameraCanvas" style="display: none;"></canvas>
                    </div>
                    
                    <!-- 识别状态显示 -->
                    <div id="recognitionStatus" style="display: none;">
                        <div id="statusText"><?php echo t('common.loading'); ?></div>
                        <div id="progressBar">
                            <div id="progressFill"></div>
                        </div>
                    </div>
                    
                    <div class="camera-controls">
                        <button id="startCamera" class="btn btn-primary">📷 <?php echo t('scan.btn_start_camera'); ?></button>
                        <button id="stopCamera" class="btn btn-secondary" style="display: none;">⏹ <?php echo t('scan.btn_stop_camera'); ?></button>
                    </div>
                </div>
            </div>

            <!-- 手动输入方式 -->
            <div id="manual-tab" class="tab-content">
                <form id="searchForm" method="POST" action="process/search_process.php">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    
                    <div class="form-group">
                        <label for="plate_number"><?php echo t('scan.plate_label'); ?></label>
                        <input type="text" id="plate_number" name="plate_number" required 
                               pattern="[A-Z]{1,3}\d{1,4}[A-Z]?"
                               placeholder="<?php echo t('scan.plate_placeholder'); ?>"
                               title="Malaysian plate format">
                        <small><?php echo t('scan.plate_placeholder'); ?></small>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">🔍 <?php echo t('scan.btn_search'); ?></button>
                    </div>
                </form>
            </div>

            <!-- 上传图片方式 -->
            <div id="upload-tab" class="tab-content">
                <div class="upload-container">
                    <div class="camera-notice">
                        <h3>📤 <?php echo t('scan.upload_image'); ?></h3>
                        <p><?php echo t('scan.upload_hint'); ?></p>
                    </div>
                    
                    <form id="uploadForm" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                        
                        <div class="upload-area" id="uploadArea">
                            <div class="upload-icon">📸</div>
                            <p class="upload-text"><?php echo t('scan.upload_hint'); ?></p>
                            <p class="upload-hint"><?php echo t('scan.upload_format'); ?></p>
                            <input type="file" id="plateImage" name="plate_image" 
                                   accept="image/jpeg,image/png,image/jpg" style="display: none;">
                        </div>

                        <div id="imagePreview" style="display: none;">
                            <img id="previewImg" src="" alt="Preview">
                            <div style="margin-top: 1rem;">
                                <button type="button" id="removeImage" class="btn btn-secondary"><?php echo t('common.delete'); ?></button>
                            </div>
                        </div>
                        
                        <!-- 识别状态显示 -->
                        <div id="uploadStatus" style="display: none;">
                            <div id="uploadStatusText"><?php echo t('common.loading'); ?></div>
                            <div id="uploadProgressBar">
                                <div id="uploadProgressFill"></div>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="button" id="recognizeBtn" class="btn btn-primary" style="display: none;">
                                🔍 <?php echo t('scan.btn_search'); ?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- 查询结果显示区域 -->
            <div id="searchResult" style="display: none;">
                <div class="result-header">
                    <h3><?php echo t('scan.search_result'); ?></h3>
                    <button id="newSearch" class="btn btn-secondary" style="padding: 0.5rem 1rem; flex: none; font-size: 0.9rem;"><?php echo t('common.search'); ?></button>
                </div>
                <div id="resultContent"></div>
            </div>
        </div>
    </div>

    <!-- 底部导航 -->
    <div class="mobile-bottom-nav">
        <a href="index_mobile.php">
            <div class="icon">🏠</div>
            <span><?php echo t('common.home'); ?></span>
        </a>
        <a href="scan_mobile.php" class="active">
            <div class="icon">🔍</div>
            <span><?php echo t('nav.plate_search'); ?></span>
        </a>
        <?php if ($is_logged_in): ?>
            <a href="dashboard_mobile.php">
                <div class="icon">📋</div>
                <span><?php echo t('nav.my_info'); ?></span>
            </a>
            <a href="process/logout_process.php">
                <div class="icon">🚪</div>
                <span><?php echo t('common.logout'); ?></span>
            </a>
        <?php else: ?>
            <a href="login.php">
                <div class="icon">🔑</div>
                <span><?php echo t('common.login'); ?></span>
            </a>
        <?php endif; ?>
    </div>

    <?php echo langBootstrapScript(); ?>
    <script src="assets/js/translations.js?v=3.0.0"></script>
    <script src="assets/js/language.js?v=3.0.0"></script>
    <script src="assets/js/scan.js?v=3.0.0"></script>
</body>
</html>

