<?php
session_start();
require 'db.php';

header('Content-Type: application/json'); // Ensure JSON response

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Decode the JSON input
        $data = json_decode(file_get_contents('php://input'), true);

        // Validate required fields
        if (!isset($data['conversationId'], $data['role'], $data['content'])) {
            throw new Exception('Missing required fields');
        }

        $conversationId = $data['conversationId'];
        $role = $data['role'];
        $content = $data['content'];
        $userId = $_SESSION['user_id'];

        // Validate session
        if (!$userId) {
            throw new Exception('User not authenticated');
        }

        // Prepare the content for storage
        $contentToSave = $content;
        if (is_array($content)) {
            // If content is an array (e.g., contains text and images), encode it as JSON
            $contentToSave = json_encode($content);
        }

        // Save the message to the database
        $stmt = $conn->prepare("INSERT INTO conversations (user_id, conversation_id, role, content) VALUES (:user_id, :conversation_id, :role, :content)");
        $stmt->execute([
            'user_id' => $userId,
            'conversation_id' => $conversationId,
            'role' => $role,
            'content' => $contentToSave
        ]);

        // Increment the user's usage count if the message is from the user
        if ($role === 'user') {
            $stmt = $conn->prepare("UPDATE users SET usage_count = usage_count + 1 WHERE id = :user_id");
            $stmt->execute(['user_id' => $userId]);
        }

        // Return success response
        echo json_encode(['status' => 'success']);
    } catch (Exception $e) {
        // Handle errors
        echo json_encode([
            'status' => 'error',
            'message' => $e->getMessage()
        ]);
    }
} else {
    // Handle invalid request method
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method'
    ]);
}
?>