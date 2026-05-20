<?php
session_start();
require 'db.php';

$user_id = $_SESSION['user_id'];
$data = json_decode(file_get_contents('php://input'), true);

$stmt = $conn->prepare("UPDATE user_settings SET 
    theme = :theme, 
    font_size = :font_size 
    WHERE user_id = :user_id");

$stmt->execute([
    'theme' => $data['theme'],
    'font_size' => $data['font_size'],
    'user_id' => $user_id
]);

echo json_encode(['success' => true]);