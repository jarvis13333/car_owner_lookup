<?php
/**
 * 中文翻译
 * Chinese Translation
 */

return [
    // 通用
    'common' => [
        'home' => '首页',
        'login' => '登录',
        'logout' => '登出',
        'register' => '注册',
        'submit' => '提交',
        'cancel' => '取消',
        'save' => '保存',
        'delete' => '删除',
        'edit' => '编辑',
        'search' => '搜索',
        'back' => '返回',
        'welcome' => '欢迎',
        'loading' => '加载中...',
        'success' => '成功',
        'error' => '错误',
        'confirm' => '确认',
        'yes' => '是',
        'no' => '否',
    ],
    
    // 导航
    'nav' => [
        'system_name' => '汽车信息管理系统',
        'plate_search' => '车牌查询',
        'face_recognition' => '人脸识别',
        'my_info' => '我的信息',
        'welcome_user' => '欢迎，{username}',
        'switch_to_mobile' => '切换到移动端',
        'switch_to_desktop' => '切换到电脑端',
    ],
    
    // 首页
    'home' => [
        'title' => '马来西亚车辆信息管理系统',
        'subtitle' => '通过车牌号码快速查询车辆和车主信息',
        'btn_plate_search' => '车牌查询',
        'btn_face_recognition' => '人脸识别',
        'btn_register_vehicle' => '注册车辆',
        
        'features_title' => '系统特点',
        'feature_quick_search' => '快速查询',
        'feature_quick_search_desc' => '通过车牌号码快速查询车辆信息，支持手动输入、摄像头扫描和图片上传',
        'feature_secure' => '安全可靠',
        'feature_secure_desc' => '采用先进的加密技术保护用户数据，确保信息安全和隐私保护',
        'feature_mobile' => '移动友好',
        'feature_mobile_desc' => '响应式设计，支持手机、平板和电脑等各种设备访问',
        'feature_complete' => '信息完整',
        'feature_complete_desc' => '包含车辆类型、品牌、颜色、年份及车主联系方式等详细信息',
        'feature_batch' => '批量导入',
        'feature_batch_desc' => '支持Excel文件批量导入用户和车辆信息，提高录入效率（在注册页面）',
        'feature_face' => '人脸识别',
        'feature_face_desc' => '上传人脸照片，通过人脸识别快速查找车辆和车主信息',
        
        'how_it_works' => '使用流程',
        'step1_title' => '注册账户',
        'step1_desc' => '填写个人信息和车辆信息完成注册',
        'step2_title' => '查询车牌',
        'step2_desc' => '输入或扫描车牌号码进行查询',
        'step3_title' => '获取信息',
        'step3_desc' => '立即获取车辆和车主的详细信息',
        
        'functions_title' => '系统功能',
        'func_auth' => '用户注册与登录',
        'func_auth_desc' => '安全的用户认证系统，保护您的账户安全',
        'func_vehicle' => '车辆信息管理',
        'func_vehicle_desc' => '完整记录车辆信息，包括车牌、类型、品牌、颜色和年份',
        'func_multi_search' => '多种查询方式',
        'func_multi_search_desc' => '支持车牌查询（手动输入、摄像头、图片）和人脸识别查询',
        'func_history' => '查询历史记录',
        'func_history_desc' => '保存查询历史，方便快速查看之前查询的车辆信息',
        
        'cta_ready' => '准备好了吗？',
        'cta_desc' => '立即注册，开始使用车辆信息管理系统',
        'cta_register' => '立即注册',
        'cta_search' => '直接查询',
        
        'footer_copyright' => '马来西亚汽车信息管理系统. 保留所有权利.',
        'footer_privacy' => '您的隐私和安全是我们的首要任务',
    ],
    
    // 登录
    'login' => [
        'title' => '用户登录',
        'username_label' => '用户名或电子邮件',
        'username_placeholder' => '输入您的用户名或电子邮件',
        'password_label' => '密码',
        'password_placeholder' => '输入您的密码',
        'device_type_label' => '登录设备类型',
        'device_desktop' => '电脑端',
        'device_mobile' => '移动端',
        'btn_login' => '登录',
        'no_account' => '还没有账户？注册',
        'direct_search' => '直接扫描车牌查询',
        'back_home' => '返回首页',
    ],
    
    // 注册
    'register' => [
        'title' => '用户注册',
        'single_register' => '单个注册',
        'batch_import' => '批量导入',
        
        // 账户信息
        'account_info' => '账户信息',
        'username_label' => '用户名',
        'username_hint' => '3-50个字符，只能使用字母、数字和下划线',
        'email_label' => '电子邮件',
        'email_hint' => '请输入有效的电子邮件地址',
        'password_label' => '密码',
        'password_hint' => '至少8个字符',
        'confirm_password' => '确认密码',
        
        // 个人信息
        'personal_info' => '个人信息',
        'full_name_label' => '全名',
        'full_name_hint' => '请输入您的真实姓名',
        'phone_label' => '电话号码',
        'phone_placeholder' => '请输入电话号码',
        'phone_hint' => '支持任意格式，例如：+60123456789、0123456789、(+86)13800138000',
        'face_label' => '人脸照片（可选）',
        'face_hint' => '上传人脸照片后，其他用户可通过人脸识别快速找到您的车辆信息',
        'upload_or_capture' => '点击上传或拍摄人脸照片',
        'for_face_recognition' => '用于人脸识别查询功能',
        'remove_photo' => '移除照片',
        
        // 车辆信息
        'vehicle_info' => '车辆信息',
        'plate_number_label' => '车牌号',
        'plate_number_hint' => '例如：CCG8724、ABC1234',
        'vehicle_type_label' => '车辆类型',
        'vehicle_type_placeholder' => '请选择',
        'type_sedan' => '轿车',
        'type_suv' => 'SUV',
        'type_mpv' => 'MPV',
        'type_truck' => '卡车',
        'type_van' => '面包车',
        'type_motorcycle' => '摩托车',
        'type_other' => '其他',
        'brand_label' => '品牌',
        'brand_hint' => '例如：丰田、宝马、福特',
        'color_label' => '颜色',
        'color_hint' => '例如：红色、黑色、蓝色',
        'year_label' => '年份',
        'year_hint' => '车辆生产年份',
        
        'btn_register' => '注册',
        'have_account' => '已有账户？登录',
        
        // 批量导入
        'import_step1' => '下载模板',
        'import_step1_desc' => '下载Excel模板',
        'import_step2' => '填写数据',
        'import_step2_desc' => '在Excel中填写信息',
        'import_step3' => '上传导入',
        'import_step3_desc' => '上传文件完成导入',
        
        'download_template_title' => '第一步：下载Excel模板',
        'download_template_desc' => '请先下载标准模板，然后在模板中填写数据',
        'btn_download_template' => '下载Excel模板',
        'btn_view_example' => '查看示例数据',
        
        'upload_title' => '第二步：上传Excel文件',
        'upload_hint' => '点击选择或拖拽Excel文件到这里',
        'upload_format' => '支持 .xlsx、.xls 和 .csv 格式',
        
        'import_options' => '导入选项',
        'skip_duplicates' => '跳过重复的用户名、邮箱和车牌号',
        'validate_only' => '仅验证数据，不实际导入（测试模式）',
        'btn_start_import' => '开始导入',
        
        'import_result' => '导入结果',
    ],
    
    // 仪表板
    'dashboard' => [
        'title' => '我的信息',
        'subtitle' => '查看和管理您的账户信息',
        
        'face_photo' => '人脸照片',
        'no_face_photo' => '暂未上传人脸照片',
        'upload_time' => '上传时间：{time}',
        'btn_change_photo' => '更换照片',
        'btn_upload_photo' => '上传照片',
        'btn_delete_photo' => '删除照片',
        'face_hint' => '上传人脸照片后，其他用户可通过人脸识别功能快速找到您的车辆信息',
        
        'personal_info' => '个人信息',
        'username' => '用户名：',
        'full_name' => '全名：',
        'email' => '电子邮件：',
        'phone' => '电话号码：',
        'register_time' => '注册时间：',
        
        'my_vehicles' => '我的车辆',
        'no_vehicles' => '暂无车辆信息',
        'vehicle_type' => '类型：',
        'vehicle_brand' => '品牌：',
        'vehicle_color' => '颜色：',
        'vehicle_year' => '年份：',
        'vehicle_register_time' => '注册时间：',
        
        'btn_search_plate' => '查询车牌',
        'btn_back_home' => '返回首页',
        'btn_logout' => '退出登录',
    ],
    
    // 车牌扫描
    'scan' => [
        'title' => '车牌查询',
        'subtitle' => '输入车牌号或使用摄像头扫描',
        
        'manual_input' => '手动输入',
        'camera_scan' => '摄像头扫描',
        'upload_image' => '上传图片',
        
        'plate_label' => '车牌号',
        'plate_placeholder' => '例如：CCG8724',
        'btn_search' => '查询',
        
        'camera_hint' => '摄像头会自动扫描，只需清晰展示车牌',
        'btn_start_camera' => '启动摄像头',
        'btn_stop_camera' => '停止摄像头',
        'btn_capture' => '拍照识别',
        
        'upload_hint' => '点击或拖拽图片到这里',
        'upload_format' => '支持 JPG、PNG 格式',
        
        'search_result' => '查询结果',
        'owner_info' => '车主信息',
        'vehicle_info' => '车辆信息',
        'no_result' => '未找到该车牌信息',
        'ocr_low_similarity' => 'OCR识别: {ocr}（库内最相似仅 {similarity}%），请人工核对',
    ],
    
    // 人脸识别
    'face' => [
        'title' => '人脸识别查询',
        'subtitle' => '上传人脸照片查找车辆信息',
        
        'upload_photo' => '上传照片',
        'take_photo' => '拍摄照片',
        
        'upload_hint' => '点击上传人脸照片',
        'camera_hint' => '对准人脸，点击拍照',
        
        'btn_start_camera' => '启动摄像头',
        'btn_capture' => '拍照',
        'btn_search' => '开始识别',
        
        'searching' => '正在识别...',
        'search_result' => '识别结果',
        'no_result' => '未找到匹配的人脸',
    ],

    // API / 处理消息
    'api' => [
        'invalid_method' => '无效的请求方法',
        'invalid_csrf' => '无效的CSRF令牌',
        'db_failed' => '数据库连接失败',
        'query_failed' => '查询失败',
        'login_required' => '请输入用户名和密码',
        'login_failed' => '登录失败',
        'login_invalid' => '用户名或密码错误',
        'login_success' => '登录成功！正在跳转...',
        'please_login' => '请先登录',
        'upload_face_required' => '请上传人脸照片',
        'upload_failed' => '文件上传失败',
        'upload_face_success' => '人脸照片上传成功',
        'register_success' => '注册成功！正在跳转...',
        'register_failed' => '注册失败，请稍后重试',
        'plate_required' => '请提供车牌号',
        'upload_image_required' => '请上传图片文件',
        'upload_excel_required' => '请上传Excel文件',
        'no_face_to_delete' => '没有人脸照片可删除',
        'face_deleted' => '人脸照片已删除',
        'delete_failed' => '删除失败',
        'image_format' => '只支持JPG和PNG格式',
        'image_too_large' => '文件大小不能超过5MB',
        'db_update_failed' => '数据库更新失败',
        'all_fields_required' => '所有字段都是必填的',
        'invalid_username' => '用户名格式无效（3-50个字符，只能包含字母、数字和下划线）',
        'invalid_email' => '电子邮件格式无效',
        'password_too_short' => '密码至少需要8个字符',
        'password_mismatch' => '两次输入的密码不一致',
        'invalid_phone' => '电话号码格式无效（至少需要7位数字）',
        'invalid_plate' => '车牌号格式无效',
        'invalid_year' => '车辆年份无效',
        'username_taken' => '用户名已被使用',
        'email_taken' => '电子邮件已被使用',
        'plate_taken' => '车牌号已被注册',
        'excel_format' => '只支持CSV、XLS和XLSX格式',
    ],
];

