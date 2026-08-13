<?php
/**
 * 车牌扫描/查询页面
 * License Plate Scan/Search Page
 */

require_once 'config/security.php';
require_once 'config/language.php';

// 检测设备类型，自动重定向到移动端
if (isset($_SESSION['device_type']) && $_SESSION['device_type'] === 'mobile') {
    redirect('scan_mobile.php');
}

// 设置设备类型为桌面端
if (!isset($_SESSION['device_type']) || $_SESSION['device_type'] !== 'desktop') {
    $_SESSION['device_type'] = 'desktop';
}

$csrf_token = generateCSRFToken();
$is_logged_in = isLoggedIn();
?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('scan.title'); ?> - <?php echo t('nav.system_name'); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Tesseract.js for OCR - 使用最新版本提高准确率 -->
    <script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="nav-logo">🚗 <?php echo t('nav.system_name'); ?></a>
            <div class="nav-menu">
                <a href="scan.php" class="nav-link active"><?php echo t('nav.plate_search'); ?></a>
                <?php if ($is_logged_in): ?>
                    <a href="dashboard.php" class="nav-link"><?php echo t('nav.my_info'); ?></a>
                    <span class="nav-user"><?php echo t('nav.welcome_user', ['username' => htmlspecialchars($_SESSION['username'])]); ?></span>
                    <a href="process/logout_process.php" class="nav-link"><?php echo t('common.logout'); ?></a>
                <?php else: ?>
                    <a href="login.php" class="nav-link"><?php echo t('common.login'); ?></a>
                    <a href="register.php" class="nav-link"><?php echo t('common.register'); ?></a>
                <?php endif; ?>
                <?php echo getLanguageSwitcher(); ?>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="scan-card">
            <div class="scan-header">
                <h2>🔍 <?php echo t('scan.title'); ?></h2>
                <p><?php echo t('scan.subtitle'); ?></p>
            </div>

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
                    <div class="camera-notice" style="background-color: #dbeafe; border-color: #3b82f6;">
                        <h3>📷 <?php echo t('scan.camera_scan'); ?></h3>
                        <p><?php echo t('scan.camera_hint'); ?></p>
                    </div>
                    
                    <!-- 摄像头视频流 -->
                    <div id="videoContainer" class="video-scan-wrapper" style="display: none; text-align: center; margin: 1rem 0;">
                        <div class="video-scan-frame">
                            <video id="cameraVideo" autoplay playsinline style="max-width: 100%; width: 600px; border-radius: 0.5rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1);"></video>
                        </div>
                        <canvas id="cameraCanvas" style="display: none;"></canvas>
                    </div>
                    
                    <!-- 识别状态显示 -->
                    <div id="recognitionStatus" style="display: none; margin: 1rem 0; padding: 1rem; background: #f0f9ff; border-radius: 0.5rem;">
                        <div id="statusText"><?php echo t('common.loading'); ?></div>
                        <div id="progressBar" style="margin-top: 0.5rem; height: 4px; background: #e5e7eb; border-radius: 2px; overflow: hidden;">
                            <div id="progressFill" style="height: 100%; width: 0%; background: #3b82f6; transition: width 0.3s;"></div>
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
                               style="text-transform: uppercase; font-size: 1.2rem; text-align: center;"
                               title="Malaysian plate format">
                        <small><?php echo t('scan.plate_placeholder'); ?></small>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary btn-lg">🔍 <?php echo t('scan.btn_search'); ?></button>
                    </div>
                </form>
            </div>

            <!-- 上传图片方式 -->
            <div id="upload-tab" class="tab-content">
                <div class="upload-container">
                    <div class="camera-notice" style="background-color: #dbeafe; border-color: #3b82f6;">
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

                        <div id="imagePreview" style="display: none; text-align: center; margin: 1rem 0;">
                            <img id="previewImg" src="" alt="Preview" style="max-width: 100%; max-height: 400px; border-radius: 0.5rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                            <div style="margin-top: 1rem;">
                                <button type="button" id="removeImage" class="btn btn-secondary"><?php echo t('common.delete'); ?></button>
                            </div>
                        </div>
                        
                        <!-- 识别状态显示 -->
                        <div id="uploadStatus" style="display: none; margin: 1rem 0; padding: 1rem; background: #f0f9ff; border-radius: 0.5rem;">
                            <div id="uploadStatusText"><?php echo t('common.loading'); ?></div>
                            <div id="uploadProgressBar" style="margin-top: 0.5rem; height: 4px; background: #e5e7eb; border-radius: 2px; overflow: hidden;">
                                <div id="uploadProgressFill" style="height: 100%; width: 0%; background: #3b82f6; transition: width 0.3s;"></div>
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
                    <button id="newSearch" class="btn btn-secondary btn-sm"><?php echo t('common.search'); ?></button>
                </div>
                <div id="resultContent"></div>
            </div>

            <!-- 最近查询记录 -->
            <?php if ($is_logged_in): ?>
            <div class="recent-searches">
                <h3><?php echo t('scan.search_result'); ?></h3>
                <div id="recentSearchList">
                    <p class="text-muted"><?php echo t('scan.no_result'); ?></p>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- 页面操作按钮 -->
            <div class="page-actions">
                <a href="index.php" class="btn btn-secondary">← <?php echo t('common.back'); ?></a>
                <?php if ($is_logged_in): ?>
                    <a href="dashboard.php" class="btn btn-outline-primary"><?php echo t('nav.my_info'); ?></a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-primary"><?php echo t('common.login'); ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php echo langBootstrapScript(); ?>
    <script src="assets/js/translations.js?v=3.0.0"></script>
    <script src="assets/js/language.js?v=3.0.0"></script>
    <script src="assets/js/scan.js?v=3.0.0"></script>
</body>
</html>
