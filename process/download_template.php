<?php
/**
 * Excel模板下载
 * Excel Template Download
 */

// 设置文件名
$filename = '车辆信息导入模板_' . date('Y-m-d') . '.csv';

// 设置HTTP头
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

// 输出UTF-8 BOM（让Excel正确识别中文）
echo "\xEF\xBB\xBF";

// CSV表头
$headers = [
    '用户名*',
    '邮箱*',
    '密码*',
    '全名*',
    '电话*',
    '车牌号*',
    '车辆类型*',
    '品牌*',
    '颜色*',
    '年份*'
];

// 输出表头
echo implode(',', $headers) . "\n";

// 输出示例数据（可选）
$examples = [
    ['TestUser1', 'user1@example.com', 'Password123', 'Test User 1', '0123456789', 'WXY1234', '轿车', '本田', '白色', '2023'],
    ['TestUser2', 'user2@example.com', 'Password123', 'Test User 2', '+60198765432', 'PKR5678', 'SUV', '丰田', '黑色', '2022'],
    ['TestUser3', 'user3@example.com', 'Password123', 'Test User 3', '(+86)13800138000', 'KUL9999', '卡车', '福特', '蓝色', '2021']
];

foreach ($examples as $row) {
    echo implode(',', $row) . "\n";
}

exit();
?>

