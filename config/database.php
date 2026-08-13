<?php
/**
 * 数据库配置文件
 * Database Configuration File
 */

// 数据库连接参数
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'car_owner_lookup');
define('DB_CHARSET', 'utf8mb4');

/**
 * 获取数据库连接
 * @return mysqli|null
 */
function getDBConnection() {
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        // 检查连接
        if ($conn->connect_error) {
            error_log("数据库连接失败: " . $conn->connect_error);
            return null;
        }
        
        // 设置字符集
        $conn->set_charset(DB_CHARSET);
        
        return $conn;
    } catch (Exception $e) {
        error_log("数据库连接异常: " . $e->getMessage());
        return null;
    }
}

/**
 * 关闭数据库连接
 * @param mysqli $conn
 */
function closeDBConnection($conn) {
    if ($conn && !$conn->connect_error) {
        $conn->close();
    }
}

/**
 * 执行预处理查询（防SQL注入）
 * @param mysqli $conn
 * @param string $sql
 * @param array $params
 * @param string $types
 * @return mysqli_stmt|false
 */
function executeQuery($conn, $sql, $params = [], $types = '') {
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        error_log("SQL准备失败: " . $conn->error);
        return false;
    }
    
    if (!empty($params) && !empty($types)) {
        $stmt->bind_param($types, ...$params);
    }
    
    if (!$stmt->execute()) {
        error_log("SQL执行失败: " . $stmt->error);
        return false;
    }
    
    return $stmt;
}
?>

