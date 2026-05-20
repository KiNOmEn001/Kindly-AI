<?php
session_start();
require 'db.php';

if (!isset($_SESSION['email'])) {
    echo json_encode(['error' => 'Unauthenticated']);
    exit;
}

try {
    $stmt = $conn->prepare("SELECT subscription_expiry FROM users WHERE email = :email");
    $stmt->execute(['email' => $_SESSION['email']]);
    $user = $stmt->fetch();

    $isValid = false;
    if ($user && $user['subscription_expiry']) {
        $expiry = new DateTime($user['subscription_expiry']);
        $now = new DateTime();
        $isValid = $now < $expiry;
    }

    echo json_encode(['has_access' => $isValid]);
} catch(PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}