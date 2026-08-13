<?php
/**
 * Excel批量导入处理
 * Excel Import Process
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

// 检查文件上传
if (!isset($_FILES['excel_file']) || $_FILES['excel_file']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => t('api.upload_excel_required')]);
    exit();
}

$file = $_FILES['excel_file'];
$filePath = $file['tmp_name'];
$fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

// 检查文件类型
if (!in_array($fileExtension, ['csv', 'xls', 'xlsx'])) {
    echo json_encode(['success' => false, 'message' => t('api.excel_format')]);
    exit();
}

// 获取导入选项
$skipDuplicates = isset($_POST['skip_duplicates']) && $_POST['skip_duplicates'] == '1';
$validateOnly = isset($_POST['validate_only']) && $_POST['validate_only'] == '1';

try {
    // 读取CSV文件
    $data = [];
    if (($handle = fopen($filePath, 'r')) !== FALSE) {
        // 跳过UTF-8 BOM
        $bom = fread($handle, 3);
        if ($bom !== "\xEF\xBB\xBF") {
            rewind($handle);
        }
        
        // 读取表头
        $headers = fgetcsv($handle);
        if (!$headers) {
            throw new Exception('无法读取Excel表头');
        }
        
        // 读取数据行
        while (($row = fgetcsv($handle)) !== FALSE) {
            if (count($row) >= 10 && trim($row[0]) !== '') {
                $data[] = [
                    'username' => trim($row[0]),
                    'email' => trim($row[1]),
                    'password' => trim($row[2]),
                    'full_name' => trim($row[3]),
                    'phone_number' => trim($row[4]),
                    'plate_number' => strtoupper(trim($row[5])),
                    'vehicle_type' => trim($row[6]),
                    'brand' => trim($row[7]),
                    'color' => trim($row[8]),
                    'year' => intval(trim($row[9]))
                ];
            }
        }
        fclose($handle);
    } else {
        throw new Exception('无法打开文件');
    }
    
    if (empty($data)) {
        throw new Exception('Excel文件中没有有效数据');
    }
    
    // 验证数据
    $errors = [];
    $warnings = [];
    $validData = [];
    
    foreach ($data as $index => $row) {
        $rowNum = $index + 2; // Excel行号（从2开始，因为第1行是表头）
        $rowErrors = [];
        
        // 验证用户名
        if (empty($row['username'])) {
            $rowErrors[] = '用户名不能为空';
        } elseif (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $row['username'])) {
            $rowErrors[] = '用户名格式无效';
        }
        
        // 验证邮箱
        if (empty($row['email'])) {
            $rowErrors[] = '邮箱不能为空';
        } elseif (!validateEmail($row['email'])) {
            $rowErrors[] = '邮箱格式无效';
        }
        
        // 验证密码
        if (empty($row['password'])) {
            $rowErrors[] = '密码不能为空';
        } elseif (strlen($row['password']) < 8) {
            $rowErrors[] = '密码至少需要8个字符';
        }
        
        // 验证全名
        if (empty($row['full_name'])) {
            $rowErrors[] = '全名不能为空';
        }
        
        // 验证电话
        if (empty($row['phone_number'])) {
            $rowErrors[] = '电话不能为空';
        } elseif (!validatePhone($row['phone_number'])) {
            $rowErrors[] = '电话格式无效（至少需要7位数字）';
        }
        
        // 验证车牌号
        if (empty($row['plate_number'])) {
            $rowErrors[] = '车牌号不能为空';
        } elseif (!validatePlateNumber($row['plate_number'])) {
            $rowErrors[] = '车牌号格式无效';
        }
        
        // 验证年份
        $currentYear = date('Y');
        if ($row['year'] < 1900 || $row['year'] > ($currentYear + 1)) {
            $rowErrors[] = '年份无效（范围：1900-' . ($currentYear + 1) . '）';
        }
        
        // 验证其他必填字段
        if (empty($row['vehicle_type'])) {
            $rowErrors[] = '车辆类型不能为空';
        }
        if (empty($row['brand'])) {
            $rowErrors[] = '品牌不能为空';
        }
        if (empty($row['color'])) {
            $rowErrors[] = '颜色不能为空';
        }
        
        if (!empty($rowErrors)) {
            $errors[] = [
                'row' => $rowNum,
                'data' => $row,
                'errors' => $rowErrors
            ];
        } else {
            $validData[] = $row;
        }
    }
    
    // 如果有错误且不跳过，返回错误
    if (!empty($errors) && !$skipDuplicates) {
        echo json_encode([
            'success' => false,
            'message' => '数据验证失败，共 ' . count($errors) . ' 行有错误',
            'errors' => $errors,
            'total' => count($data),
            'valid' => count($validData),
            'invalid' => count($errors)
        ]);
        exit();
    }
    
    // 如果只是验证模式
    if ($validateOnly) {
        echo json_encode([
            'success' => true,
            'message' => '数据验证完成',
            'mode' => 'validate_only',
            'total' => count($data),
            'valid' => count($validData),
            'invalid' => count($errors),
            'errors' => $errors
        ]);
        exit();
    }
    
    // 开始导入数据
    $conn = getDBConnection();
    if (!$conn) {
        throw new Exception('数据库连接失败');
    }
    
    $imported = 0;
    $skipped = 0;
    $failed = [];
    
    foreach ($validData as $index => $row) {
        try {
            // 检查重复
            if ($skipDuplicates) {
                // 检查用户名
                $sql = "SELECT id FROM users WHERE username = ?";
                $stmt = executeQuery($conn, $sql, [$row['username']], 's');
                if ($stmt && $stmt->get_result()->num_rows > 0) {
                    $stmt->close();
                    $skipped++;
                    $warnings[] = "第 " . ($index + 2) . " 行：用户名 {$row['username']} 已存在，已跳过";
                    continue;
                }
                if ($stmt) $stmt->close();
                
                // 检查邮箱
                $sql = "SELECT id FROM users WHERE email = ?";
                $stmt = executeQuery($conn, $sql, [$row['email']], 's');
                if ($stmt && $stmt->get_result()->num_rows > 0) {
                    $stmt->close();
                    $skipped++;
                    $warnings[] = "第 " . ($index + 2) . " 行：邮箱 {$row['email']} 已存在，已跳过";
                    continue;
                }
                if ($stmt) $stmt->close();
                
                // 检查车牌号
                $sql = "SELECT id FROM vehicles WHERE plate_number = ?";
                $stmt = executeQuery($conn, $sql, [$row['plate_number']], 's');
                if ($stmt && $stmt->get_result()->num_rows > 0) {
                    $stmt->close();
                    $skipped++;
                    $warnings[] = "第 " . ($index + 2) . " 行：车牌号 {$row['plate_number']} 已存在，已跳过";
                    continue;
                }
                if ($stmt) $stmt->close();
            }
            
            // 开始事务
            $conn->begin_transaction();
            
            // 加密密码
            $hashedPassword = hashPassword($row['password']);
            
            // 插入用户
            $sql = "INSERT INTO users (username, email, password, full_name, phone_number) VALUES (?, ?, ?, ?, ?)";
            $stmt = executeQuery($conn, $sql, [
                $row['username'],
                $row['email'],
                $hashedPassword,
                $row['full_name'],
                $row['phone_number']
            ], 'sssss');
            
            if (!$stmt) {
                throw new Exception('用户数据插入失败');
            }
            
            $userId = $stmt->insert_id;
            $stmt->close();
            
            // 插入车辆
            $sql = "INSERT INTO vehicles (user_id, plate_number, vehicle_type, brand, color, year) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = executeQuery($conn, $sql, [
                $userId,
                $row['plate_number'],
                $row['vehicle_type'],
                $row['brand'],
                $row['color'],
                $row['year']
            ], 'issssi');
            
            if (!$stmt) {
                throw new Exception('车辆数据插入失败');
            }
            
            $stmt->close();
            
            // 提交事务
            $conn->commit();
            $imported++;
            
        } catch (Exception $e) {
            // 回滚事务
            if ($conn) {
                $conn->rollback();
            }
            $failed[] = [
                'row' => $index + 2,
                'data' => $row,
                'error' => $e->getMessage()
            ];
        }
    }
    
    closeDBConnection($conn);
    
    // 返回结果
    echo json_encode([
        'success' => true,
        'message' => '导入完成',
        'total' => count($data),
        'imported' => $imported,
        'skipped' => $skipped,
        'failed' => count($failed),
        'warnings' => $warnings,
        'errors' => $failed
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => '导入失败：' . $e->getMessage()
    ]);
}
?>

