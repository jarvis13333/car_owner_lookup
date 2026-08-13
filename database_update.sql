-- ================================================
-- 数据库更新脚本 - 添加多语言支持和人脸识别功能
-- Database Update Script - Add Multilingual Support and Face Recognition
-- Skrip Kemaskini Pangkalan Data - Tambah Sokongan Berbilang Bahasa
-- ================================================

USE car_owner_lookup;

-- ================================================
-- 1. 更新 users 表 - 添加人脸识别相关字段
-- Update users table - Add face recognition fields
-- ================================================

-- 检查并添加 face_image 字段
SET @dbname = DATABASE();
SET @tablename = 'users';
SET @columnname = 'face_image';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (column_name = @columnname)
  ) > 0,
  "SELECT 1",
  CONCAT("ALTER TABLE ", @tablename, " ADD ", @columnname, " VARCHAR(255) DEFAULT NULL COMMENT 'Face Image Path | Laluan Gambar Wajah | 人脸照片路径' AFTER phone_number")
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- 检查并添加 face_image_uploaded_at 字段
SET @columnname = 'face_image_uploaded_at';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (column_name = @columnname)
  ) > 0,
  "SELECT 1",
  CONCAT("ALTER TABLE ", @tablename, " ADD ", @columnname, " TIMESTAMP NULL COMMENT 'Face Upload Time | Masa Muat Naik Wajah | 人脸上传时间' AFTER face_image")
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- ================================================
-- 2. 更新表注释为多语言
-- Update table comments to multilingual
-- ================================================

ALTER TABLE users 
COMMENT='User Information | Maklumat Pengguna | 用户信息表';

ALTER TABLE vehicles 
COMMENT='Vehicle Information | Maklumat Kenderaan | 车辆信息表';

-- 检查 faces 表是否存在，如果不存在则创建
CREATE TABLE IF NOT EXISTS faces (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL COMMENT 'User ID | ID Pengguna | 用户ID',
    face_image VARCHAR(255) NOT NULL COMMENT 'Face Image Path | Laluan Gambar Wajah | 人脸图片路径',
    face_descriptor TEXT NOT NULL COMMENT 'Face Descriptor | Deskriptor Wajah | 人脸描述符',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Created Time | Masa Dicipta | 创建时间',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Updated Time | Masa Dikemaskini | 更新时间',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci 
COMMENT='Face Recognition Data | Data Pengecaman Wajah | 用户人脸识别数据表';

ALTER TABLE search_logs 
COMMENT='Plate Search Logs | Log Carian Plat | 车牌查询日志表';

-- ================================================
-- 3. 更新字段注释为多语言
-- Update column comments to multilingual
-- ================================================

-- 更新 users 表字段注释
ALTER TABLE users MODIFY COLUMN username VARCHAR(50) NOT NULL UNIQUE COMMENT 'Username | Nama Pengguna | 用户名';
ALTER TABLE users MODIFY COLUMN email VARCHAR(100) NOT NULL UNIQUE COMMENT 'Email | Emel | 电子邮件';
ALTER TABLE users MODIFY COLUMN password VARCHAR(255) NOT NULL COMMENT 'Password (Hashed) | Kata Laluan (Hash) | 密码（加密）';
ALTER TABLE users MODIFY COLUMN full_name VARCHAR(100) NOT NULL COMMENT 'Full Name | Nama Penuh | 全名';
ALTER TABLE users MODIFY COLUMN phone_number VARCHAR(20) NOT NULL COMMENT 'Phone Number | Nombor Telefon | 电话号码';
ALTER TABLE users MODIFY COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Created Time | Masa Dicipta | 创建时间';
ALTER TABLE users MODIFY COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Updated Time | Masa Dikemaskini | 更新时间';

-- 更新 vehicles 表字段注释
ALTER TABLE vehicles MODIFY COLUMN user_id INT NOT NULL COMMENT 'User ID | ID Pengguna | 用户ID';
ALTER TABLE vehicles MODIFY COLUMN plate_number VARCHAR(20) NOT NULL UNIQUE COMMENT 'Plate Number | Nombor Plat | 车牌号';
ALTER TABLE vehicles MODIFY COLUMN vehicle_type VARCHAR(50) NOT NULL COMMENT 'Vehicle Type | Jenis Kenderaan | 车辆类型';
ALTER TABLE vehicles MODIFY COLUMN brand VARCHAR(50) NOT NULL COMMENT 'Brand | Jenama | 品牌';
ALTER TABLE vehicles MODIFY COLUMN color VARCHAR(30) NOT NULL COMMENT 'Color | Warna | 颜色';
ALTER TABLE vehicles MODIFY COLUMN year INT NOT NULL COMMENT 'Year | Tahun | 年份';
ALTER TABLE vehicles MODIFY COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Created Time | Masa Dicipta | 创建时间';
ALTER TABLE vehicles MODIFY COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Updated Time | Masa Dikemaskini | 更新时间';

-- ================================================
-- 4. 检查并添加 search_logs 表缺失的字段
-- Check and add missing fields in search_logs table
-- ================================================

-- 检查并添加 ip_address 字段
SET @tablename = 'search_logs';
SET @columnname = 'ip_address';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (column_name = @columnname)
  ) > 0,
  "SELECT 1",
  CONCAT("ALTER TABLE ", @tablename, " ADD ", @columnname, " VARCHAR(45) COMMENT 'IP Address | Alamat IP | IP地址' AFTER search_time")
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- 检查并添加 user_agent 字段
SET @columnname = 'user_agent';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (column_name = @columnname)
  ) > 0,
  "SELECT 1",
  CONCAT("ALTER TABLE ", @tablename, " ADD ", @columnname, " TEXT COMMENT 'User Agent | Agen Pengguna | 用户代理' AFTER ip_address")
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- 检查并添加 search_method 字段
SET @columnname = 'search_method';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (column_name = @columnname)
  ) > 0,
  "SELECT 1",
  CONCAT("ALTER TABLE ", @tablename, " ADD ", @columnname, " ENUM('manual', 'ocr', 'face') DEFAULT 'manual' COMMENT 'Search Method | Kaedah Carian | 查询方法' AFTER user_agent")
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- 更新 search_logs 表字段注释（现在字段都存在了）
ALTER TABLE search_logs 
MODIFY COLUMN plate_number VARCHAR(20) NOT NULL COMMENT 'Plate Number | Nombor Plat | 车牌号';

ALTER TABLE search_logs 
MODIFY COLUMN search_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Search Time | Masa Carian | 查询时间';

-- 只有在字段存在时才更新注释
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE table_name = 'search_logs' AND table_schema = DATABASE() AND column_name = 'ip_address') > 0,
  "ALTER TABLE search_logs MODIFY COLUMN ip_address VARCHAR(45) COMMENT 'IP Address | Alamat IP | IP地址'",
  "SELECT 1"
));
PREPARE alterIfExists FROM @preparedStatement;
EXECUTE alterIfExists;
DEALLOCATE PREPARE alterIfExists;

SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE table_name = 'search_logs' AND table_schema = DATABASE() AND column_name = 'user_agent') > 0,
  "ALTER TABLE search_logs MODIFY COLUMN user_agent TEXT COMMENT 'User Agent | Agen Pengguna | 用户代理'",
  "SELECT 1"
));
PREPARE alterIfExists FROM @preparedStatement;
EXECUTE alterIfExists;
DEALLOCATE PREPARE alterIfExists;

SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE table_name = 'search_logs' AND table_schema = DATABASE() AND column_name = 'search_method') > 0,
  "ALTER TABLE search_logs MODIFY COLUMN search_method ENUM('manual', 'ocr', 'face') DEFAULT 'manual' COMMENT 'Search Method | Kaedah Carian | 查询方法'",
  "SELECT 1"
));
PREPARE alterIfExists FROM @preparedStatement;
EXECUTE alterIfExists;
DEALLOCATE PREPARE alterIfExists;

-- ================================================
-- 5. 添加索引（如果不存在）
-- Add indexes if not exist
-- ================================================

-- 为 search_logs 添加索引
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS WHERE table_schema = DATABASE() AND table_name = 'search_logs' AND index_name = 'idx_plate_number') > 0,
  "SELECT 1",
  "ALTER TABLE search_logs ADD INDEX idx_plate_number (plate_number)"
));
PREPARE addIndexIfNotExists FROM @preparedStatement;
EXECUTE addIndexIfNotExists;
DEALLOCATE PREPARE addIndexIfNotExists;

SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS WHERE table_schema = DATABASE() AND table_name = 'search_logs' AND index_name = 'idx_search_time') > 0,
  "SELECT 1",
  "ALTER TABLE search_logs ADD INDEX idx_search_time (search_time)"
));
PREPARE addIndexIfNotExists FROM @preparedStatement;
EXECUTE addIndexIfNotExists;
DEALLOCATE PREPARE addIndexIfNotExists;

SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS WHERE table_schema = DATABASE() AND table_name = 'search_logs' AND index_name = 'idx_search_method') > 0,
  "SELECT 1",
  "ALTER TABLE search_logs ADD INDEX idx_search_method (search_method)"
));
PREPARE addIndexIfNotExists FROM @preparedStatement;
EXECUTE addIndexIfNotExists;
DEALLOCATE PREPARE addIndexIfNotExists;

-- ================================================
-- 完成
-- Completed
-- Selesai
-- ================================================

SELECT '数据库更新完成！Database update completed! Kemaskini pangkalan data selesai!' AS Status;

