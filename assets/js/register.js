/**
 * 注册页面JavaScript
 * Registration Page JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    console.log('Register.js loaded'); // 调试信息
    
    const registerForm = document.getElementById('registerForm');
    const messageContainer = document.getElementById('message-container');
    
    if (!registerForm) {
        console.error('Register form not found!');
        return;
    }
    
    console.log('Register form found');

    // 车牌号自动转大写
    const plateInput = document.getElementById('plate_number');
    if (plateInput) {
        plateInput.addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
    }

    // 人脸照片上传处理
    const faceUploadArea = document.getElementById('faceUploadArea');
    const faceImageInput = document.getElementById('face_image');
    const facePreview = document.getElementById('facePreview');
    const facePreviewImg = document.getElementById('facePreviewImg');
    const removeFaceBtn = document.getElementById('removeFace');

    if (faceUploadArea && faceImageInput) {
        faceUploadArea.addEventListener('click', function() {
            faceImageInput.click();
        });

        faceImageInput.addEventListener('change', function() {
            if (this.files.length > 0) {
                const file = this.files[0];
                
                if (!file.type.match('image.*')) {
                    showMessage(t('face.invalid_image'), 'error');
                    return;
                }

                if (file.size > 5 * 1024 * 1024) {
                    showMessage(t('scan.image_too_large'), 'error');
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    facePreviewImg.src = e.target.result;
                    faceUploadArea.style.display = 'none';
                    facePreview.style.display = 'block';
                    showMessage(t('register.face_selected'), 'success');
                };
                reader.readAsDataURL(file);
            }
        });

        if (removeFaceBtn) {
            removeFaceBtn.addEventListener('click', function() {
                faceImageInput.value = '';
                facePreviewImg.src = '';
                facePreview.style.display = 'none';
                faceUploadArea.style.display = 'block';
            });
        }
    }

    // 表单提交处理
    if (registerForm) {
        registerForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            // 清除之前的消息
            messageContainer.innerHTML = '';

            // 获取表单数据
            const formData = new FormData(registerForm);

            // 验证密码匹配
            const password = formData.get('password');
            const confirmPassword = formData.get('confirm_password');

            if (password !== confirmPassword) {
                showMessage(t('register.password_mismatch'), 'error');
                return;
            }

            // 显示加载状态
            const submitBtn = registerForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="loading"></span> ' + t('register.registering');

            try {
                console.log('Sending registration request...');
                
                const response = await fetch('process/register_process.php', {
                    method: 'POST',
                    body: formData
                });

                console.log('Response status:', response.status);
                
                // 检查响应类型
                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    throw new Error(t('register.invalid_response'));
                }

                const result = await response.json();
                console.log('Response data:', result);

                if (result.success) {
                    showMessage(result.message, 'success');
                    setTimeout(() => {
                        window.location.href = result.redirect || 'scan.php';
                    }, 1500);
                } else {
                    showMessage(result.message, 'error');
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                }
            } catch (error) {
                console.error('Error:', error);
                showMessage(t('register.error_occurred', {error: error.message}), 'error');
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            }
        });
    }

    /**
     * 显示消息
     */
    function showMessage(message, type) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message message-${type} fade-in`;
        messageDiv.textContent = message;
        messageContainer.appendChild(messageDiv);

        // 滚动到消息
        messageDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
});

