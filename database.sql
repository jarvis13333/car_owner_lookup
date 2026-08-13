-- ================================================
-- 汽车信息管理系统数据库设计
-- Vehicle Information Management System Database Design
-- Reka Bentuk Pangkalan Data Sistem Maklumat Kenderaan
-- ================================================

CREATE DATABASE IF NOT EXISTS car_owner_lookup CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE car_owner_lookup;

-- ================================================
-- 1. 用户表 | Users Table | Jadual Pengguna
-- ================================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE COMMENT 'Username | Nama Pengguna | 用户名',
    email VARCHAR(100) NOT NULL UNIQUE COMMENT 'Email | Emel | 电子邮件',
    password VARCHAR(255) NOT NULL COMMENT 'Password (Hashed) | Kata Laluan (Hash) | 密码（加密）',
    full_name VARCHAR(100) NOT NULL COMMENT 'Full Name | Nama Penuh | 全名',
    phone_number VARCHAR(20) NOT NULL COMMENT 'Phone Number | Nombor Telefon | 电话号码',
    face_image VARCHAR(255) DEFAULT NULL COMMENT 'Face Image Path | Laluan Gambar Wajah | 人脸照片路径',
    face_image_uploaded_at TIMESTAMP NULL COMMENT 'Face Upload Time | Masa Muat Naik Wajah | 人脸上传时间',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Created Time | Masa Dicipta | 创建时间',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Updated Time | Masa Dikemaskini | 更新时间',
    INDEX idx_username (username),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci 
COMMENT='User Information | Maklumat Pengguna | 用户信息表';

-- ================================================
-- 2. 车辆信息表 | Vehicles Table | Jadual Kenderaan
-- ================================================
CREATE TABLE IF NOT EXISTS vehicles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL COMMENT 'User ID | ID Pengguna | 用户ID',
    plate_number VARCHAR(20) NOT NULL UNIQUE COMMENT 'Plate Number | Nombor Plat | 车牌号',
    vehicle_type VARCHAR(50) NOT NULL COMMENT 'Vehicle Type | Jenis Kenderaan | 车辆类型',
    brand VARCHAR(50) NOT NULL COMMENT 'Brand | Jenama | 品牌',
    color VARCHAR(30) NOT NULL COMMENT 'Color | Warna | 颜色',
    year INT NOT NULL COMMENT 'Year | Tahun | 年份',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Created Time | Masa Dicipta | 创建时间',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Updated Time | Masa Dikemaskini | 更新时间',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_plate_number (plate_number),
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci 
COMMENT='Vehicle Information | Maklumat Kenderaan | 车辆信息表';

-- ================================================
-- 3. 人脸数据表 | Faces Table | Jadual Wajah
-- ================================================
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

-- ================================================
-- 4. 查询日志表 | Search Logs Table | Jadual Log Carian
-- ================================================
CREATE TABLE IF NOT EXISTS search_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    plate_number VARCHAR(20) NOT NULL COMMENT 'Plate Number | Nombor Plat | 车牌号',
    search_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Search Time | Masa Carian | 查询时间',
    ip_address VARCHAR(45) COMMENT 'IP Address | Alamat IP | IP地址',
    user_agent TEXT COMMENT 'User Agent | Agen Pengguna | 用户代理',
    search_method ENUM('manual', 'ocr', 'face') DEFAULT 'manual' COMMENT 'Search Method | Kaedah Carian | 查询方法',
    INDEX idx_plate_number (plate_number),
    INDEX idx_search_time (search_time),
    INDEX idx_search_method (search_method)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci 
COMMENT='Plate Search Logs | Log Carian Plat | 车牌查询日志表';

-- ================================================
-- 插入示例数据 | Sample Data | Data Contoh
-- ================================================
-- 示例用户（密码为：password123）| Sample Users (password: password123) | Pengguna Contoh (kata laluan: password123)
INSERT INTO users (username, email, password, full_name, phone_number) VALUES
('admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator | Pentadbir | 管理员', '+60123456789'),
('johndoe', 'johndoe@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John Doe', '+60134567890'),
('janesmith', 'janesmith@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jane Smith', '+60145678901'),
('mikebrown', 'mikebrown@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Mike Brown', '+60156789012'),
('sarahlee', 'sarahlee@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Sarah Lee', '+60167890123');

-- 示例车辆数据 | Sample Vehicle Data | Data Kenderaan Contoh
INSERT INTO vehicles (user_id, plate_number, vehicle_type, brand, color, year) VALUES
(1, 'CCG8724', 'Sedan | 轿车', 'Toyota | 丰田', 'Red | Merah | 红色', 2022),
(2, 'ABC1234', 'SUV', 'BMW | 宝马', 'Black | Hitam | 黑色', 2021),
(3, 'XYZ7890', 'Truck | Trak | 卡车', 'Ford | 福特', 'Blue | Biru | 蓝色', 2020),
(4, 'WER4567', 'Sedan | 轿车', 'Honda | 本田', 'White | Putih | 白色', 2023),
(5, 'QWE9876', 'MPV', 'Mazda | 马自达', 'Silver | Perak | 银色', 2022),
(2, 'DEF5678', 'Sedan | 轿车', 'Mercedes | 奔驰', 'White | Putih | 白色', 2023),
(3, 'GHI9012', 'SUV', 'Audi | 奥迪', 'Gray | Kelabu | 灰色', 2021);
