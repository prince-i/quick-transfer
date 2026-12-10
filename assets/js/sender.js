$(document).ready(function () {
    const fileInput = document.getElementById('file-input');
    const btnStart = document.getElementById('btn-start');

    const qrCanvas = document.getElementById('qr-canvas');
    const qrPlaceholder = document.getElementById('qr-placeholder');
    const linkContainer = document.getElementById('link-container');
    const downloadLink = document.getElementById('download-link');

    const progressBar = document.getElementById('progress-bar');
    const progressContainer = document.getElementById('upload-progress-container');

    const statStatus = document.getElementById('stat-status');

    let file = null;
    let qr = new QRious({
        element: qrCanvas,
        size: 300,
        level: 'M'
    });

    const captchaSection = document.getElementById('captcha-section');
    const captchaImage = document.getElementById('captcha-image');
    const captchaInput = document.getElementById('captcha-input');
    const refreshCaptchaBtn = document.getElementById('refresh-captcha');

    function refreshCaptcha() {
        captchaImage.src = 'captcha.php?' + new Date().getTime();
        captchaInput.value = '';
    }

    refreshCaptchaBtn.addEventListener('click', function (e) {
        e.preventDefault();
        refreshCaptcha();
    });

    fileInput.addEventListener('change', function (e) {
        if (e.target.files.length > 0) {
            file = e.target.files[0];
            document.getElementById('info-name').textContent = file.name;
            document.getElementById('info-size').textContent = formatBytes(file.size);
            document.getElementById('file-info').style.display = 'block';
            captchaSection.style.display = 'block';

            btnStart.classList.remove('disabled');
        }
    });

    btnStart.addEventListener('click', function () {
        if (!file) return;

        const captchaVal = captchaInput.value.trim();
        if (!captchaVal) {
            M.toast({ html: 'Please enter the CAPTCHA code', classes: 'orange' });
            captchaInput.focus();
            return;
        }

        btnStart.classList.add('disabled');
        fileInput.disabled = true;

        qrPlaceholder.style.display = 'none';
        qrCanvas.style.display = 'none';
        linkContainer.style.display = 'none';
        progressContainer.style.display = 'block';

        statStatus.textContent = 'Uploading...';

        const formData = new FormData();
        formData.append('file', file);
        formData.append('captcha', captchaVal);

        $.ajax({
            url: 'upload.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            xhr: function () {
                var xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener("progress", function (evt) {
                    if (evt.lengthComputable) {
                        var percentComplete = (evt.loaded / evt.total) * 100;
                        progressBar.style.width = percentComplete + '%';
                    }
                }, false);
                return xhr;
            },
            success: function (response) {
                refreshCaptcha();
                if (response.success) {
                    showQRForId(response.id);
                    M.toast({ html: 'File uploaded successfully!', classes: 'green' });
                } else {
                    handleError(response.message || 'Upload failed');
                }
            },
            error: function () {
                refreshCaptcha();
                handleError('Server error during upload');
            }
        });
    });

    function showQRForId(id) {
        let baseUrl = '';

        if (window.CONFIG_APP_URL && window.CONFIG_APP_URL.trim() !== '') {
            // Use manually configured URL from config.php
            baseUrl = window.CONFIG_APP_URL.replace(/\/$/, "");
        } else {
            // Auto-detect based on current URL and server LAN IP
            const parsedUrl = new URL(window.location.href);
            if (window.SERVER_LAN_IP && (parsedUrl.hostname === 'localhost' || parsedUrl.hostname === '127.0.0.1')) {
                parsedUrl.hostname = window.SERVER_LAN_IP;
            }
            baseUrl = parsedUrl.href.substring(0, parsedUrl.href.lastIndexOf('/'));
        }

        const downloadUrl = baseUrl + '/download.php?id=' + id;

        qr.value = downloadUrl;
        qrPlaceholder.style.display = 'none';
        qrCanvas.style.display = 'block';

        downloadLink.href = downloadUrl;
        downloadLink.textContent = downloadUrl;
        linkContainer.style.display = 'block';

        progressContainer.style.display = 'none';

        statStatus.textContent = 'Ready! Scan the QR to download.';
        statStatus.className = 'green-text';
        btnStart.classList.remove('disabled');
        fileInput.disabled = false;
    }

    document.getElementById('btn-download-qr').addEventListener('click', function (e) {
        e.preventDefault();
        const dataUrl = qrCanvas.toDataURL('image/png');
        const link = document.createElement('a');
        link.download = 'QR_Transfer.png';
        link.href = dataUrl;
        link.click();
    });

    function handleError(msg) {
        statStatus.textContent = 'Error: ' + msg;
        statStatus.className = 'red-text';
        M.toast({ html: msg, classes: 'red' });
        btnStart.classList.remove('disabled');
        fileInput.disabled = false;
        progressContainer.style.display = 'none';
    }

    // --- History Sidenav Logic ---
    if (typeof window.initHistorySidenav === 'function') {
        window.initHistorySidenav(function (f) {
            showQRForId(f.id);
            M.toast({ html: 'Resharing ' + f.name });
        });
    }

    // Auto-load QR if redirected from index sidenav (?id=...)
    const initialId = new URLSearchParams(window.location.search).get('id');
    if (initialId) {
        showQRForId(initialId);
    }

    function formatBytes(bytes, decimals = 2) {
        if (!+bytes) return '0 Bytes';
        const k = 1024;
        const dm = decimals < 0 ? 0 : decimals;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return `${parseFloat((bytes / Math.pow(k, i)).toFixed(dm))} ${sizes[i]}`;
    }
});
