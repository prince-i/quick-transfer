<?php
session_start();
require_once 'config/config.php';

header('Content-Type: application/json');

$uploadDir = __DIR__ . '/uploads/';

// 1. Cleanup routine: Delete files older than 10 minutes (600 seconds)
$files = glob($uploadDir . '*');
$now = time();
foreach ($files as $file) {
    if (is_file($file)) {
        if ($now - filemtime($file) >= 600) {
            unlink($file);
        }
    }
}

// 2. Handle Upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CAPTCHA
    if (!isset($_POST['captcha']) || empty($_POST['captcha']) || !isset($_SESSION['captcha'])) {
        echo json_encode(['success' => false, 'message' => 'CAPTCHA is required']);
        exit;
    }
    
    if (strtoupper($_POST['captcha']) !== $_SESSION['captcha']) {
        echo json_encode(['success' => false, 'message' => 'Invalid CAPTCHA']);
        exit;
    }
    
    // Clear captcha so it can't be reused
    unset($_SESSION['captcha']);

    if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'Upload failed']);
        exit;
    }

    $file = $_FILES['file'];
    $originalName = basename($file['name']);
    
    // Generate unique ID
    $fileId = uniqid('qr_');
    $dataPath = $uploadDir . $fileId . '.dat';
    $metaPath = $uploadDir . $fileId . '.meta';

    if (move_uploaded_file($file['tmp_name'], $dataPath)) {
        // Save metadata
        $meta = [
            'name' => $originalName,
            'size' => filesize($dataPath),
            'type' => $file['type'],
            'time' => $now
        ];
        file_put_contents($metaPath, json_encode($meta));

        // Return the download URL identifier
        echo json_encode([
            'success' => true,
            'id' => $fileId
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to move uploaded file']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>
