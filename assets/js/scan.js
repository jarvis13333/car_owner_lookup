/**
 * 车牌扫描页面JavaScript - 完整OCR功能
 * Scan Page JavaScript with Full OCR Support
 */

document.addEventListener('DOMContentLoaded', function() {
    console.log('Scan.js with OCR loaded');
    
    const searchForm = document.getElementById('searchForm');
    const messageContainer = document.getElementById('message-container');
    const searchResult = document.getElementById('searchResult');
    const resultContent = document.getElementById('resultContent');
    const newSearchBtn = document.getElementById('newSearch');

    // Tab切换功能
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');

    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetTab = this.getAttribute('data-tab');

            // 移除所有active类
            tabButtons.forEach(btn => btn.classList.remove('active'));
            tabContents.forEach(content => content.classList.remove('active'));

            // 添加active类到当前tab
            this.classList.add('active');
            document.getElementById(`${targetTab}-tab`).classList.add('active');

            // 进入摄像头标签后自动启动并持续扫描
            if (targetTab === 'camera' && typeof startCamera === 'function') {
                startCamera();
            } else if (targetTab !== 'camera' && typeof stopCamera === 'function' && cameraStream) {
                stopCamera();
            }
        });
    });

    // 默认打开 Camera Scan 时自动启动摄像头
    const activeCameraTab = document.querySelector('.tab-btn.active[data-tab="camera"]');
    if (activeCameraTab) {
        setTimeout(() => {
            if (typeof startCamera === 'function') {
                startCamera();
            }
        }, 300);
    }

    // 车牌号自动转大写
    const plateInput = document.getElementById('plate_number');
    if (plateInput) {
        plateInput.addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
    }

    // ===== 手动输入查询（强制匹配数据库） =====
    if (searchForm) {
        searchForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            messageContainer.innerHTML = '';
            searchResult.style.display = 'none';

            const inputPlate = plateInput.value.toUpperCase().trim();
            
            if (!inputPlate) {
                showMessage(t('scan.please_enter_plate'), 'warning');
                return;
            }

            const submitBtn = searchForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="loading"></span> ' + t('common.searching');

            try {
                // 先进行模糊匹配，检查数据库中是否有该车牌或相似车牌
                const fuzzyResult = await findSimilarPlates(inputPlate);
                
                if (!fuzzyResult || !fuzzyResult.success || fuzzyResult.suggestions.length === 0) {
                    // 数据库中没有车牌
                    showMessage('⚠️ ' + t('scan.no_data_error'), 'warning');
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                    return;
                }

                // 检查是否完全匹配
                const exactMatch = fuzzyResult.suggestions.find(s => s.plate_number === inputPlate);
                
                if (exactMatch) {
                    // 完全匹配，直接查询
                    console.log('✅ 完全匹配，执行查询:', inputPlate);
                } else {
                    // 不完全匹配，自动使用最相似的数据库车牌
                    const bestMatch = fuzzyResult.suggestions[0];
                    console.log('🎯 自动匹配最相似车牌:', bestMatch.plate_number, '(相似度:', bestMatch.similarity + '%)');
                    showMessage(t('scan.auto_matched_similar', {input: inputPlate, matched: bestMatch.plate_number, similarity: bestMatch.similarity}), 'info');
                    plateInput.value = bestMatch.plate_number;
                }
                
                // 查询匹配后的车牌
                const formData = new FormData(searchForm);
                const response = await fetch('process/search_process.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    displaySearchResult(result.data);
                } else {
                    showMessage(result.message, result.not_found ? 'warning' : 'error');
                }

                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            } catch (error) {
                console.error('Error:', error);
                showMessage(t('common.error_occurred'), 'error');
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            }
        });
    }

    // 新查询按钮
    if (newSearchBtn) {
        newSearchBtn.addEventListener('click', function() {
            searchResult.style.display = 'none';
            messageContainer.innerHTML = '';
            searchForm.reset();
            plateInput.focus();
        });
    }

    // ===== OCR车牌识别类 =====
    class PlateRecognizer {
        constructor() {
            this.worker = null;
            this.letterWorker = null;
            this.digitWorker = null;
            this.isInitialized = false;
            this.mainMode = null;
            this.roi = { x: 0.10, y: 0.35, w: 0.80, h: 0.30 };
            this.platePatterns = [
                /^[A-Z]{1,3}\d{1,4}[A-Z]?$/,
                /^[A-Z]{1,3}\d{1,4}$/
            ];
        }

        async initialize() {
            if (this.isInitialized) return;
            
            try {
                // 主 worker + 字母/数字双 worker 并行识别双行车牌
                this.worker = await Tesseract.createWorker('eng', 1, {
                    logger: m => {
                        if (m.status === 'recognizing text') {
                            this.updateProgress(m.progress);
                        }
                    }
                });
                this.letterWorker = await Tesseract.createWorker('eng', 1);
                this.digitWorker = await Tesseract.createWorker('eng', 1);

                await this.worker.setParameters({
                    tessedit_char_whitelist: 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',
                    tessedit_pageseg_mode: '7',
                    preserve_interword_spaces: '0'
                });
                this.mainMode = 'plate';
                await this.letterWorker.setParameters({
                    tessedit_char_whitelist: 'ABCDEFGHIJKLMNOPQRSTUVWXYZ',
                    tessedit_pageseg_mode: '7',
                    preserve_interword_spaces: '0'
                });
                await this.digitWorker.setParameters({
                    tessedit_char_whitelist: '0123456789',
                    tessedit_pageseg_mode: '7',
                    preserve_interword_spaces: '0'
                });
                
                console.log('✅ OCR引擎初始化成功（含并行双行 workers）');
                this.isInitialized = true;
            } catch (error) {
                console.error('OCR引擎初始化失败:', error);
                throw error;
            }
        }

        /**
         * 从视频/图片裁剪车牌 ROI 区域
         */
        cropPlateRegion(imageSource, roi = null) {
            const region = roi || this.roi;
            return new Promise((resolve) => {
                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');
                const img = new Image();

                img.onload = () => {
                    const sx = Math.floor(img.width * region.x);
                    const sy = Math.floor(img.height * region.y);
                    const sw = Math.floor(img.width * region.w);
                    const sh = Math.floor(img.height * region.h);

                    // 适度放大即可，过大反而拖慢 OCR
                    const scale = sw < 500 ? 2.0 : sw < 800 ? 1.6 : 1.3;
                    canvas.width = Math.max(1, Math.floor(sw * scale));
                    canvas.height = Math.max(1, Math.floor(sh * scale));

                    ctx.imageSmoothingEnabled = true;
                    ctx.imageSmoothingQuality = 'high';
                    ctx.drawImage(img, sx, sy, sw, sh, 0, 0, canvas.width, canvas.height);
                    canvas.toBlob((blob) => {
                        if (imageSource instanceof Blob) URL.revokeObjectURL(img.src);
                        resolve(blob);
                    }, 'image/png');
                };

                img.onerror = () => resolve(imageSource);

                if (imageSource instanceof Blob) {
                    img.src = URL.createObjectURL(imageSource);
                } else if (typeof imageSource === 'string') {
                    img.src = imageSource;
                } else if (imageSource instanceof HTMLVideoElement) {
                    const vw = imageSource.videoWidth;
                    const vh = imageSource.videoHeight;
                    const sx = Math.floor(vw * region.x);
                    const sy = Math.floor(vh * region.y);
                    const sw = Math.floor(vw * region.w);
                    const sh = Math.floor(vh * region.h);
                    const scale = sw < 500 ? 2.0 : sw < 800 ? 1.6 : 1.3;
                    canvas.width = Math.max(1, Math.floor(sw * scale));
                    canvas.height = Math.max(1, Math.floor(sh * scale));
                    ctx.imageSmoothingEnabled = true;
                    ctx.imageSmoothingQuality = 'high';
                    ctx.drawImage(imageSource, sx, sy, sw, sh, 0, 0, canvas.width, canvas.height);
                    canvas.toBlob(resolve, 'image/png');
                } else {
                    resolve(imageSource);
                }
            });
        }

        /**
         * 🎨 高级图像预处理 - 专门针对车牌优化
         */
        preprocessImage(imageSource, strategy = 'enhance') {
            return new Promise((resolve) => {
                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');
                const img = new Image();

                img.onload = () => {
                    const scale = img.width < 400 ? 2.5 : img.width < 800 ? 2.0 : 1.5;
                    canvas.width = Math.floor(img.width * scale);
                    canvas.height = Math.floor(img.height * scale);

                    ctx.imageSmoothingEnabled = true;
                    ctx.imageSmoothingQuality = 'high';
                    ctx.drawImage(img, 0, 0, canvas.width, canvas.height);

                    let imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                    const data = imageData.data;

                    // 灰度 + 均值
                    this.convertToGrayscale(data);
                    let sum = 0;
                    for (let i = 0; i < data.length; i += 4) sum += data[i];
                    const mean = sum / (data.length / 4);
                    
                    switch(strategy) {
                        case 'plate':
                            // 黑底白字反相成黑字白底，再增强
                            if (mean < 145) {
                                for (let i = 0; i < data.length; i += 4) {
                                    data[i] = data[i + 1] = data[i + 2] = 255 - data[i];
                                }
                            }
                            this.enhanceContrast(data, 2.0);
                            ctx.putImageData(imageData, 0, 0);
                            imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                            this.sharpenImage(imageData);
                            break;

                        case 'enhance':
                            this.enhanceContrast(data, 1.6);
                            ctx.putImageData(imageData, 0, 0);
                            imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                            this.sharpenImage(imageData);
                            break;
                            
                        case 'aggressive':
                            this.enhanceContrast(data, 2.2);
                            ctx.putImageData(imageData, 0, 0);
                            imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                            this.applyAdaptiveThreshold(imageData);
                            break;
                            
                        case 'adaptive':
                            this.enhanceContrast(data, 1.3);
                            ctx.putImageData(imageData, 0, 0);
                            imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                            this.applyAdaptiveThreshold(imageData);
                            break;

                        case 'invert':
                            for (let i = 0; i < data.length; i += 4) {
                                data[i] = data[i + 1] = data[i + 2] = 255 - data[i];
                            }
                            this.enhanceContrast(data, 1.8);
                            ctx.putImageData(imageData, 0, 0);
                            imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                            this.applyAdaptiveThreshold(imageData);
                            break;
                    }
                    
                    ctx.putImageData(imageData, 0, 0);
                    if (imageSource instanceof Blob) URL.revokeObjectURL(img.src);
                    canvas.toBlob(resolve, 'image/png');
                };

                if (imageSource instanceof Blob) {
                    img.src = URL.createObjectURL(imageSource);
                } else if (typeof imageSource === 'string') {
                    img.src = imageSource;
                } else {
                    resolve(imageSource);
                }
            });
        }

        /**
         * 自适应阈值二值化（Otsu方法的简化版）
         * 特别适合字母识别
         */
        applyAdaptiveThreshold(imageData) {
            const data = imageData.data;
            
            // 1. 计算灰度直方图
            const histogram = new Array(256).fill(0);
            for (let i = 0; i < data.length; i += 4) {
                histogram[data[i]]++;
            }

            // 2. 计算总像素数
            const total = imageData.width * imageData.height;

            // 3. 计算平均灰度
            let sum = 0;
            for (let i = 0; i < 256; i++) {
                sum += i * histogram[i];
            }

            // 4. 使用Otsu方法找最佳阈值
            let sumB = 0;
            let wB = 0;
            let wF = 0;
            let maxVariance = 0;
            let threshold = 128;

            for (let t = 0; t < 256; t++) {
                wB += histogram[t];
                if (wB === 0) continue;

                wF = total - wB;
                if (wF === 0) break;

                sumB += t * histogram[t];

                const mB = sumB / wB;
                const mF = (sum - sumB) / wF;

                const variance = wB * wF * (mB - mF) * (mB - mF);

                if (variance > maxVariance) {
                    maxVariance = variance;
                    threshold = t;
                }
            }

            console.log('自适应阈值:', threshold);

            // 5. 应用阈值
            for (let i = 0; i < data.length; i += 4) {
                const value = data[i] > threshold ? 255 : 0;
                data[i] = data[i + 1] = data[i + 2] = value;
            }
        }

        /**
         * 增强对比度
         */
        enhanceContrast(data, contrast) {
            const factor = (259 * (contrast * 255 + 255)) / (255 * (259 - contrast * 255));
            for (let i = 0; i < data.length; i += 4) {
                data[i] = factor * (data[i] - 128) + 128;         // R
                data[i + 1] = factor * (data[i + 1] - 128) + 128; // G
                data[i + 2] = factor * (data[i + 2] - 128) + 128; // B
            }
        }

        /**
         * 图像锐化（减少模糊效果）
         */
        sharpenImage(imageData) {
            const weights = [0, -1, 0, -1, 5, -1, 0, -1, 0]; // 锐化卷积核
            const side = Math.round(Math.sqrt(weights.length));
            const halfSide = Math.floor(side / 2);
            const src = imageData.data;
            const sw = imageData.width;
            const sh = imageData.height;
            const w = sw;
            const h = sh;
            const output = new Uint8ClampedArray(src.length);

            for (let y = 0; y < h; y++) {
                for (let x = 0; x < w; x++) {
                    const sy = y;
                    const sx = x;
                    const dstOff = (y * w + x) * 4;
                    let r = 0, g = 0, b = 0;

                    for (let cy = 0; cy < side; cy++) {
                        for (let cx = 0; cx < side; cx++) {
                            const scy = sy + cy - halfSide;
                            const scx = sx + cx - halfSide;

                            if (scy >= 0 && scy < sh && scx >= 0 && scx < sw) {
                                const srcOff = (scy * sw + scx) * 4;
                                const wt = weights[cy * side + cx];
                                r += src[srcOff] * wt;
                                g += src[srcOff + 1] * wt;
                                b += src[srcOff + 2] * wt;
                            }
                        }
                    }

                    output[dstOff] = r;
                    output[dstOff + 1] = g;
                    output[dstOff + 2] = b;
                    output[dstOff + 3] = src[dstOff + 3];
                }
            }

            for (let i = 0; i < src.length; i++) {
                src[i] = output[i];
            }
        }

        /**
         * 转换为灰度图像
         */
        convertToGrayscale(data) {
            for (let i = 0; i < data.length; i += 4) {
                const gray = 0.299 * data[i] + 0.587 * data[i + 1] + 0.114 * data[i + 2];
                data[i] = data[i + 1] = data[i + 2] = gray;
            }
        }

        /**
         * 应用阈值（二值化）
         */
        applyThreshold(data, threshold) {
            for (let i = 0; i < data.length; i += 4) {
                const value = data[i] > threshold ? 255 : 0;
                data[i] = data[i + 1] = data[i + 2] = value;
            }
        }

        /**
         * 评估图像质量（检测模糊程度）
         */
        async assessImageQuality(imageSource) {
            return new Promise((resolve) => {
                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');
                const img = new Image();

                img.onload = () => {
                    canvas.width = img.width;
                    canvas.height = img.height;
                    ctx.drawImage(img, 0, 0);

                    const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                    const data = imageData.data;

                    // 计算拉普拉斯方差（衡量图像清晰度）
                    let sum = 0;
                    let count = 0;
                    
                    for (let y = 1; y < canvas.height - 1; y++) {
                        for (let x = 1; x < canvas.width - 1; x++) {
                            const idx = (y * canvas.width + x) * 4;
                            const gray = 0.299 * data[idx] + 0.587 * data[idx + 1] + 0.114 * data[idx + 2];
                            
                            const idx_top = ((y - 1) * canvas.width + x) * 4;
                            const idx_bottom = ((y + 1) * canvas.width + x) * 4;
                            const idx_left = (y * canvas.width + (x - 1)) * 4;
                            const idx_right = (y * canvas.width + (x + 1)) * 4;
                            
                            const gray_top = 0.299 * data[idx_top] + 0.587 * data[idx_top + 1] + 0.114 * data[idx_top + 2];
                            const gray_bottom = 0.299 * data[idx_bottom] + 0.587 * data[idx_bottom + 1] + 0.114 * data[idx_bottom + 2];
                            const gray_left = 0.299 * data[idx_left] + 0.587 * data[idx_left + 1] + 0.114 * data[idx_left + 2];
                            const gray_right = 0.299 * data[idx_right] + 0.587 * data[idx_right + 1] + 0.114 * data[idx_right + 2];
                            
                            const laplacian = Math.abs(4 * gray - gray_top - gray_bottom - gray_left - gray_right);
                            sum += laplacian * laplacian;
                            count++;
                        }
                    }

                    const variance = sum / count;
                    console.log('图像清晰度得分:', variance);
                    
                    // 返回质量评分 (variance > 100 通常表示清晰，< 50 表示模糊)
                    resolve({
                        score: variance,
                        isGood: variance > 50,
                        quality: variance > 100 ? 'excellent' : variance > 50 ? 'good' : 'poor'
                    });
                };

                if (imageSource instanceof Blob) {
                    img.src = URL.createObjectURL(imageSource);
                } else if (typeof imageSource === 'string') {
                    img.src = imageSource;
                } else {
                    resolve({ score: 0, isGood: true, quality: 'unknown' });
                }
            });
        }

        /**
         * 快速预处理 canvas（缩小/灰度/反相/对比度，无锐化）
         */
        preparePlateCanvas(sourceCanvas, maxWidth = 360) {
            const w = sourceCanvas.width;
            const h = sourceCanvas.height;
            const targetW = Math.min(maxWidth, w);
            const prep = document.createElement('canvas');
            prep.width = targetW;
            prep.height = Math.max(1, Math.round(h * (targetW / w)));
            const pctx = prep.getContext('2d', { willReadFrequently: true });
            pctx.drawImage(sourceCanvas, 0, 0, prep.width, prep.height);
            const imageData = pctx.getImageData(0, 0, prep.width, prep.height);
            const data = imageData.data;

            let sum = 0;
            for (let i = 0; i < data.length; i += 4) {
                const g = 0.299 * data[i] + 0.587 * data[i + 1] + 0.114 * data[i + 2];
                data[i] = data[i + 1] = data[i + 2] = g;
                sum += g;
            }
            const mean = sum / (data.length / 4);
            if (mean < 145) {
                for (let i = 0; i < data.length; i += 4) {
                    data[i] = data[i + 1] = data[i + 2] = 255 - data[i];
                }
            }
            const contrast = 1.85;
            const factor = (259 * (contrast * 255 + 255)) / (255 * (259 - contrast * 255));
            for (let i = 0; i < data.length; i += 4) {
                const v = Math.max(0, Math.min(255, factor * (data[i] - 128) + 128));
                data[i] = data[i + 1] = data[i + 2] = v;
            }
            pctx.putImageData(imageData, 0, 0);
            return prep;
        }

        async ensureMainPlateMode() {
            if (!this.worker || this.mainMode === 'plate') return;
            await this.worker.setParameters({
                tessedit_char_whitelist: 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',
                tessedit_pageseg_mode: '7',
                preserve_interword_spaces: '0'
            });
            this.mainMode = 'plate';
        }

        /**
         * 极速单行识别：整段字母+数字一次 OCR（如 ABC1234）
         */
        async recognizeOneLineFromCanvas(sourceCanvas) {
            if (!sourceCanvas || !this.worker) return '';

            const prep = this.preparePlateCanvas(sourceCanvas, 380);
            const stretched = document.createElement('canvas');
            stretched.width = prep.width;
            stretched.height = Math.max(48, Math.round(Math.max(prep.height, 36) * 1.5));
            const sctx = stretched.getContext('2d');
            sctx.fillStyle = '#fff';
            sctx.fillRect(0, 0, stretched.width, stretched.height);
            sctx.drawImage(prep, 0, 0, stretched.width, stretched.height);

            await this.ensureMainPlateMode();
            const result = await this.worker.recognize(stretched);
            const text = (result.data.text || '').trim();
            console.log('⚡ 快速单行:', text);

            const plates = this.extractPlateCandidates(text);
            if (plates.length > 0) {
                plates.sort((a, b) => this.scoreCandidate(b, result.data.confidence || 50) - this.scoreCandidate(a, result.data.confidence || 50));
                return plates[0];
            }

            const corrected = this.smartCorrection(text.toUpperCase().replace(/[^A-Z0-9]/g, ''));
            return this.validatePlate(corrected) ? corrected : '';
        }

        /**
         * 极速双行识别：字母/数字并行 OCR（独立路径，不做单行回退）
         */
        async recognizeTwoLineFromCanvas(sourceCanvas) {
            if (!sourceCanvas) return '';

            const prep = this.preparePlateCanvas(sourceCanvas, 360);

            const makeHalf = (yRatio, hRatio) => {
                const sy = Math.floor(prep.height * yRatio);
                const sh = Math.max(1, Math.floor(prep.height * hRatio));
                const canvas = document.createElement('canvas');
                canvas.width = prep.width;
                canvas.height = Math.max(40, Math.floor(sh * 1.25));
                const ctx = canvas.getContext('2d');
                ctx.fillStyle = '#fff';
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                ctx.drawImage(prep, 0, sy, prep.width, sh, 0, 0, canvas.width, canvas.height);
                return canvas;
            };

            const topCanvas = makeHalf(0.02, 0.48);
            const bottomCanvas = makeHalf(0.42, 0.56);

            const letterWorker = this.letterWorker || this.worker;
            const digitWorker = this.digitWorker || this.worker;

            const [topRes, botRes] = await Promise.all([
                letterWorker.recognize(topCanvas),
                digitWorker.recognize(bottomCanvas)
            ]);

            let prefix = (topRes.data.text || '').toUpperCase().replace(/[^A-Z]/g, '');
            prefix = prefix.replace(/0/g, 'O').replace(/1/g, 'I').replace(/5/g, 'S').replace(/8/g, 'B').slice(0, 3);

            let digits = (botRes.data.text || '').toUpperCase()
                .replace(/O/g, '0').replace(/I/g, '1').replace(/L/g, '1')
                .replace(/Z/g, '2').replace(/S/g, '5').replace(/B/g, '8').replace(/G/g, '6')
                .replace(/[^0-9]/g, '')
                .slice(0, 4);

            console.log('⚡ 快速双行:', prefix, digits);

            if (prefix.length >= 1 && digits.length >= 2) {
                const plate = prefix + digits;
                if (this.validatePlate(plate)) return plate;
            }
            return '';
        }

        cropVideoRegion(video, roi, maxWidth) {
            const sx = Math.floor(video.videoWidth * roi.x);
            const sy = Math.floor(video.videoHeight * roi.y);
            const sw = Math.max(1, Math.floor(video.videoWidth * roi.w));
            const sh = Math.max(1, Math.floor(video.videoHeight * roi.h));
            const crop = document.createElement('canvas');
            crop.width = Math.min(maxWidth, sw);
            crop.height = Math.max(1, Math.round(sh * (crop.width / sw)));
            crop.getContext('2d').drawImage(video, sx, sy, sw, sh, 0, 0, crop.width, crop.height);
            return crop;
        }

        /**
         * 自动扫描极速路径：
         * - preferredMode 锁定后只跑对应模式，互不影响
         * - 未锁定时 2 帧双行 : 1 帧单行（优先保证双行速度）
         */
        async recognizeFastFromVideo(video, frameIndex = 0, preferredMode = null) {
            if (!this.isInitialized) await this.initialize();
            if (!video || !video.videoWidth) return { plate: '', mode: null };

            // 已锁定模式：只跑该模式，不交叉回退
            if (preferredMode === 'two') {
                const crop = this.cropVideoRegion(video, { x: 0.16, y: 0.20, w: 0.68, h: 0.55 }, 420);
                const plate = await this.recognizeTwoLineFromCanvas(crop);
                return { plate, mode: plate ? 'two' : null };
            }
            if (preferredMode === 'one') {
                // 锁定单行后可多试一个取景区，不影响双行
                let plate = await this.recognizeOneLineFromCanvas(
                    this.cropVideoRegion(video, { x: 0.06, y: 0.28, w: 0.88, h: 0.34 }, 460)
                );
                if (!plate) {
                    plate = await this.recognizeOneLineFromCanvas(
                        this.cropVideoRegion(video, { x: 0.12, y: 0.34, w: 0.76, h: 0.26 }, 420)
                    );
                }
                return { plate, mode: plate ? 'one' : null };
            }

            // 未锁定：严格交替，互不回退（保证双行帧不被单行拖慢）
            const useOneLine = frameIndex % 2 === 1;
            if (useOneLine) {
                const crop = this.cropVideoRegion(video, { x: 0.06, y: 0.28, w: 0.88, h: 0.34 }, 460);
                const plate = await this.recognizeOneLineFromCanvas(crop);
                return { plate, mode: plate ? 'one' : null };
            }

            const crop = this.cropVideoRegion(video, { x: 0.16, y: 0.20, w: 0.68, h: 0.55 }, 420);
            const plate = await this.recognizeTwoLineFromCanvas(crop);
            return { plate, mode: plate ? 'two' : null };
        }

        /**
         * 双行车牌专用（上传等非视频场景）
         */
        async recognizeTwoLineRegion(regionBlob) {
            if (!regionBlob) return [];

            const canvas = await new Promise((resolve) => {
                const img = new Image();
                img.onload = () => {
                    const c = document.createElement('canvas');
                    const maxW = 420;
                    const scale = Math.min(1, maxW / img.width);
                    c.width = Math.max(1, Math.round(img.width * scale));
                    c.height = Math.max(1, Math.round(img.height * scale));
                    c.getContext('2d').drawImage(img, 0, 0, c.width, c.height);
                    URL.revokeObjectURL(img.src);
                    resolve(c);
                };
                img.onerror = () => resolve(null);
                img.src = URL.createObjectURL(regionBlob);
            });
            if (!canvas) return [];

            const plate = await this.recognizeTwoLineFromCanvas(canvas);
            if (!plate) return [];
            return [{ plate, confidence: 70, score: this.scoreCandidate(plate, 70) + 25, source: 'two-line' }];
        }

        /**
         * OCR识别 - 自动模式极速：单区域双行优先
         */
        async recognize(image, options = {}) {
            if (!this.isInitialized) {
                await this.initialize();
            }

            const useRoi = options.useRoi !== false;
            const autoMode = !!options.auto;
            const candidates = [];

            const addCandidates = (list) => {
                for (const item of list) {
                    if (!item || !this.validatePlate(item.plate)) continue;
                    candidates.push(item);
                }
            };

            try {
                console.log('🔄 开始OCR识别...', autoMode ? '(fast)' : '');

                // 自动扫描：每帧只扫一块，交替两个中心区域提高命中、不拖慢
                const regions = autoMode
                    ? [
                        (options.frameIndex || 0) % 2 === 0
                            ? { name: 'center', roi: { x: 0.15, y: 0.18, w: 0.70, h: 0.58 } }
                            : { name: 'center-alt', roi: { x: 0.20, y: 0.24, w: 0.60, h: 0.48 } }
                    ]
                    : useRoi
                        ? [
                            { name: 'roi', roi: this.roi },
                            { name: 'roi-wide', roi: { x: 0.05, y: 0.25, w: 0.90, h: 0.50 } }
                          ]
                        : [{ name: 'full', roi: null }];

                if (options.tryFullImage && !autoMode) {
                    regions.push({ name: 'full', roi: null });
                }

                let pass = 0;
                const total = Math.max(1, regions.length);

                for (const region of regions) {
                    pass++;
                    if (!autoMode) this.updateProgress(Math.min(0.9, pass / total));

                    const regionBlob = region.roi
                        ? await this.cropPlateRegion(image, region.roi)
                        : image;

                    // 双行专用（最快且最适合 CCG/8724）
                    addCandidates(await this.recognizeTwoLineRegion(regionBlob));

                    const early = [...candidates].sort((a, b) => b.score - a.score)[0];
                    if (early && this.validatePlate(early.plate)) {
                        // 自动模式：双行一旦读出合法车牌立刻返回
                        if (autoMode || (early.score >= 70 && early.confidence >= 35)) {
                            console.log('✅ 快速返回:', early);
                            if (!autoMode) this.updateProgress(1.0);
                            return early.plate;
                        }
                    }

                    // 仅在双行失败时，再做一次整区识别
                    if (candidates.length === 0) {
                        const prepared = await this.preprocessImage(regionBlob, 'plate');
                        await this.worker.setParameters({
                            tessedit_char_whitelist: 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',
                            tessedit_pageseg_mode: '6',
                            preserve_interword_spaces: '0'
                        });
                        const result = await this.worker.recognize(prepared);
                        const confidence = result.data.confidence || 0;
                        const plates = this.extractPlateCandidates(result.data.text);
                        console.log(`📝 ${region.name}/fallback:`, (result.data.text || '').trim(), 'plates=', plates);
                        for (const plate of plates) {
                            addCandidates([{
                                plate,
                                confidence,
                                score: this.scoreCandidate(plate, confidence),
                                source: `${region.name}/full`
                            }]);
                        }
                    }
                }

                if (!autoMode) this.updateProgress(1.0);

                const valid = candidates
                    .filter(c => this.validatePlate(c.plate))
                    .sort((a, b) => b.score - a.score);

                if (valid.length === 0) {
                    console.log('❌ 无合法车牌候选');
                    return '';
                }

                console.log('🏆 合法候选:', valid.slice(0, 3));
                return valid[0].plate;

            } catch (error) {
                console.error('❌ OCR识别失败:', error);
                throw error;
            }
        }

        /**
         * 从 OCR 原始文本提取可能的车牌候选（必须含字母+数字）
         */
        extractPlateCandidates(text) {
            if (!text) return [];

            const upper = text.toUpperCase();
            const found = new Set();

            const addIfUseful = (value) => {
                if (!value) return;
                const corrected = this.smartCorrection(value);
                if (corrected && /[A-Z]/.test(corrected) && /\d/.test(corrected)) {
                    found.add(corrected);
                }
                // 也保留已符合格式的原片段
                if (this.validatePlate(value)) found.add(value);
            };

            const compact = upper.replace(/[^A-Z0-9]/g, '');
            addIfUseful(compact);

            const lines = upper.split(/[\n\r]+/).map(l => l.replace(/[^A-Z0-9]/g, '')).filter(Boolean);
            for (const line of lines) {
                addIfUseful(line);
                for (let len = 4; len <= Math.min(8, line.length); len++) {
                    for (let i = 0; i <= line.length - len; i++) {
                        addIfUseful(line.slice(i, i + len));
                    }
                }
            }

            // 支持 CCG / 8724 这类上下两行车牌
            for (let i = 0; i < lines.length - 1; i++) {
                addIfUseful(lines[i] + lines[i + 1]);
            }

            // 专门合并：纯字母行 + 纯数字行
            const letterLines = lines.filter(l => /^[A-Z]{1,3}$/.test(l));
            const digitLines = lines.filter(l => /^\d{2,4}$/.test(l));
            for (const letters of letterLines) {
                for (const digits of digitLines) {
                    addIfUseful(letters + digits);
                }
            }

            const plateRegex = /([A-Z]{1,3})\s*[-]?\s*(\d{1,4})\s*([A-Z]?)/g;
            let m;
            while ((m = plateRegex.exec(upper)) !== null) {
                addIfUseful(m[1] + m[2] + (m[3] || ''));
            }

            return Array.from(found).filter(p => this.validatePlate(p));
        }

        scoreCandidate(plate, confidence) {
            let score = confidence * 0.55;
            if (this.validatePlate(plate)) score += 45;
            if (/^[A-Z]{2,3}\d{3,4}[A-Z]?$/.test(plate)) score += 15;
            if (plate.length >= 5 && plate.length <= 7) score += 10;
            if (plate.length < 4) score -= 25;
            if (!/[A-Z]/.test(plate) || !/\d/.test(plate)) score -= 100;
            return score;
        }

        /**
         * 🧹 智能后处理 - 清理和修正识别结果
         */
        processText(text) {
            if (!text) return '';
            const candidates = this.extractPlateCandidates(text);
            if (candidates.length === 0) return '';
            candidates.sort((a, b) => this.scoreCandidate(b, 50) - this.scoreCandidate(a, 50));
            return candidates[0];
        }

        /**
         * 🎯 智能修正 - 根据马来西亚车牌格式修正常见OCR错误
         */
        smartCorrection(text) {
            if (!text || text.length < 3) return '';

            let result = text.toUpperCase().replace(/[^A-Z0-9]/g, '');
            result = result.replace(/^(MY|MALAYSIA|WP|PUTRAJAYA)+/i, '');
            if (!result || result.length < 3) return '';

            // 必须看起来像「字母开头 + 含数字」才修正，避免把 VEAY 这类噪声当车牌
            if (!/[A-Z]/.test(result) || !/[0-9OILZSBGQTA]/.test(result)) {
                return '';
            }

            let match = result.match(/^([A-Z]{1,3})(\d{1,4})([A-Z]?)$/);
            if (match) {
                return match[1] + match[2] + (match[3] || '');
            }

            // 前缀字母 + 疑似数字段（含易混字母）
            match = result.match(/^([A-Z]{1,3})([A-Z0-9]{1,5})([A-Z]?)$/);
            if (!match) return '';

            let [, prefix, middle, suffix] = match;

            // 中间段：仅把易混字母转成数字，再丢掉非数字
            middle = middle
                .replace(/O/g, '0')
                .replace(/D/g, '0')
                .replace(/Q/g, '0')
                .replace(/I/g, '1')
                .replace(/L/g, '1')
                .replace(/Z/g, '2')
                .replace(/S/g, '5')
                .replace(/B/g, '8')
                .replace(/G/g, '6')
                .replace(/T/g, '7');

            // 若中间几乎全是字母且无法转出数字，放弃
            const digits = middle.replace(/[^0-9]/g, '');
            if (!digits) return '';

            middle = digits.slice(0, 4);

            if (suffix && /^\d$/.test(suffix)) {
                middle = (middle + suffix).slice(0, 4);
                suffix = '';
            } else if (suffix) {
                suffix = suffix
                    .replace(/0/g, 'O')
                    .replace(/1/g, 'I')
                    .replace(/5/g, 'S')
                    .replace(/8/g, 'B')
                    .replace(/[^A-Z]/g, '');
            }

            prefix = prefix.replace(/[^A-Z]/g, '').slice(0, 3);
            if (!prefix || !middle) return '';

            const plate = prefix + middle + (suffix || '');
            return this.validatePlate(plate) ? plate : '';
        }

        validatePlate(text) {
            if (!text) return false;
            return this.platePatterns.some(pattern => pattern.test(text));
        }

        updateProgress(progress) {
            const percent = Math.round(progress * 100);
            console.log(`识别进度: ${percent}%`);
        }

        async terminate() {
            const tasks = [];
            if (this.worker) {
                tasks.push(this.worker.terminate());
                this.worker = null;
            }
            if (this.letterWorker) {
                tasks.push(this.letterWorker.terminate());
                this.letterWorker = null;
            }
            if (this.digitWorker) {
                tasks.push(this.digitWorker.terminate());
                this.digitWorker = null;
            }
            await Promise.all(tasks);
            this.isInitialized = false;
        }
    }

    const recognizer = new PlateRecognizer();
    let plateCache = [];

    // 页面加载后后台预热 OCR + 车牌缓存
    setTimeout(() => {
        recognizer.initialize().catch((err) => {
            console.warn('OCR预热失败（可忽略）:', err);
        });
        loadPlateCache().catch(() => {});
    }, 500);

    function localPlateSimilarity(a, b) {
        a = (a || '').toUpperCase();
        b = (b || '').toUpperCase();
        if (!a || !b) return 0;
        if (a === b) return 100;

        const maxLen = Math.max(a.length, b.length);
        const minLen = Math.min(a.length, b.length);
        let pos = 0;
        for (let i = 0; i < minLen; i++) {
            if (a[i] === b[i]) pos += 1;
            else {
                const confusable = {
                    '0': 'OQD', 'O': '0QD', '1': 'IL', 'I': '1L', 'L': '1I',
                    '5': 'S', 'S': '5', '8': 'B', 'B': '8', '2': 'Z', 'Z': '2',
                    '6': 'G', 'G': '6', 'A': '4', '4': 'A'
                };
                const set = confusable[a[i]] || '';
                if (set.includes(b[i])) pos += 0.7;
            }
        }
        const lenScore = 1 - Math.abs(a.length - b.length) / maxLen;
        return Math.round(((pos / maxLen) * 0.75 + lenScore * 0.25) * 100);
    }

    function matchPlateLocally(ocrResult) {
        if (!ocrResult || plateCache.length === 0) return null;
        let best = null;
        for (const plate of plateCache) {
            const similarity = localPlateSimilarity(ocrResult, plate);
            if (!best || similarity > best.similarity) {
                best = { plate_number: plate, similarity };
            }
        }
        return best;
    }

    async function loadPlateCache() {
        try {
            const tokenEl = document.querySelector('input[name="csrf_token"]');
            if (!tokenEl) return;
            const formData = new FormData();
            formData.append('csrf_token', tokenEl.value);
            const response = await fetch('process/list_plates.php', {
                method: 'POST',
                body: formData
            });
            const result = await response.json();
            if (result && result.success && Array.isArray(result.plates)) {
                plateCache = result.plates;
                console.log('📋 车牌缓存已加载:', plateCache.length);
            }
        } catch (error) {
            console.warn('车牌缓存加载失败:', error);
        }
    }

    // ===== 模糊匹配功能 =====
    
    /**
     * 在数据库中查找最相似的车牌
     */
    async function findSimilarPlates(ocrResult) {
        // 优先本地缓存，避免每帧打 API
        const local = matchPlateLocally(ocrResult);
        if (local) {
            return {
                success: true,
                suggestions: [local],
                exact_match: local.similarity >= 100
            };
        }

        try {
            const formData = new FormData();
            formData.append('plate_number', ocrResult);
            formData.append('csrf_token', document.querySelector('input[name="csrf_token"]').value);

            const response = await fetch('process/fuzzy_search_process.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();
            if (!result || !result.success) return null;
            return result;
        } catch (error) {
            console.error('❌ 模糊匹配失败:', error);
            return null;
        }
    }

    /**
     * 自动选择最相似的数据库车牌（无需用户选择）
     */
    function showPlateSuggestions(ocrResult, suggestions) {
        if (!suggestions || suggestions.length === 0) {
            // 数据库中没有车牌
            showMessage('⚠️ ' + t('scan.no_data_error'), 'warning');
            return null;
        }

        const bestMatch = suggestions[0];
        
        // 无论相似度多少，自动使用最相似的数据库车牌
        console.log(`🎯 Auto matched: ${bestMatch.plate_number} (${bestMatch.similarity}%)`);
        console.log(`📋 Other candidates:`, suggestions.slice(1, 3).map(s => `${s.plate_number} (${s.similarity}%)`).join(', '));
        
        showMessage(t('scan.ocr_matched', {ocr: ocrResult, matched: bestMatch.plate_number, similarity: bestMatch.similarity}), 'success');
        
        return bestMatch.plate_number;
    }

    // ===== 摄像头功能 =====
    let cameraStream = null;
    let autoScanRunning = false;
    let autoScanBusy = false;
    let scanGeneration = 0;
    let scanAttempt = 0;
    let preferredScanMode = null; // 'one' | 'two' | null
    const recentCandidates = [];
    const dbVoteMap = {};
    const videoElement = document.getElementById('cameraVideo');
    const canvasElement = document.getElementById('cameraCanvas');
    const videoContainer = document.getElementById('videoContainer');
    const recognitionStatus = document.getElementById('recognitionStatus');
    const statusText = document.getElementById('statusText');
    const progressFill = document.getElementById('progressFill');
    
    const startCameraBtn = document.getElementById('startCamera');
    const stopCameraBtn = document.getElementById('stopCamera');

    // 上传识别才用百分比进度；自动扫描单独处理，避免 100% 来回跳
    recognizer.updateProgress = function(progress) {
        if (autoScanRunning) return;
        const percent = Math.round(progress * 100);
        if (progressFill) {
            progressFill.style.width = percent + '%';
        }
        if (statusText) {
            statusText.textContent = t('scan.recognizing_plate') + ` ${percent}%`;
        }
    };

    if (startCameraBtn) {
        startCameraBtn.addEventListener('click', startCamera);
    }

    async function startCamera() {
        if (cameraStream || autoScanRunning) return;

        try {
            statusText.textContent = t('scan.initializing_ocr');
            recognitionStatus.style.display = 'block';
            progressFill.style.width = '8%';

            // 先预热 OCR + 车牌缓存，避免第一帧卡很久
            await Promise.all([
                recognizer.initialize(),
                loadPlateCache()
            ]);

            cameraStream = await navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: { ideal: 'environment' },
                    width: { ideal: 1280 },
                    height: { ideal: 720 },
                    focusMode: { ideal: 'continuous' }
                }
            });

            videoElement.srcObject = cameraStream;
            await videoElement.play();

            videoContainer.style.display = 'block';
            startCameraBtn.style.display = 'none';
            stopCameraBtn.style.display = 'inline-block';
            statusText.textContent = t('scan.auto_scanning');
            progressFill.style.width = '20%';
            scanAttempt = 0;
            preferredScanMode = null;

            showMessage(t('scan.camera_auto_started'), 'success');
            autoScanRunning = true;
            recentCandidates.length = 0;
            Object.keys(dbVoteMap).forEach((key) => delete dbVoteMap[key]);
            const generation = ++scanGeneration;
            autoScanLoop(generation);
        } catch (error) {
            console.error('摄像头启动失败:', error);
            showMessage(t('scan.camera_start_failed'), 'error');
            recognitionStatus.style.display = 'none';
        }
    }

    function captureCurrentFrame() {
        return new Promise((resolve) => {
            const sourceWidth = videoElement.videoWidth;
            const sourceHeight = videoElement.videoHeight;
            if (!sourceWidth || !sourceHeight) {
                resolve(null);
                return;
            }
            const maxWidth = 720;
            const scale = Math.min(1, maxWidth / sourceWidth);
            canvasElement.width = Math.max(1, Math.round(sourceWidth * scale));
            canvasElement.height = Math.max(1, Math.round(sourceHeight * scale));
            const ctx = canvasElement.getContext('2d');
            ctx.drawImage(videoElement, 0, 0, canvasElement.width, canvasElement.height);
            canvasElement.toBlob(resolve, 'image/jpeg', 0.85);
        });
    }

    async function autoScanLoop(generation) {
        const startedAt = Date.now();
        let lastStatusAt = 0;

        const setStableStatus = (force = false) => {
            const now = Date.now();
            if (!force && now - lastStatusAt < 700) return;
            lastStatusAt = now;
            const seconds = Math.max(1, Math.floor((now - startedAt) / 1000));
            statusText.textContent = t('scan.auto_scanning_timed', {seconds});
            progressFill.style.width = Math.min(88, 20 + seconds * 8) + '%';
        };

        setStableStatus(true);

        while (autoScanRunning && cameraStream && generation === scanGeneration) {
            if (autoScanBusy || !videoElement.videoWidth) {
                await new Promise(resolve => setTimeout(resolve, 50));
                continue;
            }

            autoScanBusy = true;
            scanAttempt += 1;
            try {
                setStableStatus();

                const result = await recognizer.recognizeFastFromVideo(
                    videoElement,
                    scanAttempt,
                    preferredScanMode
                );
                const plateNumber = result && result.plate ? result.plate : '';

                if (!autoScanRunning || generation !== scanGeneration) break;

                if (plateNumber && recognizer.validatePlate(plateNumber)) {
                    statusText.textContent = t('scan.confirming_plate', {plate: plateNumber});
                    lastStatusAt = Date.now();

                    const best = matchPlateLocally(plateNumber) || (await findSimilarPlates(plateNumber))?.suggestions?.[0];

                    if (best && best.similarity >= 68) {
                        // 只有库内匹配成功才锁定模式，避免误锁拖慢另一种车牌
                        if (result && result.mode) {
                            preferredScanMode = result.mode;
                        }

                        const key = best.plate_number;
                        if (!dbVoteMap[key]) {
                            dbVoteMap[key] = { plate: key, votes: 0, bestSimilarity: 0 };
                        }
                        dbVoteMap[key].votes += 1;
                        dbVoteMap[key].bestSimilarity = Math.max(dbVoteMap[key].bestSimilarity, best.similarity);

                        const exact = best.plate_number === plateNumber || best.similarity >= 82;
                        const strong = dbVoteMap[key].votes >= 2 && dbVoteMap[key].bestSimilarity >= 68;

                        if (exact || strong) {
                            await completeAutomaticScan(plateNumber, best);
                            break;
                        }
                    } else {
                        setStableStatus(true);
                    }
                } else {
                    setStableStatus();
                }
            } catch (error) {
                console.error('自动扫描帧失败:', error);
                setStableStatus(true);
            } finally {
                autoScanBusy = false;
            }

            if (autoScanRunning && generation === scanGeneration) {
                await new Promise(resolve => setTimeout(resolve, 30));
            }
        }
    }

    async function completeAutomaticScan(ocrPlate, bestMatch) {
        autoScanRunning = false;
        progressFill.style.width = '100%';
        statusText.textContent = t('scan.plate_confirmed', {plate: bestMatch.plate_number});
        plateInput.value = bestMatch.plate_number;
        showMessage(t('scan.ocr_matched', {
            ocr: ocrPlate,
            matched: bestMatch.plate_number,
            similarity: bestMatch.similarity
        }), 'success');

        // 先停摄像头，再切到手动查询并提交
        stopCamera(true);
        if (tabButtons[0]) tabButtons[0].click();

        await new Promise(resolve => setTimeout(resolve, 150));
        if (searchForm) {
            if (typeof searchForm.requestSubmit === 'function') {
                searchForm.requestSubmit();
            } else {
                searchForm.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
            }
        }
    }

    if (stopCameraBtn) {
        stopCameraBtn.addEventListener('click', function() {
            stopCamera();
        });
    }

    function stopCamera(keepStatusVisible = false) {
        autoScanRunning = false;
        scanGeneration++;
        recentCandidates.length = 0;
        Object.keys(dbVoteMap).forEach((key) => delete dbVoteMap[key]);
        scanAttempt = 0;
        preferredScanMode = null;

        if (cameraStream) {
            cameraStream.getTracks().forEach(track => track.stop());
            cameraStream = null;
        }

        videoElement.srcObject = null;
        videoContainer.style.display = 'none';
        if (!keepStatusVisible) {
            recognitionStatus.style.display = 'none';
            progressFill.style.width = '0%';
        }
        
        startCameraBtn.style.display = 'inline-block';
        stopCameraBtn.style.display = 'none';
    }

    // ===== 图片上传功能 =====
    const uploadArea = document.getElementById('uploadArea');
    const plateImage = document.getElementById('plateImage');
    const imagePreview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    const removeImageBtn = document.getElementById('removeImage');
    const recognizeBtn = document.getElementById('recognizeBtn');
    const uploadStatus = document.getElementById('uploadStatus');
    const uploadStatusText = document.getElementById('uploadStatusText');
    const uploadProgressFill = document.getElementById('uploadProgressFill');

    let uploadedFile = null;

    if (uploadArea && plateImage) {
        // 点击上传区域触发文件选择
        uploadArea.addEventListener('click', function() {
            plateImage.click();
        });

        // 拖放功能
        uploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.style.borderColor = '#2563eb';
            this.style.backgroundColor = '#eff6ff';
        });

        uploadArea.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.style.borderColor = '#e2e8f0';
            this.style.backgroundColor = 'transparent';
        });

        uploadArea.addEventListener('drop', function(e) {
            e.preventDefault();
            this.style.borderColor = '#e2e8f0';
            this.style.backgroundColor = 'transparent';

            const files = e.dataTransfer.files;
            if (files.length > 0) {
                handleImageUpload(files[0]);
            }
        });

        // 文件选择变化
        plateImage.addEventListener('change', function() {
            if (this.files.length > 0) {
                handleImageUpload(this.files[0]);
            }
        });

        // 移除图片
        if (removeImageBtn) {
            removeImageBtn.addEventListener('click', function() {
                resetImageUpload();
            });
        }

        // 识别按钮
        if (recognizeBtn) {
            recognizeBtn.addEventListener('click', async function() {
            if (!uploadedFile) {
                showMessage(t('scan.please_upload_image'), 'warning');
                return;
            }

                await recognizePlateFromImage(uploadedFile);
            });
        }
    }

    function handleImageUpload(file) {
        if (!file.type.match('image.*')) {
            showMessage(t('scan.invalid_image_format'), 'error');
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            showMessage(t('scan.image_too_large'), 'error');
            return;
        }

        uploadedFile = file;

        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            uploadArea.style.display = 'none';
            imagePreview.style.display = 'block';
            recognizeBtn.style.display = 'inline-block';
            showMessage(t('scan.image_uploaded'), 'success');
        };
        reader.readAsDataURL(file);
    }

    function resetImageUpload() {
        uploadedFile = null;
        plateImage.value = '';
        previewImg.src = '';
        imagePreview.style.display = 'none';
        recognizeBtn.style.display = 'none';
        uploadArea.style.display = 'block';
        uploadStatus.style.display = 'none';
    }

    async function recognizePlateFromImage(file) {
        uploadStatus.style.display = 'block';
        uploadStatusText.textContent = t('scan.initializing_ocr');
        uploadProgressFill.style.width = '0%';
        recognizeBtn.disabled = true;
        recognizeBtn.textContent = t('scan.recognizing');

        // 更新进度显示
        recognizer.updateProgress = function(progress) {
            const percent = Math.round(progress * 100);
            uploadProgressFill.style.width = percent + '%';
            uploadStatusText.textContent = t('scan.recognizing_plate') + ` ${percent}%`;
        };

        try {
            const plateNumber = await recognizer.recognize(file, { useRoi: true, tryFullImage: true });

            if (plateNumber && recognizer.validatePlate(plateNumber)) {
                uploadProgressFill.style.width = '100%';
                uploadStatusText.textContent = t('scan.matching_database');

                const fuzzyResult = await findSimilarPlates(plateNumber);
                
                if (fuzzyResult && fuzzyResult.success && fuzzyResult.suggestions.length > 0) {
                    const bestMatch = fuzzyResult.suggestions[0];
                    const minSimilarity = 55;
                    
                    console.log('🔍 OCR识别:', plateNumber);
                    console.log('🎯 最相似:', bestMatch.plate_number, '(相似度:', bestMatch.similarity + '%)');

                    if (bestMatch.similarity >= minSimilarity) {
                        showMessage(t('scan.ocr_matched', {ocr: plateNumber, matched: bestMatch.plate_number, similarity: bestMatch.similarity}), 'success');
                        plateInput.value = bestMatch.plate_number;
                        
                        setTimeout(() => {
                            resetImageUpload();
                            tabButtons[0].click();
                            showMessage(t('scan.matched_click_search', {plate: bestMatch.plate_number}), 'success');
                        }, 1500);
                    } else {
                        plateInput.value = plateNumber;
                        showMessage(t('scan.ocr_low_similarity', {ocr: plateNumber, similarity: bestMatch.similarity}), 'warning');
                        setTimeout(() => {
                            resetImageUpload();
                            tabButtons[0].click();
                        }, 1000);
                    }
                } else {
                    plateInput.value = plateNumber;
                    showMessage('⚠️ ' + t('scan.no_data_error'), 'warning');
                    recognizeBtn.disabled = false;
                    recognizeBtn.textContent = '🔍 ' + t('scan.btn_search');
                }

            } else {
                plateInput.value = '';
                uploadStatusText.textContent = t('scan.no_text_recognized');
                showMessage(t('scan.upload_no_text_hint'), 'warning');
                recognizeBtn.disabled = false;
                recognizeBtn.textContent = '🔍 ' + t('scan.btn_search');
            }

        } catch (error) {
            console.error('识别错误:', error);
            plateInput.value = '';
            uploadStatusText.textContent = t('scan.recognition_failed');
            showMessage(t('scan.recognition_error') + ': ' + error.message, 'error');
            recognizeBtn.disabled = false;
            recognizeBtn.textContent = '🔍 ' + t('scan.btn_search');
        }
    }

    // ===== 辅助函数 =====
    
    function displaySearchResult(data) {
        messageContainer.innerHTML = '';
        
        const html = `
            <div class="plate-display">
                <div class="plate-number">${data.plate_number}</div>
            </div>
            
            <div class="result-section">
                <h4>🚗 ${t('searchResult.vehicleInfo')}</h4>
                <div class="result-item">
                    <span class="result-label">${t('searchResult.plateNumber')}</span>
                    <span class="result-value">${data.plate_number}</span>
                </div>
                <div class="result-item">
                    <span class="result-label">${t('searchResult.vehicleType')}</span>
                    <span class="result-value">${data.vehicle_type}</span>
                </div>
                <div class="result-item">
                    <span class="result-label">${t('searchResult.brand')}</span>
                    <span class="result-value">${data.brand}</span>
                </div>
                <div class="result-item">
                    <span class="result-label">${t('searchResult.color')}</span>
                    <span class="result-value">${data.color}</span>
                </div>
                <div class="result-item">
                    <span class="result-label">${t('searchResult.year')}</span>
                    <span class="result-value">${data.year}</span>
                </div>
            </div>

            <div class="result-section">
                <h4>👤 ${t('searchResult.ownerInfo')}</h4>
                <div class="result-item">
                    <span class="result-label">${t('searchResult.username')}</span>
                    <span class="result-value">${data.owner.username}</span>
                </div>
                <div class="result-item">
                    <span class="result-label">${t('searchResult.fullName')}</span>
                    <span class="result-value">${data.owner.full_name}</span>
                </div>
                <div class="result-item">
                    <span class="result-label">${t('searchResult.phoneNumber')}</span>
                    <span class="result-value">${data.owner.phone_number}</span>
                </div>
                <div class="result-item">
                    <span class="result-label">${t('searchResult.email')}</span>
                    <span class="result-value">${data.owner.email}</span>
                </div>
            </div>
        `;

        resultContent.innerHTML = html;
        searchResult.style.display = 'block';
        searchResult.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function showMessage(message, type) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message message-${type} fade-in`;
        messageDiv.textContent = message;
        messageContainer.appendChild(messageDiv);

        messageDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        
        // 自动隐藏成功消息
        if (type === 'success') {
            setTimeout(() => {
                messageDiv.style.opacity = '0';
                setTimeout(() => messageDiv.remove(), 300);
            }, 5000);
        }
    }

    // 页面卸载时清理资源
    window.addEventListener('beforeunload', () => {
        stopCamera();
        recognizer.terminate();
    });
});
