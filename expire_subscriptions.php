<?php
require 'db.php';

try {
    $conn->beginTransaction();
    
    // Expire old subscriptions
    $conn->exec("
        UPDATE users 
        SET has_paid = 0,
            usage_count = 0
        WHERE has_paid = 1
        AND subscription_date < DATE_SUB(NOW(), INTERVAL 1 MONTH)
    ");

    // Reset free tier counter
    $conn->exec("
        UPDATE users 
        SET usage_count = 0
        WHERE has_paid = 0
        AND usage_count >= 5
    ");

    $conn->commit();
    error_log("Subscription cleanup completed successfully");
    
} catch(PDOException $e) {
    $conn->rollBack();
    error_log("Subscription cleanup failed: " . $e->getMessage());
    exit(1);
}
?>