/**
 * JavaScript 多语言翻译
 * JavaScript Multilingual Translations
 * Terjemahan JavaScript Berbilang Bahasa
 */

// 获取当前语言（PHP 会话为准）
function getCurrentLanguage() {
    // 1) PHP 注入的 APP_LANG（最可靠）
    if (typeof window !== 'undefined' && window.APP_LANG && ['zh', 'en', 'ms'].includes(window.APP_LANG)) {
        try { sessionStorage.setItem('current_lang', window.APP_LANG); } catch (e) {}
        return window.APP_LANG;
    }

    // 2) URL ?lang=
    const urlParams = new URLSearchParams(window.location.search);
    const lang = urlParams.get('lang');
    if (lang && ['zh', 'en', 'ms'].includes(lang)) {
        try { sessionStorage.setItem('current_lang', lang); } catch (e) {}
        return lang;
    }

    // 3) <html lang>
    const htmlLang = (document.documentElement.getAttribute('lang') || '').toLowerCase();
    if (htmlLang && ['zh', 'en', 'ms'].includes(htmlLang)) {
        try { sessionStorage.setItem('current_lang', htmlLang); } catch (e) {}
        return htmlLang;
    }

    // 4) sessionStorage
    try {
        const sessionLang = sessionStorage.getItem('current_lang');
        if (sessionLang && ['zh', 'en', 'ms'].includes(sessionLang)) {
            return sessionLang;
        }
    } catch (e) {}

    // 5) 默认英文
    return 'en';
}

// 保存语言到sessionStorage
function saveLanguage(lang) {
    sessionStorage.setItem('current_lang', lang);
}

// 翻译对象
const translations = {
    zh: {
        // 通用
        common: {
            searching: '查询中...',
            error_occurred: '查询过程中发生错误，请稍后重试'
        },
        // 扫描相关
        scan: {
            recognizing: '识别中...',
            recognizing_plate: '正在识别车牌...',
            capturing_frames: '正在捕获多帧图像...',
            capturing_frame_progress: '正在捕获图像帧 ({current}/{total})...',
            best_frame_selected: '已选择最佳帧，图像质量',
            image_blur_warning: '检测到图像模糊，将尝试增强处理...',
            initializing_ocr: '正在初始化OCR引擎...',
            matching_database: '正在智能匹配数据库...',
            no_data_error: '数据库中暂无车牌数据，无法查询',
            no_text_recognized: '未能识别出任何文字',
            no_text_hint: '未能识别出任何文字。提示：保持相机稳定，确保车牌清晰可见',
            upload_no_text_hint: '未能识别出任何文字。提示：确保车牌清晰可见，光线充足',
            recognition_failed: '识别失败',
            recognition_error: '识别失败',
            btn_capture: '拍照识别',
            btn_search: '识别车牌号码',
            please_enter_plate: '请输入车牌号',
            auto_matched_similar: '您输入的 {input} 不在数据库中，自动匹配到: {matched} (相似度: {similarity}%)',
            camera_started: '摄像头已启动，请对准车牌后点击"拍照识别"',
            camera_auto_started: '摄像头已启动，正在自动寻找车牌',
            auto_scanning: '正在自动扫描车牌，请保持画面稳定...',
            auto_scanning_timed: '正在扫描车牌… {seconds}s',
            confirming_plate: '检测到 {plate}，正在确认...',
            auto_scan_retrying: '继续扫描中…',
            plate_confirmed: '已确认车牌：{plate}',
            camera_start_failed: '无法启动摄像头，请检查权限设置或使用"上传图片"功能',
            wait_camera_ready: '请等待摄像头准备就绪',
            ocr_matched: 'OCR识别: {ocr} → 自动匹配到: {matched} (相似度: {similarity}%)',
            ocr_low_similarity: 'OCR识别: {ocr}（库内最相似仅 {similarity}%），请人工核对',
            matched_click_search: '已自动匹配到：{plate}，请点击"查询车辆信息"',
            image_uploaded: '图片已上传，点击"识别车牌号码"开始识别',
            please_upload_image: '请先上传图片',
            invalid_image_format: '请上传图片文件（JPG、PNG）',
            image_too_large: '图片大小不能超过5MB',
            align_plate_hint: '请将车牌对准框内'
        },
        // 搜索结果
        searchResult: {
            vehicleInfo: '车辆信息',
            ownerInfo: '车主信息',
            plateNumber: '车牌号码：',
            vehicleType: '车辆类型：',
            brand: '品牌：',
            color: '颜色：',
            year: '年份：',
            username: '用户名：',
            fullName: '全名：',
            phoneNumber: '电话号码：',
            email: '电子邮件：'
        },
        // 消息
        messages: {
            foundMatch: '已自动匹配到：{plate}，请点击"查询车辆信息"',
            querySuccess: '查询成功',
            queryFailed: '查询失败',
            noResult: '未找到该车牌信息'
        },
        login: {
            logging_in: '登录中...',
            error_occurred: '登录过程中发生错误，请稍后重试'
        },
        register: {
            registering: '注册中...',
            password_mismatch: '两次输入的密码不一致',
            face_selected: '人脸照片已选择（可选）',
            error_occurred: '注册过程中发生错误：{error}',
            invalid_response: '服务器返回了非JSON格式的响应'
        },
        face: {
            camera_started: '摄像头已启动，请对准您的脸部后点击"拍照识别"',
            camera_start_failed: '无法启动摄像头，请检查权限或使用"上传照片"功能',
            wait_camera_ready: '请等待摄像头准备就绪',
            recognizing: '识别中...',
            recognition_failed: '识别失败：{error}',
            btn_capture: '拍照识别',
            please_upload: '请先上传照片',
            invalid_image: '请上传图片文件',
            image_uploaded: '照片已上传，点击"开始识别"进行人脸识别',
            loading_model: '正在加载人脸识别模型...',
            model_load_failed: '人脸识别模型加载失败',
            fetching_users: '正在获取用户数据...',
            no_users: '系统中暂无上传人脸照片的用户，无法进行识别',
            detecting_face: '正在检测上传的人脸...',
            no_face_detected: '未能在照片中检测到人脸，请重新拍摄清晰的正面照片',
            comparing: '正在与{total}个用户进行比对...',
            analyzing: '正在分析结果...',
            success: '识别成功！',
            success_title: '识别成功',
            matched_user: '匹配到用户：',
            similarity: '相似度：{percent}% (距离: {distance})',
            fail_hint: '识别失败：{error}。建议使用车牌查询功能。',
            face_success: '人脸识别成功！',
            no_result: '未找到匹配',
            no_match_detail: '未找到匹配的用户。{detail}',
            closest_distance: '最相似的用户距离为 {distance}，超过阈值 {threshold}'
        }
    },
    en: {
        // Common
        common: {
            searching: 'Searching...',
            error_occurred: 'An error occurred during the search, please try again later'
        },
        // Scan related
        scan: {
            recognizing: 'Recognizing...',
            recognizing_plate: 'Recognizing plate...',
            capturing_frames: 'Capturing multiple frames...',
            capturing_frame_progress: 'Capturing frames ({current}/{total})...',
            best_frame_selected: 'Best frame selected, image quality',
            image_blur_warning: 'Blurred image detected, will try to enhance...',
            initializing_ocr: 'Initializing OCR engine...',
            matching_database: 'Matching database...',
            no_data_error: 'No plate data in database, unable to search',
            no_text_recognized: 'No text recognized',
            no_text_hint: 'No text recognized. Tip: Keep camera steady, ensure plate is clearly visible',
            upload_no_text_hint: 'No text recognized. Tip: Ensure plate is clearly visible with good lighting',
            recognition_failed: 'Recognition failed',
            recognition_error: 'Recognition failed',
            btn_capture: 'Capture Photo',
            btn_search: 'Recognize Plate',
            please_enter_plate: 'Please enter plate number',
            auto_matched_similar: 'Your input {input} not in database, auto matched to: {matched} (similarity: {similarity}%)',
            camera_started: 'Camera started, aim at the plate and click "Capture Photo"',
            camera_auto_started: 'Camera started. Automatically looking for a plate.',
            auto_scanning: 'Automatically scanning for a plate. Keep the camera steady...',
            auto_scanning_timed: 'Scanning for plate… {seconds}s',
            confirming_plate: 'Detected {plate}. Confirming...',
            auto_scan_retrying: 'Still scanning…',
            plate_confirmed: 'Plate confirmed: {plate}',
            camera_start_failed: 'Failed to start camera, please check permissions or use "Upload Image"',
            wait_camera_ready: 'Please wait for camera to be ready',
            ocr_matched: 'OCR recognized: {ocr} → Auto matched to: {matched} (similarity: {similarity}%)',
            ocr_low_similarity: 'OCR result: {ocr} (best DB match only {similarity}%). Please verify manually.',
            matched_click_search: 'Auto matched to: {plate}, please click "Search Vehicle"',
            image_uploaded: 'Image uploaded, click "Recognize Plate" to start',
            please_upload_image: 'Please upload an image first',
            invalid_image_format: 'Please upload image file (JPG, PNG)',
            image_too_large: 'Image size cannot exceed 5MB',
            align_plate_hint: 'Align plate within the frame'
        },
        // Search results
        searchResult: {
            vehicleInfo: 'Vehicle Information',
            ownerInfo: 'Owner Information',
            plateNumber: 'Plate Number:',
            vehicleType: 'Vehicle Type:',
            brand: 'Brand:',
            color: 'Color:',
            year: 'Year:',
            username: 'Username:',
            fullName: 'Full Name:',
            phoneNumber: 'Phone Number:',
            email: 'Email:'
        },
        // Messages
        messages: {
            foundMatch: 'Auto matched: {plate}, please click "Search Vehicle"',
            querySuccess: 'Query successful',
            queryFailed: 'Query failed',
            noResult: 'Plate not found'
        },
        login: {
            logging_in: 'Logging in...',
            error_occurred: 'An error occurred during login, please try again later'
        },
        register: {
            registering: 'Registering...',
            password_mismatch: 'Passwords do not match',
            face_selected: 'Face photo selected (optional)',
            error_occurred: 'An error occurred during registration: {error}',
            invalid_response: 'Server returned a non-JSON response'
        },
        face: {
            camera_started: 'Camera started. Align your face and click "Capture"',
            camera_start_failed: 'Failed to start camera. Check permissions or use "Upload Photo"',
            wait_camera_ready: 'Please wait for the camera to be ready',
            recognizing: 'Recognizing...',
            recognition_failed: 'Recognition failed: {error}',
            btn_capture: 'Capture',
            please_upload: 'Please upload a photo first',
            invalid_image: 'Please upload an image file',
            image_uploaded: 'Photo uploaded. Click "Start Recognition" to continue',
            loading_model: 'Loading face recognition model...',
            model_load_failed: 'Failed to load face recognition model',
            fetching_users: 'Fetching user data...',
            no_users: 'No users with face photos in the system',
            detecting_face: 'Detecting face in uploaded photo...',
            no_face_detected: 'No face detected. Please take a clear front-facing photo',
            comparing: 'Comparing with {total} users...',
            analyzing: 'Analyzing results...',
            success: 'Recognition successful!',
            success_title: 'Recognition Successful',
            matched_user: 'Matched user:',
            similarity: 'Similarity: {percent}% (distance: {distance})',
            fail_hint: 'Recognition failed: {error}. Try plate search instead.',
            face_success: 'Face recognition successful!',
            no_result: 'No match found',
            no_match_detail: 'No matching user found. {detail}',
            closest_distance: 'Closest user distance is {distance}, above threshold {threshold}'
        }
    },
    ms: {
        // Umum
        common: {
            searching: 'Mencari...',
            error_occurred: 'Ralat berlaku semasa carian, sila cuba lagi'
        },
        // Berkaitan imbasan
        scan: {
            recognizing: 'Mengenali...',
            recognizing_plate: 'Mengenali plat...',
            capturing_frames: 'Menangkap berbilang bingkai...',
            capturing_frame_progress: 'Menangkap bingkai ({current}/{total})...',
            best_frame_selected: 'Bingkai terbaik dipilih, kualiti imej',
            image_blur_warning: 'Imej kabur dikesan, akan cuba mempertingkatkan...',
            initializing_ocr: 'Memulakan enjin OCR...',
            matching_database: 'Memadankan pangkalan data...',
            no_data_error: 'Tiada data plat dalam pangkalan data, tidak dapat mencari',
            no_text_recognized: 'Tiada teks dikenali',
            no_text_hint: 'Tiada teks dikenali. Petua: Pastikan kamera stabil, plat kelihatan jelas',
            upload_no_text_hint: 'Tiada teks dikenali. Petua: Pastikan plat kelihatan jelas dengan pencahayaan yang baik',
            recognition_failed: 'Pengecaman gagal',
            recognition_error: 'Pengecaman gagal',
            btn_capture: 'Ambil Gambar',
            btn_search: 'Kenal Plat',
            please_enter_plate: 'Sila masukkan nombor plat',
            auto_matched_similar: 'Input anda {input} tidak dalam pangkalan data, dipadankan kepada: {matched} (kesamaan: {similarity}%)',
            camera_started: 'Kamera dimulakan, arahkan ke plat dan klik "Ambil Gambar"',
            camera_auto_started: 'Kamera dimulakan. Mencari plat secara automatik.',
            auto_scanning: 'Mengimbas plat secara automatik. Pastikan kamera stabil...',
            auto_scanning_timed: 'Mengimbas plat… {seconds}s',
            confirming_plate: '{plate} dikesan. Sedang mengesahkan...',
            auto_scan_retrying: 'Masih mengimbas…',
            plate_confirmed: 'Plat disahkan: {plate}',
            camera_start_failed: 'Gagal memulakan kamera, sila periksa kebenaran atau gunakan "Muat Naik Imej"',
            wait_camera_ready: 'Sila tunggu kamera bersedia',
            ocr_matched: 'OCR dikenali: {ocr} → Dipadankan kepada: {matched} (kesamaan: {similarity}%)',
            ocr_low_similarity: 'Hasil OCR: {ocr} (padanan DB terbaik hanya {similarity}%). Sila semak secara manual.',
            matched_click_search: 'Dipadankan kepada: {plate}, sila klik "Cari Kenderaan"',
            image_uploaded: 'Imej dimuat naik, klik "Kenal Plat" untuk mula',
            please_upload_image: 'Sila muat naik imej terlebih dahulu',
            invalid_image_format: 'Sila muat naik fail imej (JPG, PNG)',
            image_too_large: 'Saiz imej tidak boleh melebihi 5MB',
            align_plate_hint: 'Selaraskan plat dalam bingkai'
        },
        // Keputusan carian
        searchResult: {
            vehicleInfo: 'Maklumat Kenderaan',
            ownerInfo: 'Maklumat Pemilik',
            plateNumber: 'Nombor Plat:',
            vehicleType: 'Jenis Kenderaan:',
            brand: 'Jenama:',
            color: 'Warna:',
            year: 'Tahun:',
            username: 'Nama Pengguna:',
            fullName: 'Nama Penuh:',
            phoneNumber: 'Nombor Telefon:',
            email: 'Email:'
        },
        // Mesej
        messages: {
            foundMatch: 'Dijumpai: {plate}, sila klik "Cari Kenderaan"',
            querySuccess: 'Carian berjaya',
            queryFailed: 'Carian gagal',
            noResult: 'Plat tidak dijumpai'
        },
        login: {
            logging_in: 'Sedang log masuk...',
            error_occurred: 'Ralat berlaku semasa log masuk, sila cuba lagi'
        },
        register: {
            registering: 'Mendaftar...',
            password_mismatch: 'Kata laluan tidak sepadan',
            face_selected: 'Foto wajah dipilih (pilihan)',
            error_occurred: 'Ralat berlaku semasa pendaftaran: {error}',
            invalid_response: 'Pelayan mengembalikan respons bukan JSON'
        },
        face: {
            camera_started: 'Kamera dimulakan. Halakan muka anda dan klik "Ambil Gambar"',
            camera_start_failed: 'Gagal memulakan kamera. Semak kebenaran atau gunakan "Muat Naik Foto"',
            wait_camera_ready: 'Sila tunggu kamera bersedia',
            recognizing: 'Mengenali...',
            recognition_failed: 'Pengecaman gagal: {error}',
            btn_capture: 'Ambil Gambar',
            please_upload: 'Sila muat naik foto terlebih dahulu',
            invalid_image: 'Sila muat naik fail imej',
            image_uploaded: 'Foto dimuat naik. Klik "Mula Pengecaman" untuk teruskan',
            loading_model: 'Memuatkan model pengecaman wajah...',
            model_load_failed: 'Gagal memuatkan model pengecaman wajah',
            fetching_users: 'Mendapatkan data pengguna...',
            no_users: 'Tiada pengguna dengan foto wajah dalam sistem',
            detecting_face: 'Mengesan wajah dalam foto...',
            no_face_detected: 'Tiada wajah dikesan. Sila ambil foto hadapan yang jelas',
            comparing: 'Membandingkan dengan {total} pengguna...',
            analyzing: 'Menganalisis keputusan...',
            success: 'Pengecaman berjaya!',
            success_title: 'Pengecaman Berjaya',
            matched_user: 'Pengguna sepadan:',
            similarity: 'Kesamaan: {percent}% (jarak: {distance})',
            fail_hint: 'Pengecaman gagal: {error}. Cuba carian plat.',
            face_success: 'Pengecaman wajah berjaya!',
            no_result: 'Tiada padanan dijumpai',
            no_match_detail: 'Tiada pengguna sepadan dijumpai. {detail}',
            closest_distance: 'Jarak pengguna terdekat ialah {distance}, melebihi ambang {threshold}'
        }
    }
};

// 翻译函数
function t(key, params = {}) {
    const lang = getCurrentLanguage();
    const keys = key.split('.');
    let value = translations[lang] || translations.en;
    
    for (const k of keys) {
        if (value && Object.prototype.hasOwnProperty.call(value, k)) {
            value = value[k];
        } else {
            // 回退到英文
            let fallback = translations.en;
            for (const fk of keys) {
                if (fallback && Object.prototype.hasOwnProperty.call(fallback, fk)) {
                    fallback = fallback[fk];
                } else {
                    return key;
                }
            }
            value = fallback;
            break;
        }
    }
    
    // 参数替换
    if (typeof value === 'string' && params) {
        for (const [paramKey, paramValue] of Object.entries(params)) {
            value = value.replace(new RegExp(`\\{${paramKey}\\}`, 'g'), paramValue);
        }
    }
    
    return value;
}

// 初始化语言系统
document.addEventListener('DOMContentLoaded', function() {
    // 监听语言切换
    const langOptions = document.querySelectorAll('.lang-option');
    langOptions.forEach(option => {
        option.addEventListener('click', function(e) {
            const url = new URL(this.href);
            const lang = url.searchParams.get('lang');
            if (lang) {
                saveLanguage(lang);
            }
        });
    });
});

