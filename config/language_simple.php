<?php
/**
 * 简化版语言切换器（备用方案）
 * Simple Language Switcher (Backup Solution)
 */

function getSimpleLanguageSwitcher() {
    global $supported_languages, $current_lang;
    
    $current_url = $_SERVER['REQUEST_URI'];
    $url_parts = parse_url($current_url);
    $base_url = $url_parts['path'];
    
    // 移除已有的lang参数
    $query_params = [];
    if (isset($url_parts['query'])) {
        parse_str($url_parts['query'], $query_params);
        unset($query_params['lang']);
    }
    
    $html = '<div class="language-switcher-simple" style="position: relative; display: inline-block;">';
    
    // 当前语言显示
    $html .= '<div class="current-lang" style="display: inline-block; padding: 0.5rem 1rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 0.375rem; cursor: pointer;" onclick="toggleSimpleLang()">';
    $html .= '<span style="margin-right: 0.5rem;">🌐</span>';
    $html .= '<span>' . htmlspecialchars($supported_languages[$current_lang]) . '</span>';
    $html .= '</div>';
    
    // 语言选项（默认隐藏）
    $html .= '<div class="lang-options" id="simpleLangOptions" style="position: absolute; top: 100%; right: 0; margin-top: 0.5rem; background: white; border: 1px solid #e2e8f0; border-radius: 0.375rem; box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1); min-width: 160px; z-index: 1000; display: none;">';
    
    foreach ($supported_languages as $code => $name) {
        $query_params['lang'] = $code;
        $url = $base_url . '?' . http_build_query($query_params);
        $active = ($code === $current_lang) ? 'active' : '';
        $activeStyle = ($code === $current_lang) ? 'background-color: #2563eb; color: white; font-weight: 600;' : 'color: #1e293b;';
        
        $html .= '<a href="' . htmlspecialchars($url) . '" class="lang-option ' . $active . '" style="display: block; padding: 0.75rem 1rem; text-decoration: none; transition: all 0.2s; border-bottom: 1px solid #e2e8f0; ' . $activeStyle . '">';
        $html .= htmlspecialchars($name);
        $html .= '</a>';
    }
    
    $html .= '</div>';
    $html .= '</div>';
    
    // 添加JavaScript
    $html .= '<script>
    function toggleSimpleLang() {
        const options = document.getElementById("simpleLangOptions");
        if (options.style.display === "none") {
            options.style.display = "block";
        } else {
            options.style.display = "none";
        }
    }
    
    // 点击页面其他地方关闭
    document.addEventListener("click", function(e) {
        const switcher = document.querySelector(".language-switcher-simple");
        const options = document.getElementById("simpleLangOptions");
        if (switcher && !switcher.contains(e.target)) {
            options.style.display = "none";
        }
    });
    </script>';
    
    return $html;
}
?>



