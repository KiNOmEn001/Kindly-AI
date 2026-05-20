<?php
require 'db.php';

try {
    // Test query to fetch all chat history
    $stmt = $conn->query("SELECT * FROM chat_history");
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    print_r($results);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>