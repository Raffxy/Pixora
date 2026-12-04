<?php
require_once '../config.php';
header('Content-Type: application/json');

$count = isset($_GET['count']) ? (int)$_GET['count'] : null;

try {
    if ($count) {
        $stmt = $conn->prepare("SELECT * FROM templates WHERE photo_count = :count AND is_active = 1 ORDER BY id DESC");
        $stmt->bindParam(':count', $count);
    } else {
        $stmt = $conn->prepare("SELECT * FROM templates WHERE is_active = 1 ORDER BY id DESC");
    }
    $stmt->execute();
    $templates = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Parse config_json
    foreach ($templates as &$t) {
        if (isset($t['config_json'])) {
            $t['config_json'] = json_decode($t['config_json'], true);
        }
    }

    echo json_encode(['templates' => $templates]);
} catch(PDOException $e) {
    echo json_encode(['templates' => [], 'error' => $e->getMessage()]);
}
