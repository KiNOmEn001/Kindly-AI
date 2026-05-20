<?php
session_start();
require 'db.php';

if (!isset($_GET['conversationId'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Conversation ID is required']);
    exit();
}

$conversationId = $_GET['conversationId'];
$user_id = $_SESSION['user_id'];

try {
    // Fetch messages for the conversation
    $stmt = $conn->prepare("SELECT * FROM conversations WHERE conversation_id = :conversation_id AND user_id = :user_id ORDER BY created_at ASC");
    $stmt->execute(['conversation_id' => $conversationId, 'user_id' => $user_id]);
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return messages as JSON
    echo json_encode($messages);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>