<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit();
}

require 'db.php';

$data = json_decode(file_get_contents('php://input'), true);
$conversationId = $data['conversationId'];
$userId = $_SESSION['user_id'];

try {
    $stmt = $conn->prepare("DELETE FROM conversations WHERE conversation_id = :conversation_id AND user_id = :user_id");
    $stmt->execute([
        ':conversation_id' => $conversationId,
        ':user_id' => $userId
    ]);
    
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true]);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Conversation not found']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>