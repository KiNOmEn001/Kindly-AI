<?php
session_start();
require 'db.php';

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM user_settings WHERE user_id = :user_id");
$stmt->execute(['user_id' => $user_id]);
$settings = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$settings) {
    // Insert default settings if none exist
    $stmt = $conn->prepare("INSERT INTO user_settings (user_id) VALUES (:user_id)");
    $stmt->execute(['user_id' => $user_id]);
    $settings = ['theme' => 'dark', 'font_size' => 16];
}

header('Content-Type: application/json');
echo json_encode($settings);