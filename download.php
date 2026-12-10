<?php
require_once 'config/config.php';

$uploadDir = __DIR__ . '/uploads/';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid request");
}

$id = basename($_GET['id']); // Sanitize input
$dataPath = $uploadDir . $id . '.dat';
$metaPath = $uploadDir . $id . '.meta';

if (!file_exists($dataPath) || !file_exists($metaPath)) {
    die("File not found or has expired (Files are deleted after 10 minutes).");
}

$now = time();
if ($now - filemtime($dataPath) >= 600) {
    unlink($dataPath);
    unlink($metaPath);
    die("This file has expired and was securely deleted.");
}

$meta = json_decode(file_get_contents($metaPath), true);
$filename = $meta['name'];
$filesize = $meta['size'];
$type = $meta['type'];

header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($filename) . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . $filesize);

readfile($dataPath);
exit;
?>
