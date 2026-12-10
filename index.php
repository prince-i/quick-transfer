<?php
require_once 'config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?></title>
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
                <span><?= APP_NAME ?></span>
            </a>
            <ul class="right hide-on-small-only">
                <li>
                    <a href="sender.php" class="nav-action-link">
                        <i class="material-icons" style="font-size: 18px;">cloud_upload</i>
                        <span>Share</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <main class="container main-container valign-wrapper">
        <div class="row" style="width: 100%; margin-bottom: 0;">
            <div class="col s12 m10 offset-m1 l8 offset-l2">

                <div class="card center-align main-card">
                    <div class="card-content">
                        <h4 class="hero-title">Instant Local File Sharing</h4>
                        <p class="hero-subtitle">
                            Lightning-fast local network file transfer. Upload a file to generate a scannable QR code in seconds.
                        </p>

                        <div class="row" style="margin-bottom: 0;">
                            <div class="col s12 m8 offset-m2">
                                <a href="sender.php" class="btn-large waves-effect waves-light full-width-btn btn-primary-solid">
                                    <i class="material-icons left">cloud_upload</i>Start Sharing
                                </a>
                                <p class="hero-caption">No app required on the receiving device.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- How It Works Section -->
                <div class="card">
                    <div class="card-content">
                        <span class="card-title">
                            <i class="material-icons" style="color: var(--accent-cyan);">info_outline</i>
                            <span>How It Works</span>
                        </span>

                        <ol class="steps-list">
                            <li>
                                <span class="step-badge">1</span>
                                <span>Select a file to securely upload to your local server.</span>
                            </li>
                            <li>
                                <span class="step-badge">2</span>
                                <span>A unique QR code containing the direct download link is instantly generated.</span>
                            </li>
                            <li>
                                <span class="step-badge">3</span>
                                <span>Scan the QR code with any standard smartphone camera to download the file.</span>
                            </li>
                        </ol>

                        <div class="info-banner">
                            <i class="material-icons" style="color: var(--accent-cyan);">security</i>
                            <span>Both devices must be on the same local Wi-Fi network. Uploaded files are automatically and permanently deleted after 10 minutes.</span>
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

    <!-- Scripts -->
    <script src="assets/js/loader.js"></script>
    <script src="assets/vendor/jquery.min.js"></script>
    <script src="assets/vendor/materialize.min.js"></script>
    <script src="assets/js/history-sidenav.js"></script>
    <script>
        $(document).ready(function () {
            initHistorySidenav(function (file) {
                window.location.href = 'sender.php?id=' + encodeURIComponent(file.id);
            });
        });
    </script>
</body>
</html>
