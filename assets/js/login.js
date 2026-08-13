/**
 * 登录页面JavaScript
 * Login Page JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');
    const messageContainer = document.getElementById('message-container');

    // 表单提交处理
    if (loginForm) {
        loginForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            // 清除之前的消息
            messageContainer.innerHTML = '';

            // 获取表单数据
            const formData = new FormData(loginForm);

            // 显示加载状态
            const submitBtn = loginForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="loading"></span> ' + t('login.logging_in');

            try {
                const response = await fetch('process/login_process.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    showMessage(result.message, 'success');
                    setTimeout(() => {
                        window.location.href = result.redirect || 'scan.php';
                    }, 1000);
                } else {
                    showMessage(result.message, 'error');
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                }
            } catch (error) {
                console.error('Error:', error);
                showMessage(t('login.error_occurred'), 'error');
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
