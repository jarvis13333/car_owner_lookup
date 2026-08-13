/**
 * 人脸识别页面JavaScript - 真实人脸比对
 * Face Recognition Page JavaScript - Real Face Matching
 */

let faceApiLoaded = false;
let modelsLoaded = false;

// 加载Face-api.js模型
async function loadFaceApiModels() {
    if (modelsLoaded) return true;
    
    try {
        const MODEL_URL = 'https://cdn.jsdelivr.net/npm/@vladmandic/face-api/model';
        
        await Promise.all([
            faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL),
            faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL),
            faceapi.nets.ssdMobilenetv1.loadFromUri(MODEL_URL)
        ]);
        
        modelsLoaded = true;
        console.log('Face-api.js models loaded successfully');
        return true;
    } catch (error) {
        console.error('Failed to load face-api.js models:', error);
        return false;
    }
}

document.addEventListener('DOMContentLoaded', function() {
    console.log('Face Recognition.js loaded');
    
    const messageContainer = document.getElementById('message-container');
    const recognitionResult = document.getElementById('recognitionResult');
    const resultContent = document.getElementById('resultContent');
    const progressDiv = document.getElementById('recognitionProgress');
    const progressBar = document.getElementById('progressBar');
    const progressText = document.getElementById('progressText');

    // Tab切换
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');

    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetTab = this.getAttribute('data-tab');
            tabButtons.forEach(btn => btn.classList.remove('active'));
            tabContents.forEach(content => content.classList.remove('active'));
            this.classList.add('active');
            document.getElementById(`${targetTab}-tab`).classList.add('active');
        });
    });

    // 摄像头功能
    let faceStream = null;
    const faceVideo = document.getElementById('faceVideo');
    const faceCanvas = document.getElementById('faceCanvas');
    const faceVideoContainer = document.getElementById('faceVideoContainer');
    const startFaceCameraBtn = document.getElementById('startFaceCamera');
    const captureFaceBtn = document.getElementById('captureFace');
    const stopFaceCameraBtn = document.getElementById('stopFaceCamera');

    if (startFaceCameraBtn) {
        startFaceCameraBtn.addEventListener('click', async function() {
            try {
                faceStream = await navigator.mediaDevices.getUserMedia({
                    video: { 
                        facingMode: 'user',
                        width: { ideal: 640 },
                        height: { ideal: 480 }
                    }
                });

                faceVideo.srcObject = faceStream;
                faceVideoContainer.style.display = 'block';
                startFaceCameraBtn.style.display = 'none';
                captureFaceBtn.style.display = 'inline-block';
                stopFaceCameraBtn.style.display = 'inline-block';

                showMessage(t('face.camera_started'), 'success');

            } catch (error) {
                console.error('摄像头启动失败:', error);
                showMessage(t('face.camera_start_failed'), 'error');
            }
        });
    }

    if (captureFaceBtn) {
        captureFaceBtn.addEventListener('click', async function() {
            if (!faceVideo.videoWidth) {
                showMessage(t('face.wait_camera_ready'), 'warning');
                return;
            }

            faceCanvas.width = faceVideo.videoWidth;
            faceCanvas.height = faceVideo.videoHeight;

            const ctx = faceCanvas.getContext('2d');
            ctx.drawImage(faceVideo, 0, 0);

            captureFaceBtn.disabled = true;
            captureFaceBtn.textContent = t('face.recognizing');

            try {
                const blob = await new Promise(resolve => {
                    faceCanvas.toBlob(resolve, 'image/jpeg', 0.95);
                });

                await performFaceRecognition(blob);

            } catch (error) {
                console.error('识别错误:', error);
                showMessage(t('face.recognition_failed', {error: error.message}), 'error');
            } finally {
                captureFaceBtn.disabled = false;
                captureFaceBtn.textContent = '📸 ' + t('face.btn_capture');
            }
        });
    }

    if (stopFaceCameraBtn) {
        stopFaceCameraBtn.addEventListener('click', function() {
            stopFaceCamera();
        });
    }

    function stopFaceCamera() {
        if (faceStream) {
            faceStream.getTracks().forEach(track => track.stop());
            faceStream = null;
        }
        faceVideo.srcObject = null;
        faceVideoContainer.style.display = 'none';
        startFaceCameraBtn.style.display = 'inline-block';
        captureFaceBtn.style.display = 'none';
        stopFaceCameraBtn.style.display = 'none';
    }

    // 上传照片功能
    const faceUploadArea = document.getElementById('faceUploadArea');
    const faceUploadInput = document.getElementById('faceUploadInput');
    const uploadedFacePreview = document.getElementById('uploadedFacePreview');
    const uploadedFaceImg = document.getElementById('uploadedFaceImg');
    const removeUploadedFaceBtn = document.getElementById('removeUploadedFace');
    const recognizeBtn = document.getElementById('recognizeBtn');
    const faceUploadForm = document.getElementById('faceUploadForm');

    let uploadedFaceFile = null;

    if (faceUploadArea && faceUploadInput) {
        faceUploadArea.addEventListener('click', function() {
            faceUploadInput.click();
        });

        faceUploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.style.borderColor = '#2563eb';
            this.style.backgroundColor = '#eff6ff';
        });

        faceUploadArea.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.style.borderColor = '#e2e8f0';
            this.style.backgroundColor = 'transparent';
        });

        faceUploadArea.addEventListener('drop', function(e) {
            e.preventDefault();
            this.style.borderColor = '#e2e8f0';
            this.style.backgroundColor = 'transparent';

            const files = e.dataTransfer.files;
            if (files.length > 0) {
                handleFaceUpload(files[0]);
            }
        });

        faceUploadInput.addEventListener('change', function() {
            if (this.files.length > 0) {
                handleFaceUpload(this.files[0]);
            }
        });

        if (removeUploadedFaceBtn) {
            removeUploadedFaceBtn.addEventListener('click', function() {
                resetFaceUpload();
            });
        }

        if (faceUploadForm) {
            faceUploadForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                if (!uploadedFaceFile) {
                    showMessage(t('face.please_upload'), 'warning');
                    return;
                }

                await performFaceRecognition(uploadedFaceFile);
            });
        }
    }

    function handleFaceUpload(file) {
        if (!file.type.match('image.*')) {
            showMessage(t('face.invalid_image'), 'error');
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            showMessage(t('scan.image_too_large'), 'error');
            return;
        }

        uploadedFaceFile = file;

        const reader = new FileReader();
        reader.onload = function(e) {
            uploadedFaceImg.src = e.target.result;
            faceUploadArea.style.display = 'none';
            uploadedFacePreview.style.display = 'block';
            recognizeBtn.style.display = 'inline-block';
            showMessage(t('face.image_uploaded'), 'success');
        };
        reader.readAsDataURL(file);
    }

    function resetFaceUpload() {
        uploadedFaceFile = null;
        faceUploadInput.value = '';
        uploadedFaceImg.src = '';
        uploadedFacePreview.style.display = 'none';
        recognizeBtn.style.display = 'none';
        faceUploadArea.style.display = 'block';
    }

    // 人脸识别核心功能 - 真实人脸比对
    async function performFaceRecognition(imageBlob) {
        progressDiv.style.display = 'block';
        recognitionResult.style.display = 'none';
        messageContainer.innerHTML = '';
        
        progressBar.style.width = '0%';
        progressText.textContent = t('face.loading_model');

        try {
            // 加载Face-api.js模型
            const modelsLoaded = await loadFaceApiModels();
            if (!modelsLoaded) {
                throw new Error(t('face.model_load_failed'));
            }
            
            progressBar.style.width = '20%';
            
            // 获取所有用户的人脸数据
            progressText.textContent = t('face.fetching_users');
            const formData = new FormData();
            formData.append('csrf_token', document.querySelector('input[name="csrf_token"]').value);
            
            const response = await fetch('process/face_search.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (!result.success || result.total === 0) {
                progressDiv.style.display = 'none';
                showMessage(t('face.no_users'), 'warning');
                return;
            }

            progressBar.style.width = '40%';
            progressText.textContent = t('face.detecting_face');

            // 检测上传图片中的人脸
            const img = await loadImage(imageBlob);
            const detections = await faceapi
                .detectSingleFace(img)
                .withFaceLandmarks()
                .withFaceDescriptor();

            if (!detections) {
                progressDiv.style.display = 'none';
                showMessage(t('face.no_face_detected'), 'error');
                return;
            }

            const uploadedDescriptor = detections.descriptor;

            progressBar.style.width = '60%';
            progressText.textContent = t('face.comparing', {total: result.total});

            // 加载所有用户的人脸描述符并比对
            let bestMatch = null;
            let bestDistance = 1; // 距离越小越相似，范围0-1

            for (let i = 0; i < result.users.length; i++) {
                const user = result.users[i];
                
                try {
                    // 加载用户的人脸照片
                    const userImg = await loadImage(user.face_image);
                    const userDetection = await faceapi
                        .detectSingleFace(userImg)
                        .withFaceLandmarks()
                        .withFaceDescriptor();

                    if (userDetection) {
                        // 计算人脸特征向量的欧氏距离
                        const distance = faceapi.euclideanDistance(uploadedDescriptor, userDetection.descriptor);
                        
                        console.log(`用户 ${user.username} 的相似度距离: ${distance}`);
                        
                        if (distance < bestDistance) {
                            bestDistance = distance;
                            bestMatch = user;
                        }
                    }
                } catch (error) {
                    console.error(`用户 ${user.username} 的人脸检测失败:`, error);
                }
                
                // 更新进度
                const progress = 60 + (i / result.users.length) * 30;
                progressBar.style.width = progress + '%';
            }

            progressBar.style.width = '95%';
            progressText.textContent = t('face.analyzing');

            // 判断是否找到匹配
            // 阈值：0.6，小于此值认为是同一人
            const threshold = 0.6;

            if (bestMatch && bestDistance < threshold) {
                progressBar.style.width = '100%';
                progressText.textContent = t('face.success');
                
                console.log(`最佳匹配: ${bestMatch.username}, 距离: ${bestDistance}`);

                // 显示结果
                displayRecognitionResult(bestMatch, bestDistance);

                // 记录识别日志
                recordRecognitionLog(bestMatch.id, true);
            } else {
                progressBar.style.width = '100%';
                progressText.textContent = t('face.no_result');
                progressDiv.style.display = 'none';
                
                showMessage(t('face.no_match_detail', {
                    detail: bestMatch
                        ? t('face.closest_distance', {distance: bestDistance.toFixed(3), threshold: threshold})
                        : ''
                }), 'warning');
                
                // 记录失败日志
                recordRecognitionLog(null, false);
            }

            // 停止摄像头
            stopFaceCamera();

        } catch (error) {
            console.error('识别错误:', error);
            progressDiv.style.display = 'none';
            showMessage(t('face.fail_hint', {error: error.message}), 'error');
        }
    }

    // 辅助函数：加载图片为HTMLImageElement
    function loadImage(source) {
        return new Promise((resolve, reject) => {
            const img = new Image();
            img.crossOrigin = 'anonymous';
            
            if (source instanceof Blob) {
                const url = URL.createObjectURL(source);
                img.onload = () => {
                    URL.revokeObjectURL(url);
                    resolve(img);
                };
                img.onerror = reject;
                img.src = url;
            } else {
                img.onload = () => resolve(img);
                img.onerror = reject;
                img.src = source;
            }
        });
    }

    function displayRecognitionResult(user, similarity) {
        progressDiv.style.display = 'none';
        
        // 计算相似度百分比（距离越小越相似）
        const similarityPercent = Math.round((1 - similarity) * 100);
        
        const html = `
            <div class="face-result-container">
                <div class="face-result-header">
                    <img src="${user.face_image}" alt="${user.full_name}" class="face-result-img">
                    <div class="face-result-info">
                        <h3>✅ ${t('face.success_title')}</h3>
                        <p>${t('face.matched_user')} <strong>${user.full_name}</strong></p>
                        <p style="color: #10b981; font-size: 0.875rem;">
                            ${t('face.similarity', {percent: similarityPercent, distance: similarity.toFixed(3)})}
                        </p>
                    </div>
                </div>
                
                <div class="result-section">
                    <h4>🚗 ${t('searchResult.vehicleInfo')}</h4>
                    <div class="result-item">
                        <span class="result-label">${t('searchResult.plateNumber')}</span>
                        <span class="result-value">${user.vehicle.plate_number}</span>
                    </div>
                    <div class="result-item">
                        <span class="result-label">${t('searchResult.vehicleType')}</span>
                        <span class="result-value">${user.vehicle.vehicle_type}</span>
                    </div>
                    <div class="result-item">
                        <span class="result-label">${t('searchResult.brand')}</span>
                        <span class="result-value">${user.vehicle.brand}</span>
                    </div>
                    <div class="result-item">
                        <span class="result-label">${t('searchResult.color')}</span>
                        <span class="result-value">${user.vehicle.color}</span>
                    </div>
                    <div class="result-item">
                        <span class="result-label">${t('searchResult.year')}</span>
                        <span class="result-value">${user.vehicle.year}</span>
                    </div>
                </div>

                <div class="result-section">
                    <h4>👤 ${t('searchResult.ownerInfo')}</h4>
                    <div class="result-item">
                        <span class="result-label">${t('searchResult.username')}</span>
                        <span class="result-value">${user.username}</span>
                    </div>
                    <div class="result-item">
                        <span class="result-label">${t('searchResult.fullName')}</span>
                        <span class="result-value">${user.full_name}</span>
                    </div>
                    <div class="result-item">
                        <span class="result-label">${t('searchResult.phoneNumber')}</span>
                        <span class="result-value">${user.phone_number}</span>
                    </div>
                    <div class="result-item">
                        <span class="result-label">${t('searchResult.email')}</span>
                        <span class="result-value">${user.email}</span>
                    </div>
                </div>
            </div>
        `;

        resultContent.innerHTML = html;
        recognitionResult.style.display = 'block';
        recognitionResult.scrollIntoView({ behavior: 'smooth', block: 'start' });
        
        showMessage(t('face.face_success'), 'success');
    }

    function recordRecognitionLog(userId, success) {
        // 记录识别日志（可选）
        console.log('Recognition log:', { userId, success });
    }

    document.getElementById('newRecognition')?.addEventListener('click', function() {
        recognitionResult.style.display = 'none';
        progressDiv.style.display = 'none';
        messageContainer.innerHTML = '';
        resetFaceUpload();
    });

    function showMessage(message, type) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message message-${type} fade-in`;
        messageDiv.textContent = message;
        messageContainer.innerHTML = '';
        messageContainer.appendChild(messageDiv);
        messageDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    window.addEventListener('beforeunload', () => {
        stopFaceCamera();
    });
});

