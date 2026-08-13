/**
 * Excel导入页面JavaScript
 * Import Page JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    console.log('Import.js loaded');
    
    const importForm = document.getElementById('importForm');
    const uploadArea = document.getElementById('uploadArea');
    const excelFile = document.getElementById('excelFile');
    const filePreview = document.getElementById('filePreview');
    const fileName = document.getElementById('fileName');
    const fileSize = document.getElementById('fileSize');
    const removeFileBtn = document.getElementById('removeFile');
    const importBtn = document.getElementById('importBtn');
    const importOptions = document.getElementById('importOptions');
    const importProgress = document.getElementById('importProgress');
    const progressBar = document.getElementById('progressBar');
    const progressText = document.getElementById('progressText');
    const progressDetails = document.getElementById('progressDetails');
    const importResult = document.getElementById('importResult');
    const resultContent = document.getElementById('resultContent');
    const messageContainer = document.getElementById('message-container');

    // 点击上传区域
    uploadArea.addEventListener('click', function() {
        excelFile.click();
    });

    // 拖拽上传
    uploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        this.style.borderColor = '#2563eb';
        this.style.backgroundColor = '#eff6ff';
    });

    uploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        this.style.borderColor = '#e2e8f0';
        this.style.backgroundColor = 'transparent';
    });

    uploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        this.style.borderColor = '#e2e8f0';
        this.style.backgroundColor = 'transparent';

        const files = e.dataTransfer.files;
        if (files.length > 0) {
            handleFileSelect(files[0]);
        }
    });

    // 文件选择
    excelFile.addEventListener('change', function() {
        if (this.files.length > 0) {
            handleFileSelect(this.files[0]);
        }
    });

    // 移除文件
    removeFileBtn.addEventListener('click', function() {
        resetFileSelection();
    });

    // 表单提交
    importForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        if (!excelFile.files.length) {
            showMessage('请先选择Excel文件', 'error');
            return;
        }

        await handleImport();
    });

    /**
     * 处理文件选择
     */
    function handleFileSelect(file) {
        // 验证文件类型
        const validTypes = ['text/csv', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];
        const validExtensions = ['.csv', '.xls', '.xlsx'];
        const fileExtension = '.' + file.name.split('.').pop().toLowerCase();
        
        if (!validExtensions.includes(fileExtension)) {
            showMessage('请上传CSV、XLS或XLSX格式的文件', 'error');
            return;
        }

        // 验证文件大小（最大10MB）
        if (file.size > 10 * 1024 * 1024) {
            showMessage('文件大小不能超过10MB', 'error');
            return;
        }

        // 显示文件信息
        fileName.textContent = file.name;
        fileSize.textContent = formatFileSize(file.size);
        
        uploadArea.style.display = 'none';
        filePreview.style.display = 'block';
        importOptions.style.display = 'block';
        importBtn.disabled = false;

        showMessage('文件已选择，请点击"开始导入"按钮', 'success');
    }

    /**
     * 重置文件选择
     */
    function resetFileSelection() {
        excelFile.value = '';
        uploadArea.style.display = 'block';
        filePreview.style.display = 'none';
        importOptions.style.display = 'none';
        importBtn.disabled = true;
        importProgress.style.display = 'none';
        messageContainer.innerHTML = '';
    }

    /**
     * 处理导入
     */
    async function handleImport() {
        const formData = new FormData(importForm);
        
        // 显示进度
        importProgress.style.display = 'block';
        importResult.style.display = 'none';
        messageContainer.innerHTML = '';
        importBtn.disabled = true;
        progressBar.style.width = '0%';
        progressText.textContent = '正在上传文件...';
        progressDetails.textContent = '';

        try {
            // 模拟进度
            progressBar.style.width = '30%';

            const response = await fetch('process/import_process.php', {
                method: 'POST',
                body: formData
            });

            progressBar.style.width = '60%';
            progressText.textContent = '正在处理数据...';

            const result = await response.json();

            progressBar.style.width = '100%';
            progressText.textContent = '处理完成';

            if (result.success) {
                displayResult(result);
                showMessage('导入完成！', 'success');
            } else {
                if (result.errors && result.errors.length > 0) {
                    displayValidationErrors(result);
                } else {
                    showMessage(result.message, 'error');
                }
            }

        } catch (error) {
            console.error('导入错误:', error);
            showMessage('导入过程中发生错误', 'error');
            progressBar.style.width = '0%';
        } finally {
            importBtn.disabled = false;
        }
    }

    /**
     * 显示导入结果
     */
    function displayResult(result) {
        let html = '<div class="result-summary">';
        
        if (result.mode === 'validate_only') {
            html += '<div class="summary-item success">';
            html += '<h4>✅ 验证模式</h4>';
            html += '<p>数据验证完成，未实际导入</p>';
            html += '</div>';
        } else {
            html += '<div class="summary-item success">';
            html += '<h4>✅ 导入统计</h4>';
            html += `<p>成功导入：<strong>${result.imported || 0}</strong> 条</p>`;
            if (result.skipped > 0) {
                html += `<p>跳过重复：<strong>${result.skipped}</strong> 条</p>`;
            }
            if (result.failed > 0) {
                html += `<p style="color: #ef4444;">导入失败：<strong>${result.failed}</strong> 条</p>`;
            }
            html += `<p>总计：<strong>${result.total}</strong> 条</p>`;
            html += '</div>';
        }
        
        // 显示警告
        if (result.warnings && result.warnings.length > 0) {
            html += '<div class="summary-item warning">';
            html += '<h4>⚠️ 警告信息</h4>';
            html += '<ul>';
            result.warnings.forEach(warning => {
                html += `<li>${warning}</li>`;
            });
            html += '</ul>';
            html += '</div>';
        }
        
        // 显示错误
        if (result.errors && result.errors.length > 0) {
            html += '<div class="summary-item error">';
            html += '<h4>❌ 错误详情</h4>';
            html += '<ul>';
            result.errors.slice(0, 10).forEach(error => {
                html += `<li>第 ${error.row} 行：${error.error || error.errors.join(', ')}</li>`;
            });
            if (result.errors.length > 10) {
                html += `<li>...还有 ${result.errors.length - 10} 个错误</li>`;
            }
            html += '</ul>';
            html += '</div>';
        }
        
        html += '</div>';
        
        if (result.imported > 0) {
            html += '<div style="margin-top: 1.5rem; text-align: center;">';
            html += '<a href="scan.php" class="btn btn-primary">🔍 查询车牌</a>';
            html += '<button onclick="location.reload()" class="btn btn-secondary">继续导入</button>';
            html += '</div>';
        }
        
        resultContent.innerHTML = html;
        importResult.style.display = 'block';
        
        // 滚动到结果
        importResult.scrollIntoView({ behavior: 'smooth' });
    }

    /**
     * 显示验证错误
     */
    function displayValidationErrors(result) {
        let html = '<div class="result-summary">';
        html += '<div class="summary-item error">';
        html += '<h4>❌ 数据验证失败</h4>';
        html += `<p>共 <strong>${result.total}</strong> 行数据</p>`;
        html += `<p>有效：<strong>${result.valid}</strong> 行</p>`;
        html += `<p style="color: #ef4444;">无效：<strong>${result.invalid}</strong> 行</p>`;
        html += '</div>';
        
        html += '<div class="summary-item error">';
        html += '<h4>错误详情</h4>';
        html += '<ul>';
        result.errors.slice(0, 20).forEach(error => {
            html += `<li><strong>第 ${error.row} 行：</strong>${error.errors.join('; ')}</li>`;
        });
        if (result.errors.length > 20) {
            html += `<li>...还有 ${result.errors.length - 20} 个错误</li>`;
        }
        html += '</ul>';
        html += '</div>';
        
        html += '<div class="info-box" style="margin-top: 1rem;">';
        html += '<p><strong>建议：</strong></p>';
        html += '<ul>';
        html += '<li>检查并修正Excel中的错误数据</li>';
        html += '<li>或启用"跳过重复"选项忽略错误行</li>';
        html += '<li>确保所有必填字段都已填写</li>';
        html += '<li>检查数据格式是否符合要求</li>';
        html += '</ul>';
        html += '</div>';
        
        html += '</div>';
        
        resultContent.innerHTML = html;
        importResult.style.display = 'block';
        importResult.scrollIntoView({ behavior: 'smooth' });
        
        showMessage(result.message, 'error');
    }

    /**
     * 格式化文件大小
     */
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
    }

    /**
     * 显示消息
     */
    function showMessage(message, type) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message message-${type} fade-in`;
        messageDiv.textContent = message;
        messageContainer.innerHTML = '';
        messageContainer.appendChild(messageDiv);
        messageDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
});

/**
 * 切换示例数据显示
 */
function toggleExample() {
    const example = document.getElementById('exampleData');
    if (example.style.display === 'none') {
        example.style.display = 'block';
    } else {
        example.style.display = 'none';
    }
}

