<?php
session_start();
require 'db.php';

try {
    $stmt = $conn->prepare("
        UPDATE users 
        SET usage_count = usage_count + 1 
        WHERE id = :user_id
        AND has_paid = 0
    ");
    $stmt->execute(['user_id' => $_SESSION['user_id']]);
    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    echo json_encode(['success' => false]);
}
?>