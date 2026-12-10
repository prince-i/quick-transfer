<?php
session_start();
require_once 'config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Share File - <?= APP_NAME ?></title>
    <!-- Google Fonts: Roboto -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <!-- MaterializeCSS (Local Offline Version) -->
    <link rel="stylesheet" href="assets/vendor/materialize.min.css">
    <!-- Custom Dashboard CSS -->
    <link rel="stylesheet" href="assets/css/app.css">
</head>
<body>
    <!-- Full-Page Loading Overlay -->
    <div id="app-loader" role="status" aria-label="Loading application" style="position:fixed;inset:0;width:100%;height:100dvh;background-color:#0f172a;display:flex;align-items:center;justify-content:center;z-index:99999;">
        <img src="assets/img/logo.svg" alt="<?= APP_NAME ?>" class="app-loader__logo">
    </div>

    <nav class="app-nav">
        <div class="nav-wrapper container">
            <a href="#" data-target="history-sidenav" class="sidenav-trigger left nav-action-link" style="display: inline-flex; margin-left: 0;" title="Active Files">
                <i class="material-icons">menu</i>
                <span class="hide-on-small-only">History</span>
            </a>
            <a href="index.php" class="brand-logo center">
                <i class="material-icons">qr_code_2</i>
                <span>Share File</span>
            </a>
            <ul class="right hide-on-small-only">
                <li>
                    <a href="index.php" class="nav-action-link">
                        <i class="material-icons" style="font-size: 18px;">home</i>
                        <span>Home</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <main class="container main-container">
        <div class="row">

            <!-- Step 1: Upload Card -->
            <div class="col s12 m6 l5 offset-l1">
                <div class="card">
                    <div class="card-content">
                        <span class="card-title">
                            <i class="material-icons" style="color: var(--accent-cyan);">cloud_upload</i>
                            <span>1. Select File</span>
                        </span>

                        <div class="file-field input-field" style="margin-top: 24px;">
                            <div class="btn waves-effect waves-light">
                                <span>Browse</span>
                                <input type="file" id="file-input">
                            </div>
                            <div class="file-path-wrapper">
                                <input class="file-path validate" type="text" placeholder="Choose a file to share...">
                            </div>
                        </div>

                        <div id="file-info" class="file-info-box">
                            <p><strong>Name:</strong> <span id="info-name"></span></p>
                            <p><strong>Size:</strong> <span id="info-size"></span> bytes</p>
                        </div>

                        <div class="info-banner info-banner--accent">
                            <i class="material-icons" style="color: var(--accent-cyan);">timer</i>
                            <span>File will auto-delete in exactly 10 minutes.</span>
                        </div>

                        <!-- CAPTCHA Section -->
                        <div id="captcha-section" class="captcha-box">
                            <div class="captcha-row">
                                <img id="captcha-image" src="captcha.php" alt="CAPTCHA">
                                <a href="#" id="refresh-captcha" title="Refresh CAPTCHA">
                                    <i class="material-icons">refresh</i>
                                </a>
                            </div>
                            <div class="input-field" style="max-width: 210px; margin: 0 auto;">
                                <input id="captcha-input" type="text" maxlength="5">
                                <label for="captcha-input">Enter CAPTCHA Code</label>
                            </div>
                        </div>

                        <div class="action-buttons center-align" style="margin-top: 28px;">
                            <button id="btn-start" class="btn-large waves-effect waves-light green disabled full-width-btn">
                                <i class="material-icons right">send</i> Upload &amp; Generate Link
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 2: QR Display Card -->
            <div class="col s12 m6 l5">
                <div class="card center-align">
                    <div class="card-content">
                        <span class="card-title card-title--center">
                            <i class="material-icons" style="color: var(--accent-cyan);">qr_code_scanner</i>
                            <span>2. Scan to Download</span>
                        </span>

                        <div id="qr-container">
                            <canvas id="qr-canvas"></canvas>
                            <div id="qr-placeholder" class="qr-placeholder-box">
                                <i class="material-icons">qr_code</i>
                                <p>Waiting for upload...</p>
                            </div>
                        </div>

                        <!-- Direct Download Link (Hidden until upload completes) -->
                        <div id="link-container" style="display:none;">
                            <p>Or tap this direct link:</p>
                            <a id="download-link" href="#" target="_blank"></a>
                            <br>
                            <button id="btn-download-qr" class="btn-small waves-effect waves-light btn-secondary-outline">
                                <i class="material-icons left" style="font-size: 18px;">download</i> Save QR Image
                            </button>
                        </div>

                        <div class="progress" id="upload-progress-container" style="display:none;">
                            <div id="progress-bar" class="determinate" style="width: 0%"></div>
                        </div>

                        <div class="stats-panel">
                            <div class="row" style="margin-bottom: 0;">
                                <div class="col s12">
                                    <span class="stats-label">Status</span><br>
                                    <strong id="stat-status">Ready</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- History Sidenav -->
    <ul id="history-sidenav" class="sidenav">
        <li>
            <div class="sidenav-header">
                <h5><i class="material-icons" style="color: var(--accent-cyan); font-size: 24px;">history</i> Active Files</h5>
                <p>Tap a file to instantly reshare its QR code. Files automatically vanish when their timer hits zero.</p>
            </div>
        </li>
        <li><div class="divider" style="background-color: var(--glass-border);"></div></li>

        <li>
            <ul class="collection" id="history-list" style="margin: 0; padding: 0; border: none; background: transparent;">
                <!-- Populated by JS -->
                <div class="center-align" style="padding: 40px 0;">
                    <div class="preloader-wrapper small active">
                        <div class="spinner-layer spinner-blue-only">
                            <div class="circle-clipper left"><div class="circle"></div></div>
                            <div class="gap-patch"><div class="circle"></div></div>
                            <div class="circle-clipper right"><div class="circle"></div></div>
                        </div>
                    </div>
                </div>
            </ul>
        </li>
    </ul>

    <script>
        // Inject configuration variables
        window.SERVER_LAN_IP = "<?php echo getHostByName(getHostName()); ?>";
        window.CONFIG_APP_URL = "<?php echo defined('APP_URL') ? APP_URL : ''; ?>";
    </script>
    <script src="assets/js/loader.js"></script>
    <script src="assets/vendor/jquery.min.js"></script>
    <script src="assets/vendor/materialize.min.js"></script>
    <script src="assets/vendor/qrious.min.js"></script>
    <script src="assets/js/history-sidenav.js"></script>
    <script src="assets/js/sender.js"></script>
</body>
</html>
