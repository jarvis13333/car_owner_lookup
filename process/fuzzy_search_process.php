<?php
/**
 * 模糊匹配查询处理脚本
 * Fuzzy Search Process Script
 * 
 * 当OCR识别结果不完全准确时，在数据库中查找最相似的车牌
 */

require_once '../config/database.php';
require_once '../config/security.php';
require_once '../config/language.php';

header('Content-Type: application/json; charset=utf-8');

// 只接受POST请求
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => t('api.invalid_method')]);
    exit();
}

// 验证CSRF令牌
if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
    echo json_encode(['success' => false, 'message' => t('api.invalid_csrf')]);
    exit();
}

// 获取OCR识别的车牌号
$ocr_plate = strtoupper(sanitizeInput($_POST['plate_number'] ?? ''));

// 验证输入
if (empty($ocr_plate)) {
    echo json_encode(['success' => false, 'message' => t('api.plate_required')]);
    exit();
}

// 连接数据库
$conn = getDBConnection();
if (!$conn) {
    echo json_encode(['success' => false, 'message' => t('api.db_failed')]);
    exit();
}

// 获取所有车牌号
$sql = "SELECT plate_number FROM vehicles";
$result = $conn->query($sql);

if (!$result) {
    closeDBConnection($conn);
    echo json_encode(['success' => false, 'message' => t('api.query_failed')]);
    exit();
}

$all_plates = [];
while ($row = $result->fetch_assoc()) {
    $all_plates[] = $row['plate_number'];
}

$result->close();

// 如果数据库为空
if (empty($all_plates)) {
    closeDBConnection($conn);
    echo json_encode([
        'success' => true,
        'exact_match' => false,
        'suggestions' => [],
        'message' => t('scan.no_data_error')
    ]);
    exit();
}

// 计算相似度
$similarities = [];
foreach ($all_plates as $db_plate) {
    $similarity = calculateSimilarity($ocr_plate, $db_plate);
    $similarities[] = [
        'plate_number' => $db_plate,
        'similarity' => $similarity,
        'distance' => levenshteinDistance($ocr_plate, $db_plate)
    ];
}

// 按相似度降序排序
usort($similarities, function($a, $b) {
    if ($a['similarity'] == $b['similarity']) {
        return $a['distance'] - $b['distance'];
    }
    return $b['similarity'] - $a['similarity'];
});

// 检查是否有完全匹配
$exact_match = false;
if ($similarities[0]['similarity'] >= 100) {
    $exact_match = true;
}

// 获取前5个最相似的结果
// 无论相似度多低，都返回至少1个最相似的车牌
$suggestions = array_slice($similarities, 0, 5);

// 确保至少有一个结果
if (empty($suggestions) && !empty($similarities)) {
    $suggestions = [$similarities[0]];
}

closeDBConnection($conn);

// 返回结果
echo json_encode([
    'success' => true,
    'ocr_result' => $ocr_plate,
    'exact_match' => $exact_match,
    'suggestions' => $suggestions,
    'message' => $exact_match ? '找到完全匹配' : (count($suggestions) > 0 ? '找到相似车牌' : '未找到相似车牌')
]);

/**
 * 🎯 改进的相似度计算算法
 * 专门针对车牌识别优化，考虑OCR常见错误
 */
function calculateSimilarity($str1, $str2) {
    $str1 = strtoupper($str1);
    $str2 = strtoupper($str2);
    
    // 完全匹配
    if ($str1 === $str2) {
        return 100;
    }
    
    $max_len = max(strlen($str1), strlen($str2));
    if ($max_len == 0) return 100;
    
    // 1️⃣ 基于编辑距离的相似度
    $distance = levenshteinDistance($str1, $str2);
    $similarity1 = (1 - ($distance / $max_len)) * 100;
    
    // 2️⃣ 基于相同字符的相似度
    similar_text($str1, $str2, $similarity2);
    
    // 3️⃣ 位置权重相似度（相同位置的字符权重更高）
    $position_match = 0;
    $min_len = min(strlen($str1), strlen($str2));
    for ($i = 0; $i < $min_len; $i++) {
        if ($str1[$i] === $str2[$i]) {
            $position_match++;
        }
    }
    $similarity3 = ($position_match / $max_len) * 100;
    
    // 4️⃣ OCR易混淆字符相似度（考虑常见OCR错误）
    $confusionPairs = [
        ['0', 'O'], ['0', 'D'], ['0', 'Q'],
        ['1', 'I'], ['1', 'L'], ['1', '7'],
        ['2', 'Z'],
        ['5', 'S'],
        ['6', 'G'], ['6', 'C'],
        ['8', 'B'],
        ['A', '4'], ['A', 'H'],
        ['E', 'F'],
        ['M', 'N'], ['M', 'W'],
        ['V', 'Y'], ['V', 'U'],
    ];
    
    $confusion_match = 0;
    for ($i = 0; $i < $min_len; $i++) {
        $c1 = $str1[$i];
        $c2 = $str2[$i];
        
        if ($c1 === $c2) {
            $confusion_match++; // 完全匹配
        } else {
            // 检查是否是易混淆字符对
            foreach ($confusionPairs as $pair) {
                if (($c1 === $pair[0] && $c2 === $pair[1]) || 
                    ($c1 === $pair[1] && $c2 === $pair[0])) {
                    $confusion_match += 0.7; // 易混淆字符给70%权重
                    break;
                }
            }
        }
    }
    $similarity4 = ($confusion_match / $max_len) * 100;
    
    // 5️⃣ 长度相似度（长度接近的更可能是正确的）
    $len_diff = abs(strlen($str1) - strlen($str2));
    $similarity5 = (1 - ($len_diff / $max_len)) * 100;
    
    // 综合相似度（加权平均）
    // 权重调整：更重视位置匹配和OCR混淆字符
    $final_similarity = 
        ($similarity1 * 0.25) +  // 编辑距离 25%
        ($similarity2 * 0.15) +  // 字符相似度 15%
        ($similarity3 * 0.30) +  // 位置匹配 30%（最重要）
        ($similarity4 * 0.25) +  // OCR混淆 25%（很重要）
        ($similarity5 * 0.05);   // 长度相似度 5%
    
    return round($final_similarity, 2);
}

/**
 * Levenshtein距离（编辑距离）
 */
function levenshteinDistance($str1, $str2) {
    $len1 = strlen($str1);
    $len2 = strlen($str2);
    
    // 创建距离矩阵
    $matrix = array();
    
    // 初始化第一行和第一列
    for ($i = 0; $i <= $len1; $i++) {
        $matrix[$i][0] = $i;
    }
    for ($j = 0; $j <= $len2; $j++) {
        $matrix[0][$j] = $j;
    }
    
    // 计算编辑距离
    for ($i = 1; $i <= $len1; $i++) {
        for ($j = 1; $j <= $len2; $j++) {
            $cost = ($str1[$i-1] === $str2[$j-1]) ? 0 : 1;
            
            $matrix[$i][$j] = min(
                $matrix[$i-1][$j] + 1,      // 删除
                $matrix[$i][$j-1] + 1,      // 插入
                $matrix[$i-1][$j-1] + $cost // 替换
            );
        }
    }
    
    return $matrix[$len1][$len2];
}
?>

