<?php
require_once '../config.php';
header('Content-Type: application/json');

$category = isset($_GET['category']) ? $_GET['category'] : null;

try {
    if ($category && $category !== 'All') {
        $stmt = $conn->prepare("SELECT * FROM stickers WHERE category = :category ORDER BY id ASC");
        $stmt->bindParam(':category', $category);
    } else {
        $stmt = $conn->prepare("SELECT * FROM stickers ORDER BY id ASC");
    }
    $stmt->execute();
    $stickers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['stickers' => $stickers]);
} catch(PDOException $e) {
    echo json_encode(['stickers' => [], 'error' => $e->getMessage()]);
}
