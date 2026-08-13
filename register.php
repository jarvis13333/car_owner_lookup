<?php
/**
 * 用户注册页面
 * User Registration Page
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
    <title><?php echo t('register.title'); ?> - <?php echo t('nav.system_name'); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="auth-card" style="max-width: 900px;">
            <div class="auth-header">
                <h1>🚗 <?php echo t('nav.system_name'); ?></h1>
                <h2><?php echo t('register.title'); ?></h2>
            </div>

            <!-- 语言切换器 -->
            <div style="text-align: center; margin-bottom: 1.5rem;">
                <?php echo getLanguageSwitcher(); ?>
            </div>

            <!-- 注册方式选择 -->
            <div class="register-tabs">
                <button class="register-tab-btn active" data-tab="single">
                    👤 <?php echo t('register.single_register'); ?>
                </button>
                <button class="register-tab-btn" data-tab="batch">
                    📊 <?php echo t('register.batch_import'); ?>
                </button>
            </div>

            <div id="message-container"></div>

            <!-- 单个注册表单 -->
            <div id="single-tab" class="register-tab-content active">
            <form id="registerForm" method="POST" action="process/register_process.php">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                
                <div class="form-section">
                    <h3><?php echo t('register.account_info'); ?></h3>
                    
                    <div class="form-group">
                        <label for="username"><?php echo t('register.username_label'); ?> *</label>
                        <input type="text" id="username" name="username" required 
                               pattern="[A-Za-z0-9_]{3,50}" 
                               title="<?php echo t('register.username_hint'); ?>">
                        <small><?php echo t('register.username_hint'); ?></small>
                    </div>

                    <div class="form-group">
                        <label for="email"><?php echo t('register.email_label'); ?> *</label>
                        <input type="email" id="email" name="email" required>
                        <small><?php echo t('register.email_hint'); ?></small>
                    </div>

                    <div class="form-group">
                        <label for="password"><?php echo t('register.password_label'); ?> *</label>
                        <input type="password" id="password" name="password" required 
                               minlength="8"
                               title="<?php echo t('register.password_hint'); ?>">
                        <small><?php echo t('register.password_hint'); ?></small>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password"><?php echo t('register.confirm_password'); ?> *</label>
                        <input type="password" id="confirm_password" name="confirm_password" required>
                    </div>
                </div>

                <div class="form-section">
                    <h3><?php echo t('register.personal_info'); ?></h3>
                    
                    <div class="form-group">
                        <label for="full_name"><?php echo t('register.full_name_label'); ?> *</label>
                        <input type="text" id="full_name" name="full_name" required 
                               maxlength="100">
                        <small><?php echo t('register.full_name_hint'); ?></small>
                    </div>

                    <div class="form-group">
                        <label for="phone_number"><?php echo t('register.phone_label'); ?> *</label>
                        <input type="tel" id="phone_number" name="phone_number" required 
                               minlength="7"
                               maxlength="30"
                               placeholder="<?php echo t('register.phone_placeholder'); ?>"
                               title="<?php echo t('register.phone_hint'); ?>">
                        <small><?php echo t('register.phone_hint'); ?></small>
                    </div>
                </div>

                <div class="form-section">
                    <h3><?php echo t('register.vehicle_info'); ?></h3>
                    
                    <div class="form-group">
                        <label for="plate_number"><?php echo t('register.plate_number_label'); ?> *</label>
                        <input type="text" id="plate_number" name="plate_number" required 
                               pattern="[A-Z]{1,3}\d{1,4}[A-Z]?"
                               placeholder="CCG8724"
                               style="text-transform: uppercase;"
                               title="<?php echo t('register.plate_number_hint'); ?>">
                        <small><?php echo t('register.plate_number_hint'); ?></small>
                    </div>

                    <div class="form-group">
                        <label for="vehicle_type"><?php echo t('register.vehicle_type_label'); ?> *</label>
                        <select id="vehicle_type" name="vehicle_type" required>
                            <option value=""><?php echo t('register.vehicle_type_placeholder'); ?></option>
                            <option value="<?php echo t('register.type_sedan'); ?>"><?php echo t('register.type_sedan'); ?></option>
                            <option value="<?php echo t('register.type_suv'); ?>"><?php echo t('register.type_suv'); ?></option>
                            <option value="<?php echo t('register.type_mpv'); ?>"><?php echo t('register.type_mpv'); ?></option>
                            <option value="<?php echo t('register.type_truck'); ?>"><?php echo t('register.type_truck'); ?></option>
                            <option value="<?php echo t('register.type_van'); ?>"><?php echo t('register.type_van'); ?></option>
                            <option value="<?php echo t('register.type_motorcycle'); ?>"><?php echo t('register.type_motorcycle'); ?></option>
                            <option value="<?php echo t('register.type_other'); ?>"><?php echo t('register.type_other'); ?></option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="brand"><?php echo t('register.brand_label'); ?> *</label>
                        <input type="text" id="brand" name="brand" required maxlength="50">
                        <small><?php echo t('register.brand_hint'); ?></small>
                    </div>

                    <div class="form-group">
                        <label for="color"><?php echo t('register.color_label'); ?> *</label>
                        <input type="text" id="color" name="color" required maxlength="30">
                        <small><?php echo t('register.color_hint'); ?></small>
                    </div>

                    <div class="form-group">
                        <label for="year"><?php echo t('register.year_label'); ?> *</label>
                        <input type="number" id="year" name="year" required 
                               min="1900" max="<?php echo date('Y') + 1; ?>"
                               placeholder="<?php echo date('Y'); ?>">
                        <small><?php echo t('register.year_hint'); ?></small>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><?php echo t('register.btn_register'); ?></button>
                    <a href="login.php" class="btn btn-secondary"><?php echo t('register.have_account'); ?></a>
                </div>
                
                <div class="form-footer" style="margin-top: 1rem;">
                    <a href="index.php" class="link">← <?php echo t('common.back'); ?></a>
                </div>
            </form>
            </div>

            <!-- 批量导入表单 -->
            <div id="batch-tab" class="register-tab-content">
                <div class="import-steps">
                    <div class="step-item">
                        <div class="step-icon">1</div>
                        <div class="step-content">
                            <h3><?php echo t('register.import_step1'); ?></h3>
                            <p><?php echo t('register.import_step1_desc'); ?></p>
                        </div>
                    </div>
                    <div class="step-item">
                        <div class="step-icon">2</div>
                        <div class="step-content">
                            <h3><?php echo t('register.import_step2'); ?></h3>
                            <p><?php echo t('register.import_step2_desc'); ?></p>
                        </div>
                    </div>
                    <div class="step-item">
                        <div class="step-icon">3</div>
                        <div class="step-content">
                            <h3><?php echo t('register.import_step3'); ?></h3>
                            <p><?php echo t('register.import_step3_desc'); ?></p>
                        </div>
                    </div>
                </div>

                <!-- 下载模板 -->
                <div class="template-section">
                    <h3>📥 <?php echo t('register.download_template_title'); ?></h3>
                    <p><?php echo t('register.download_template_desc'); ?></p>
                    <div style="margin-top: 1rem;">
                        <a href="process/download_template.php" class="btn btn-success" download>
                            ⬇️ <?php echo t('register.btn_download_template'); ?>
                        </a>
                        <a href="#example" class="btn btn-secondary" onclick="toggleExample()">
                            👁️ <?php echo t('register.btn_view_example'); ?>
                        </a>
                    </div>
                </div>

                <!-- 示例数据 -->
                <div id="exampleData" style="display: none; margin-top: 2rem;">
                    <h4>📋 Excel Template Format</h4>
                    <div class="table-container">
                        <table class="example-table">
                            <thead>
                                <tr>
                                    <th>Username*</th>
                                    <th>Email*</th>
                                    <th>Password*</th>
                                    <th>Full Name*</th>
                                    <th>Phone*</th>
                                    <th>Plate Number*</th>
                                    <th>Vehicle Type*</th>
                                    <th>Brand*</th>
                                    <th>Color*</th>
                                    <th>Year*</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>TestUser1</td>
                                    <td>user1@test.com</td>
                                    <td>Pass123456</td>
                                    <td>Test User 1</td>
                                    <td>+60123456789</td>
                                    <td>WXY1234</td>
                                    <td>Sedan</td>
                                    <td>Honda</td>
                                    <td>White</td>
                                    <td>2023</td>
                                </tr>
                                <tr>
                                    <td>TestUser2</td>
                                    <td>user2@test.com</td>
                                    <td>Pass123456</td>
                                    <td>Test User 2</td>
                                    <td>+60198765432</td>
                                    <td>PKR5678</td>
                                    <td>SUV</td>
                                    <td>Toyota</td>
                                    <td>Black</td>
                                    <td>2022</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="info-box" style="margin-top: 1rem;">
                        <h4>⚠️ Important Notes:</h4>
                        <ul>
                            <li>All columns marked with * are required</li>
                            <li>Username: 3-50 characters, letters, numbers and underscores only</li>
                            <li>Phone: Any format, at least 7 digits</li>
                            <li>Plate Number: Malaysian format, e.g. CCG8724</li>
                            <li>Do not modify the header row (first row)</li>
                        </ul>
                    </div>
                </div>

                <!-- 上传文件 -->
                <div class="upload-section" style="margin-top: 2rem;">
                    <h3>📤 <?php echo t('register.upload_title'); ?></h3>
                    <form id="importForm" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                        
                        <div class="upload-area" id="uploadArea">
                            <div class="upload-icon">📊</div>
                            <p class="upload-text"><?php echo t('register.upload_hint'); ?></p>
                            <p class="upload-hint"><?php echo t('register.upload_format'); ?></p>
                            <input type="file" id="excelFile" name="excel_file" 
                                   accept=".xlsx,.xls,.csv" style="display: none;">
                        </div>

                        <div id="filePreview" style="display: none; margin-top: 1rem; padding: 1rem; background: #f0f9ff; border-radius: 0.5rem;">
                            <div style="display: flex; align-items: center; gap: 1rem;">
                                <span style="font-size: 2rem;">📄</span>
                                <div style="flex: 1;">
                                    <div id="fileName" style="font-weight: bold;"></div>
                                    <div id="fileSize" style="color: #64748b; font-size: 0.875rem;"></div>
                                </div>
                                <button type="button" id="removeFile" class="btn btn-sm btn-secondary"><?php echo t('common.delete'); ?></button>
                            </div>
                        </div>

                        <!-- 导入选项 -->
                        <div class="import-options" style="margin-top: 1.5rem; display: none;" id="importOptions">
                            <h4><?php echo t('register.import_options'); ?></h4>
                            <label style="display: flex; align-items: center; gap: 0.5rem; margin-top: 0.5rem;">
                                <input type="checkbox" name="skip_duplicates" value="1" checked>
                                <span><?php echo t('register.skip_duplicates'); ?></span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 0.5rem; margin-top: 0.5rem;">
                                <input type="checkbox" name="validate_only" value="1">
                                <span><?php echo t('register.validate_only'); ?></span>
                            </label>
                        </div>

                        <!-- 进度显示 -->
                        <div id="importProgress" style="display: none; margin-top: 1rem;">
                            <div style="margin-bottom: 0.5rem;">
                                <span id="progressText"><?php echo t('common.loading'); ?></span>
                            </div>
                            <div style="height: 8px; background: #e5e7eb; border-radius: 4px; overflow: hidden;">
                                <div id="progressBar" style="height: 100%; width: 0%; background: #10b981; transition: width 0.3s;"></div>
                            </div>
                            <div id="progressDetails" style="margin-top: 0.5rem; font-size: 0.875rem; color: #64748b;"></div>
                        </div>

                        <div class="form-actions" style="margin-top: 2rem;">
                            <button type="submit" id="importBtn" class="btn btn-primary" disabled>
                                🚀 <?php echo t('register.btn_start_import'); ?>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- 导入结果 -->
                <div id="importResult" style="display: none; margin-top: 2rem;">
                    <h3>📊 <?php echo t('register.import_result'); ?></h3>
                    <div id="resultContent"></div>
                </div>

                <div class="form-footer" style="margin-top: 1rem;">
                    <a href="index.php" class="link">← <?php echo t('common.back'); ?></a>
                </div>
            </div>
        </div>
    </div>

    <?php echo langBootstrapScript(); ?>
    <script src="assets/js/translations.js?v=3.0.0"></script>
    <script src="assets/js/register.js?v=3.0.0"></script>
    <script src="assets/js/import.js"></script>
    <script src="assets/js/language.js"></script>
    <script>
        // 标签切换功能
        document.addEventListener('DOMContentLoaded', function() {
            const tabButtons = document.querySelectorAll('.register-tab-btn');
            const tabContents = document.querySelectorAll('.register-tab-content');

            tabButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const targetTab = this.getAttribute('data-tab');

                    // 移除所有active类
                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    tabContents.forEach(content => content.classList.remove('active'));

                    // 添加active类到当前tab
                    this.classList.add('active');
                    document.getElementById(`${targetTab}-tab`).classList.add('active');
                    
                    // 清除消息
                    document.getElementById('message-container').innerHTML = '';
                });
            });
        });

        // 切换示例数据显示
        function toggleExample() {
            const example = document.getElementById('exampleData');
            if (example.style.display === 'none') {
                example.style.display = 'block';
            } else {
                example.style.display = 'none';
            }
        }
    </script>
</body>
</html>
