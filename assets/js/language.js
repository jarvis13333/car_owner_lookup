/**
 * 语言切换器 JavaScript
 * Language Switcher JavaScript
 * Penukar Bahasa JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    // 等待一小段时间确保DOM完全加载
    setTimeout(function() {
        const langBtn = document.getElementById('langBtn');
        const langDropdown = document.getElementById('langDropdown');
        const languageSwitcher = document.querySelector('.language-switcher');

        if (!langBtn || !langDropdown || !languageSwitcher) {
            console.log('Language switcher elements not found');
            return;
        }

        // 初始状态：隐藏下拉菜单
        langDropdown.style.display = 'none';
        languageSwitcher.classList.remove('active');

        // 切换下拉菜单
        langBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            console.log('Language button clicked');
            
            if (languageSwitcher.classList.contains('active')) {
                languageSwitcher.classList.remove('active');
                langDropdown.style.display = 'none';
            } else {
                languageSwitcher.classList.add('active');
                langDropdown.style.display = 'block';
            }
        });

        // 点击页面其他地方关闭下拉菜单
        document.addEventListener('click', function(e) {
            if (!languageSwitcher.contains(e.target)) {
                languageSwitcher.classList.remove('active');
                langDropdown.style.display = 'none';
            }
        });

        // 阻止下拉菜单点击事件冒泡
        langDropdown.addEventListener('click', function(e) {
            e.stopPropagation();
        });

        // 添加CSS样式确保正确显示
        const style = document.createElement('style');
        style.textContent = `
            .language-switcher {
                position: relative !important;
                display: inline-block !important;
            }
            .lang-dropdown {
                position: absolute !important;
                top: 100% !important;
                right: 0 !important;
                margin-top: 0.5rem !important;
                background-color: white !important;
                border: 1px solid #e2e8f0 !important;
                border-radius: 0.375rem !important;
                box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1) !important;
                min-width: 160px !important;
                z-index: 1000 !important;
            }
            .language-switcher.active .lang-dropdown {
                display: block !important;
            }
            .lang-dropdown {
                display: none !important;
            }
            .lang-option {
                display: block !important;
                padding: 0.75rem 1rem !important;
                color: #1e293b !important;
                text-decoration: none !important;
                transition: all 0.2s !important;
                border-bottom: 1px solid #e2e8f0 !important;
            }
            .lang-option:last-child {
                border-bottom: none !important;
            }
            .lang-option:hover {
                background-color: #f8fafc !important;
                color: #2563eb !important;
            }
            .lang-option.active {
                background-color: #2563eb !important;
                color: white !important;
                font-weight: 600 !important;
            }
        `;
        document.head.appendChild(style);

        console.log('Language switcher initialized successfully');
    }, 100);
});