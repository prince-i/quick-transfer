<?php
require_once 'config/config.php';

header('Content-Type: application/json');

$uploadDir = __DIR__ . '/uploads/';

$activeFiles = [];
$now = time();

if (is_dir($uploadDir)) {
    $files = glob($uploadDir . '*.meta');
    
    foreach ($files as $metaPath) {
        $id = basename($metaPath, '.meta');
        $dataPath = $uploadDir . $id . '.dat';
        
        // 1. Cleanup check
        if ($now - filemtime($dataPath) >= 600) {
            if (file_exists($dataPath)) unlink($dataPath);
            if (file_exists($metaPath)) unlink($metaPath);
            continue; // Skip this file, it's deleted
        }
        
        // 2. Add to active list
        if (file_exists($dataPath)) {
            $meta = json_decode(file_get_contents($metaPath), true);
            $timeLeft = 600 - ($now - filemtime($dataPath));
            
            $activeFiles[] = [
                'id' => $id,
                'name' => $meta['name'],
                'size' => $meta['size'],
                'timeLeft' => $timeLeft
            ];
        }
    }
}

// Sort by time left (newest first, i.e., highest time left)
usort($activeFiles, function($a, $b) {
    return $b['timeLeft'] <=> $a['timeLeft'];
});

echo json_encode([
    'success' => true,
    'files' => $activeFiles
]);
?>
