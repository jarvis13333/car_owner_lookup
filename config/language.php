<?php
/**
 * 多语言配置
 * Multi-language Configuration
 * Konfigurasi Berbilang Bahasa
 */

// 启动会话（如果尚未启动）
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 支持的语言
$supported_languages = [
    'en' => 'English',
    'zh' => '中文',
    'ms' => 'Bahasa Melayu'
];

// 获取当前语言
function getCurrentLanguage() {
    // 优先级: GET参数 > SESSION > 默认英文
    if (isset($_GET['lang']) && in_array($_GET['lang'], ['zh', 'en', 'ms'])) {
        $_SESSION['lang'] = $_GET['lang'];
        return $_GET['lang'];
    }
    
    if (isset($_SESSION['lang'])) {
        return $_SESSION['lang'];
    }
    
    // 默认英文
    $_SESSION['lang'] = 'en';
    return 'en';
}

// 设置当前语言
$current_lang = getCurrentLanguage();

// 加载语言文件
$translations = [];
$lang_file = __DIR__ . "/lang/{$current_lang}.php";
if (file_exists($lang_file)) {
    $translations = require $lang_file;
}

/**
 * 获取翻译文本
 * @param string $key 翻译键
 * @param array $params 参数替换
 * @return string 翻译文本
 */
function t($key, $params = []) {
    global $translations;
    
    $keys = explode('.', $key);
    $value = $translations;
    
    foreach ($keys as $k) {
        if (isset($value[$k])) {
            $value = $value[$k];
        } else {
            return $key; // 如果找不到翻译，返回键名
        }
    }
    
    // 参数替换
    if (!empty($params)) {
        foreach ($params as $param_key => $param_value) {
            $value = str_replace("{{$param_key}}", $param_value, $value);
        }
    }
    
    return $value;
}

/**
 * 从 "English | Malay | 中文" 多语言字段中取当前语言文案
 */
function localizeMultilang($value, $lang = null) {
    if ($value === null || $value === '') {
        return '';
    }

    $lang = $lang ?: getCurrentLanguage();
    $parts = array_values(array_filter(array_map('trim', explode('|', (string)$value)), function ($part) {
        return $part !== '';
    }));

    if (count($parts) <= 1) {
        return $parts[0] ?? (string)$value;
    }

    // 三段：en | ms | zh
    if (count($parts) >= 3) {
        $indexMap = ['en' => 0, 'ms' => 1, 'zh' => 2];
        $index = $indexMap[$lang] ?? 0;
        return $parts[$index] ?? $parts[0];
    }

    // 两段：通常是 en | zh
    if ($lang === 'zh') {
        return $parts[1] ?? $parts[0];
    }

    return $parts[0];
}

/**
 * 输出前端语言引导脚本（必须在 translations.js 之前）
 */
function langBootstrapScript() {
    $lang = getCurrentLanguage();
    return '<script>window.APP_LANG=' . json_encode($lang) . ';</script>';
}

/**
 * 获取语言切换器HTML
 */
function getLanguageSwitcher() {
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
    
    $html = '<div class="language-switcher" style="position: relative; display: inline-block;">';
    $html .= '<button class="lang-btn" id="langBtn" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; background-color: white; border: 1px solid #e2e8f0; border-radius: 0.375rem; cursor: pointer; font-size: 0.9rem; color: #1e293b;">';
    $html .= '<span class="lang-icon" style="font-size: 1.2rem;">🌐</span>';
    $html .= '<span class="lang-text" style="font-weight: 500;">' . htmlspecialchars($supported_languages[$current_lang]) . '</span>';
    $html .= '</button>';
    $html .= '<div class="lang-dropdown" id="langDropdown" style="position: absolute; top: 100%; right: 0; margin-top: 0.5rem; background-color: white; border: 1px solid #e2e8f0; border-radius: 0.375rem; box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1); min-width: 160px; z-index: 1000; display: none;">';
    
    foreach ($supported_languages as $code => $name) {
        $query_params['lang'] = $code;
        $url = $base_url . '?' . http_build_query($query_params);
        $active = ($code === $current_lang) ? 'active' : '';
        $activeStyle = ($code === $current_lang) ? 'background-color: #2563eb; color: white; font-weight: 600;' : 'color: #1e293b;';
        
        $html .= '<a href="' . htmlspecialchars($url) . '" class="lang-option ' . $active . '" style="display: block; padding: 0.75rem 1rem; color: #1e293b; text-decoration: none; transition: all 0.2s; border-bottom: 1px solid #e2e8f0; ' . $activeStyle . '">';
        $html .= htmlspecialchars($name);
        $html .= '</a>';
    }
    
    $html .= '</div>';
    $html .= '</div>';
    
    return $html;
}

