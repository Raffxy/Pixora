<?php
require_once '../config.php';
header('Content-Type: application/json');

$user_id = isLoggedIn() ? $_SESSION['user_id'] : null;

try {
    $stmt = $conn->prepare("INSERT INTO downloads (user_id, project_id) VALUES (:uid, 0)");
    $stmt->bindParam(':uid', $user_id);
    $stmt->execute();
    echo json_encode(['success' => true]);
} catch(PDOException $e) {
    echo json_encode(['success' => false]);
}
