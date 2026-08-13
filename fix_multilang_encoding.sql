-- 修复多语言示例数据中的中文乱码（需以 utf8mb4 导入）
SET NAMES utf8mb4;

UPDATE users SET full_name = 'Administrator | Pentadbir | 管理员' WHERE username = 'admin';

UPDATE vehicles SET
  vehicle_type = 'Sedan | 轿车',
  brand = 'Toyota | 丰田',
  color = 'Red | Merah | 红色'
WHERE plate_number = 'CCG8724';

UPDATE vehicles SET
  brand = 'BMW | 宝马',
  color = 'Black | Hitam | 黑色'
WHERE plate_number = 'ABC1234';

UPDATE vehicles SET
  vehicle_type = 'Truck | Trak | 卡车',
  brand = 'Ford | 福特',
  color = 'Blue | Biru | 蓝色'
WHERE plate_number = 'XYZ7890';

UPDATE vehicles SET
  vehicle_type = 'Sedan | 轿车',
  brand = 'Honda | 本田',
  color = 'White | Putih | 白色'
WHERE plate_number = 'WER4567';

UPDATE vehicles SET
  brand = 'Mazda | 马自达',
  color = 'Silver | Perak | 银色'
WHERE plate_number = 'QWE9876';

UPDATE vehicles SET
  vehicle_type = 'Sedan | 轿车',
  brand = 'Mercedes | 奔驰',
  color = 'White | Putih | 白色'
WHERE plate_number = 'DEF5678';

UPDATE vehicles SET
  brand = 'Audi | 奥迪',
  color = 'Gray | Kelabu | 灰色'
WHERE plate_number = 'GHI9012';
