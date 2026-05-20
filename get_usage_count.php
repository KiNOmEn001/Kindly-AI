<?php
session_start();
require 'db.php';

header('Content-Type: application/json'); // Set proper content type

if (!isset($_SESSION['email'])) {
    echo json_encode(['error' => 'User not authenticated']);
    exit();
}

try {
    // Use email column since you're storing email in session
    $stmt = $conn->prepare("SELECT usage_count FROM users WHERE email = :email");
    $stmt->execute(['email' => $_SESSION['email']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        echo json_encode(['usage_count' => $user['usage_count']]);
    } else {
        echo json_encode(['error' => 'User not found']);
    }
} catch(PDOException $e) {
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>