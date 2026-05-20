<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.html');
    exit();
}

require 'db.php';

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM conversations WHERE user_id = :user_id ORDER BY created_at ASC");
$stmt->execute(['user_id' => $user_id]);
$conversations = $stmt->fetchAll(PDO::FETCH_ASSOC);

$groupedConversations = [];
foreach ($conversations as $conversation) {
    $content = $conversation['content'];
    
    // Decode user messages from JSON
    if ($conversation['role'] === 'user') {
        $decoded = json_decode($content, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            $content = $decoded;
        }
    }
    
    $groupedConversations[$conversation['conversation_id']][] = [
        'role' => $conversation['role'],
        'content' => $content
    ];
}
?>

<!DOCTYPE html>
<head>
    <link rel="icon" type="image/x-icon" href="https://i.ibb.co/VVdrZLm/502d5d69-6535-4092-be10-cb1b81514b46.jpg">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta property="og:locale" content="en_US">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="AB AI TECH">
    <meta name="keywords" content="AI Assistant, Technology, Programming Help">
    <meta property="og:image" content="https://i.ibb.co/VVdrZLm/502d5d69-6535-4092-be10-cb1b81514b46.jpg">
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/highlight.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/styles/github-dark.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dompurify/3.0.5/purify.min.js"></script>
    <script src="https://code.responsivevoice.org/responsivevoice.js?key=ujGBXNy6"></script>
    <script src="https://js.paystack.co/v1/inline.js"></script>
    <title>CHAT BT AI</title>
    <style>
     


     .modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7);
    z-index: 10000;
    justify-content: center;
    align-items: center;
}

.modal-content {
    background: var(--primary-bg);
    padding: 2rem;
    border-radius: 1rem;
    width: 90%;
    max-width: 600px;
    border: 1px solid var(--border-color);
}

.modal-content h3 {
    margin-bottom: 1rem;
    color: var(--text-primary);
}

.close {
    color: var(--text-secondary);
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}

.close:hover {
    color: var(--text-primary);
}
#payButton{
    margin-top: 1rem;
    padding: 0.75rem 1.5rem;
    background: var(--accent-blue);
    color: white;
    border: none;
    border-radius: 0.5rem;
    cursor: pointer;
}
     
/* Music Visualizer Styles */
#visualizer {
    display: flex;
    gap: 5px;
    align-items: flex-end;
    height: 50px;
    display: none; /* Hidden by default */
}

.bar {
    width: 10px;
    background: #0d6efd;
    animation: bounce 1s infinite;
    animation-timing-function: ease-in-out;
}

.bar:nth-child(1) { animation-delay: 0s; }
.bar:nth-child(2) { animation-delay: 0.1s; }
.bar:nth-child(3) { animation-delay: 0.2s; }
.bar:nth-child(4) { animation-delay: 0.3s; }
.bar:nth-child(5) { animation-delay: 0.4s; }

@keyframes bounce {
    0%, 100% { height: 10px; }
    50% { height: 30px; } 
}


.close-btn {
    background: none;
    border: none;
    color: var(--text-secondary);
    cursor: pointer;
    padding: 0.25rem;
    transition: color 0.2s;
}

.close-btn:hover {
    color: var(--accent-blue);
}


/* TTS Button Styles */
.tts-btn {
    background: none;
    border: none;
    color: var(--text-secondary);
    cursor: pointer;
    padding: 0.5rem;
    margin-top: 0.5rem;
    transition: all 0.2s ease;
    border-radius: 50%; /* Start as a circle */
    width: 36px; /* Fixed size */
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.tts-btn:hover {
    color: var(--accent-blue);
    background: rgba(59, 130, 246, 0.1); /* Light background on hover */
}

/* Circular state when active */
.tts-btn.active {
    background: var(--accent-blue);
    color: white;
    transform: scale(1.1); /* Slightly enlarge when active */
}
     

     /* PDF Modal Styles */
#pdfModal textarea {
    width: 100%;
    padding: 1rem;
    margin-bottom: 1rem;
    background: var(--input-bg);
    border: 1px solid var(--border-color);
    border-radius: 0.5rem;
    color: var(--text-primary);
    font-size: 1rem;
    resize: vertical;
}

#pdfModal textarea:focus {
    outline: none;
    border-color: var(--accent-blue);
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
}

#convertButton {
    padding: 0.75rem 1.5rem;
    background: var(--accent-blue);
    color: white;
    border: none;
    border-radius: 0.5rem;
    cursor: pointer;
}

#convertButton:disabled {
    background: var(--text-secondary);
    cursor: not-allowed;
}
     
     .regenerate-btn {
    background: var(--accent-blue);
    color: white;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 0.5rem;
    cursor: pointer;
    margin-top: 0.5rem;
    transition: background 0.2s;
}

.regenerate-btn:hover {
    background: #2563eb;
}

     .input-container {
    position: fixed;
    bottom: 30px; 
    left: 0;
    right: 0;
    background: var(--primary-bg);
    border-top: 1px solid var(--border-color);
    padding: 1rem 0;
    box-shadow: 0 -4px 12px rgba(0,0,0,0.1);
}

.active-conversation {
    background-color: var(--secondary-bg);
    border-left: 4px solid var(--accent-blue);
}


.sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            left: -260px;
            top: 0;
            background: var(--primary-bg);
            border-right: 1px solid var(--border-color);
            transition: 0.3s;
            z-index: 1000;
            overflow-y: auto;
            padding-top: 60px;
        }

        .sidebar.active {
            left: 0;
        }

        .sidebar-header {
            padding: 1rem;
            border-bottom: 1px solid var(--border-color);
            position : sticky;
            top :0;
            background: var(--primary-bg);
            z-index: 1;

        }



        .menu-toggle {
    position: fixed;
    left: 1rem;
    top: 1rem;
    background: var(--secondary-bg);
    border: none;
    color: var(--text-primary);
    padding: 0.5rem 1rem;
    border-radius: 0.5rem;
    cursor: pointer;
    z-index: 1001;
    display: flex;
    align-items: center;
    justify-content: center;
}

.menu-toggle .blue-dot {
    width: 8px;
    height: 8px;
    background: #4cff00;
    border-radius: 50%;
    margin-left: 8px;
    display: none;
}

.menu-toggle.has-new-message .blue-dot {
    display: block;
}

        .conversation-list {
            padding: 0.5rem;
            
        }



        .conversation-item {
    position: relative;
    padding-right: 2rem;
}

.delete-btn {
    position: absolute;
    right: 0.5rem;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: var(--text-secondary);
    cursor: pointer;
    opacity: 0;
    transition: opacity 0.2s;
    padding: 0.25rem;
}

.conversation-item:hover .delete-btn {
    opacity: 1;
}

.delete-btn:hover {
    color: #ef4444;
}




.logout-btn {
    width: 100%;
    padding: 0.75rem;
    background: #ef4444; /* Red color for logout */
    color: white;
    border: none;
    border-radius: 0.5rem;
    cursor: pointer;
    margin-top: 0.5rem; /* Add some spacing between buttons */
    transition: background 0.2s;
}

.logout-btn:hover {
    background: #dc2626; /* Darker red on hover */
}





.ai-button {
    background: none;
    border: none;
    color: var(--text-secondary);
    padding: 0.5rem;
    cursor: pointer;
    transition: color 0.2s;
    margin-right: 0.5rem;
}

.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7);
    z-index: 10000;
    justify-content: center;
    align-items: center;
}

.modal-content {
    background: var(--primary-bg);
    padding: 2rem;
    border-radius: 1rem;
    width: 90%;
    max-width: 600px;
    border: 1px solid var(--border-color);
}

.modal-content h3 {
    margin-bottom: 1rem;
    color: var(--text-primary);
}

.input-group {
    display: flex;
    align-items: center;
    gap: 0.5rem; /* Space between buttons */
    background: var(--input-bg);
    border: 1px solid var(--border-color);
    border-radius: 20px; /* Rounded corners */
    padding: 0.5rem 1rem;
    width: 100%; /* Full width */
}

#promptInput {
    flex: 1;
    padding: 0.75rem;
    background: var(--input-bg);
    border: 1px solid var(--border-color);
    border-radius: 0.5rem;
    color: var(--text-primary);
}

#generateButton {
    padding: 0.75rem 1.5rem;
    background: var(--accent-blue);
    color: white;
    border: none;
    border-radius: 0.5rem;
    cursor: pointer;
}

#imageContainer {
    margin-top: 1rem;
    text-align: center;
}

#generatedImage {
    max-width: 100%;
    border-radius: 0.5rem;
    border: 1px solid var(--border-color);
}

#downloadButton {
    margin-top: 1rem;
    padding: 0.75rem 1.5rem;
    background: var(--accent-blue);
    color: white;
    border: none;
    border-radius: 0.5rem;
    cursor: pointer;
}

.loader {
    border: 4px solid var(--border-color);
    border-top: 4px solid var(--accent-blue);
    border-radius: 50%;
    width: 40px;
    height: 40px;
    animation: spin 1s linear infinite;
    margin: 1rem auto;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.error-message {
    color: #ef4444;
    margin-top: 1rem;
    display: none;
}

.close {
    color: var(--text-secondary);
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}

.close:hover {
    color: var(--text-primary);
}

@media (max-width: 768px) {
    .modal-content {
        padding: 1rem;
    }

    .thinking-button {
        width: 9%;
        padding: 0.75rem;
        font-size: 11px;
        height: 40px;
    }
    
    #generateButton {
        padding: 0.5rem 1rem;
    }
}




modal-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    margin-top: 1rem;
}

.modal-buttons button {
    padding: 0.5rem 1.5rem;
    border-radius: 0.5rem;
    cursor: pointer;
}

.modal-buttons button:first-child {
    background: var(--accent-blue);
    color: white;
    border: none;
}

.modal-buttons button:last-child {
    background: var(--secondary-bg);
    color: var(--text-primary);
    border: 1px solid var(--border-color);
}




        

        .conversation-item {
            padding: 0.75rem;
            margin: 0.25rem 0;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: 0.2s;
        }

        .conversation-item:hover {
            background: var(--secondary-bg);
        }

        .new-chat-btn {
            width: 100%;
            padding: 0.75rem;
            background: var(--accent-blue);
            color: white;
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            margin-bottom: 1rem;
        }

        .menu-toggle {
            position: fixed;
            left: 1rem;
            top: 1rem;
            background: var(--secondary-bg);
            border: none;
            color: var(--text-primary);
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            cursor: pointer;
            z-index: 1001;
        }

        .chat-container {
            left: 0;
            transition: 0.3s;
        }

        .chat-container.sidebar-active {
            left: 260px;
            width: calc(100% - 260px);
        }

        :root {
            --primary-bg: #0f172a;
            --secondary-bg: #1e293b;
            --accent-blue: #3b82f6;
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            --border-color: #334155;
            --input-bg: #1e293b;
            --scrollbar-width: 8px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--primary-bg);
            color: var(--text-primary);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            height: 100vh;
            overflow: hidden;
        }

        .chat-container {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 100px;
            overflow-y: auto;
            padding: 1rem 0;
            scrollbar-width: thin;
            scrollbar-color: var(--accent-blue) var(--primary-bg);
        }

        .chat-container::-webkit-scrollbar {
            width: var(--scrollbar-width);
        }

        .chat-container::-webkit-scrollbar-track {
            background: var(--primary-bg);
        }

        .chat-container::-webkit-scrollbar-thumb {
            background-color: var(--accent-blue);
            border-radius: 4px;
        }

        .message-wrapper {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 1rem 150px;
            width: calc(100% - var(--scrollbar-width));
        }

        .message {
            padding: 1.25rem;
            margin: 1rem 0;
            max-width: 85%;
            border-radius: 1rem;
            line-height: 1.6;
            font-size: 16px;
        }

        .message.user {
            margin-left: auto;
            background: var(--accent-blue);
            color: white;
            border-radius: 16px 4px 16px 16px;
            padding: 8px 16px;
            max-width: fit-content;
            font-size: 0.875rem;
            line-height: 1.5;
            margin-bottom: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .message.user .message-content {
            text-align: right;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .message.ai {
            background: #0f172a;
            border-radius: 0.25rem 1rem 1rem 1rem;
            border: 1px solid #0f172a;
        }

        .input-container {
    position: fixed;
    bottom: 22px;
    left: 0;
    right: 0;
    background: var(--primary-bg);
    border-top: 1px solid var(--border-color);
    padding: 1rem;
    box-shadow: 0 -4px 12px rgba(0,0,0,0.1);
}
.input-wrapper {
    max-width: 800px;
    margin: 0 auto;
    position: relative;
    padding: 0 1rem;
}


.file-upload-container {
    position: relative;
    margin-bottom: 0.5rem;
}

.upload-btn {
    position: absolute;
    left: 0.5rem;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: var(--text-secondary);
    cursor: pointer;
    padding: 0.5rem;
    z-index: 2;
    transition: all 0.2s ease;
}
.upload-progress {
    width: 100%;
    height: 10px;
    background-color: #e0e0e0;
    border-radius: 5px;
    overflow: hidden;
    margin-top: 5px;
}

.progress-bar {
    height: 100%;
    width: 0%;
    background-color: #4caf50; /* Green progress */
    transition: width 0.1s linear;
}

.upload-btn:hover {
    color: var(--accent-blue);
    transform: translateY(-50%) scale(1.1);
}

.image-previews {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 0.5rem;
    padding-left: 2.5rem;
    flex-wrap: wrap;
}

.preview-item {
    position: relative;
    width: 60px;
    height: 60px;
    border-radius: 8px;
    overflow: hidden;
    border: 1px solid var(--border-color);
    transition: transform 0.2s ease;
}

.preview-item:hover {
    transform: translateY(-2px);
}

.preview-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.remove-btn {
    position: absolute;
    top: 2px;
    right: 2px;
    background: rgba(0,0,0,0.6);
    border: none;
    color: white;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    padding: 0;
    opacity: 0;
    transition: opacity 0.2s ease;
}

.preview-item:hover .remove-btn {
    opacity: 1;
}


.input-group {
    display: flex;
    align-items: flex-end;
    gap: 0.5rem;
    background: var(--input-bg);
    border: 1px solid var(--border-color);
    border-radius: 1rem;
    padding: 0.5rem 1rem;
    transition: all 0.2s ease;
}
.input-group:focus-within {
    border-color: var(--accent-blue);
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

#userInput {
    flex: 1;
    min-height: 44px;
    max-height: 200px;
    padding: 0.75rem 3.5rem 0.75rem 0.5rem;
    background: transparent;
    border: none;
    color: var(--text-primary);
    font-size: 1rem;
    line-height: 1.5;
    resize: none;
    overflow-y: auto;
}
#userInput:focus {
    outline: none;
    box-shadow: none;
}

/* Progress indicator */
.upload-progress {
    position: absolute;
    bottom: -4px;
    left: 0;
    right: 0;
    height: 2px;
    background: rgba(255,255,255,0.1);
}



.progress-bar {
    height: 100%;
    background: var(--accent-blue);
    transition: width 0.3s ease;
}

        input[type="text"] {
            width: 100%;
            padding: 1.25rem 3.5rem 1.25rem 1.5rem;
            background: var(--input-bg);
            border: 1px solid var(--border-color);
            border-radius: 1.5rem;
            color: var(--text-primary);
            font-size: 1rem;
            transition: all 0.2s;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }

        button.send {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            padding: 0.5rem;
            transition: color 0.2s;
            font-size: 1.2rem;
        }

        button.send:hover {
            color: var(--accent-blue);
        }

        .typing-indicator {
            display: inline-flex;
            gap: 6px;
            padding: 8px 16px;
            background: var(--secondary-bg);
            border-radius: 20px;
        }

        .typing-dot {
            width: 6px;
            height: 6px;
            background: var(--text-secondary);
            border-radius: 50%;
            animation: typing 1.4s infinite ease-in-out;
        }

        @keyframes typing {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-4px); }
        }

        pre {
            background: var(--primary-bg) !important;
            border: 1px solid var(--border-color) !important;
            border-radius: 8px !important;
            padding: 1.5rem !important;
            margin: 1rem 0 !important;
            position: relative;
            overflow-x: auto;
        }

        .copy-btn {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: var(--text-primary);
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            cursor: pointer;
            transition: opacity 0.2s;
        }

        .copy-btn:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        @media (max-width: 768px) {
            .chat-container {
                padding: 0;
            }

            .message-wrapper {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 1rem 150px;
            width: calc(100% - var(--scrollbar-width));
        }
            

        .preview-item {
        width: 50px;
        height: 50px;
    }
    
    

    .input-container {
        bottom: 20px; /* Move it up slightly on smaller screens */
        padding: 0.5rem 0; /* Reduce padding */
    }

            .message {
                max-width: 90%;
                padding: 1rem;
                font-size: 15px;
            }

            input[type="text"] {
                padding: 1rem 3rem 1rem 1rem;
                font-size: 15px;
            }

            button.send {
                right: 0.75rem;
            }
        }

        #userInput {
        padding: 0.5rem 2.5rem 0.5rem 0.5rem; /* Adjust padding */
        font-size: 0.875rem; /* Reduce font size */
    }
    .input-group {
        padding: 0.5rem; /* Reduce padding */
        gap: 0.25rem; /* Reduce gap between elements */
    }

    


/* Image Upload Button */
#imageUploadBtn {
    position: absolute;
    left: 3.5rem;
    top: 50%;
    transform: translateY(-50%);
    background: var(--accent-blue);
    border: none;
    color: white;
    padding: 0.5rem;
    border-radius: 50%;
    cursor: pointer;
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1;
}

/* Image Previews in Input Area */
.image-previews {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
    gap: 0.5rem;
    margin-bottom: 1rem;
    max-width: 800px;
    margin: 0 auto 1rem;
}

.thumbnail {
    position: relative;
    border-radius: 8px;
    overflow: hidden;
    aspect-ratio: 1/1;
}

.thumbnail img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.remove-image {
    position: absolute;
    top: 2px;
    right: 2px;
    background: rgba(0,0,0,0.7);
    border: none;
    color: white;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    padding: 0;
}

/* Images in Messages */
.message img {
    max-width: min(100%, 400px);
    border-radius: 12px;
    margin: 0.5rem 0;
    border: 1px solid var(--border-color);
    background: var(--primary-bg);
    padding: 4px;
}

.message .image-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 0.8rem;
    margin: 1rem 0;
}

/* Upload Progress Indicator */
.upload-status {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--text-secondary);
    font-size: 0.9rem;
    margin-top: 0.5rem;
}

.progress-bar {
    width: 100px;
    height: 4px;
    background: var(--border-color);
    border-radius: 2px;
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    background: var(--accent-blue);
    transition: width 0.3s ease;
}

/* Image Preview Modal */
#imagePreviewModal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.9);
    z-index: 10000;
    cursor: pointer;
}

#expandedImage {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    max-width: 90%;
    max-height: 90%;
    border-radius: 8px;
    border: 2px solid var(--border-color);
}

.upload-preview {
    border-radius: 8px;
    border: 1px solid var(--border-color);
    background: var(--primary-bg);
    padding: 2px;
    max-height: 150px;
    object-fit: contain;
}

.send-btn i {
    font-size: 1.1rem;
    margin-left: 2px;
}

.send-btn:hover {
    background: #2563eb;
    transform: scale(1.05);
}

.send-btn {
    background: var(--accent-blue);
    border: none;
    color: white;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
    position: absolute;
    right: 1.5rem;
    bottom: 0.75rem;
}

.attachment-btn:hover {
    color: var(--accent-blue);
}

.attachment-btn {
    background: none;
    border: none;
    color: var(--text-secondary);
    padding: 0.5rem;
    cursor: pointer;
    transition: color 0.2s;
    margin-right: 0.5rem;
}



@media (max-width: 480px) {
    .input-container {
        bottom: 45px; /* Move it up further on very small screens */
        padding: 0.25rem 0; /* Further reduce padding */
    }

    .input-group {
        padding: 0.25rem; /* Further reduce padding */
    }

    #userInput {
        padding: 0.25rem 2rem 0.25rem 0.25rem; /* Further adjust padding */
        font-size: 0.75rem; /* Further reduce font size */
    }

    .send-btn {
        width: 24px; /* Further reduce button size */
        height: 25px;
        right: 1.5rem; /* Adjust position */
        bottom: 0.55rem;
    }

    .attachment-btn, .ai-button {
        padding: 0.1rem; /* Further reduce padding for buttons */
    }

    .image-previews {
        grid-template-columns: repeat(auto-fill, minmax(40px, 1fr)); /* Further adjust image preview size */
    }

    .preview-item {
        width: 40px; /* Further reduce image preview size */
        height: 40px;
    }
}

.settings-btn {
    width: 100%;
    padding: 0.75rem;
    background: var(--secondary-bg);
    color: var(--text-primary);
    border: 1px solid var(--border-color);
    border-radius: 0.5rem;
    cursor: pointer;
    margin: 0.5rem 0;
    transition: all 0.2s;
}

.settings-btn:hover {
    background: var(--accent-blue);
    color: white;
}

.setting-item {
    margin: 1rem 0;
    padding: 1rem;
    background: var(--secondary-bg);
    border-radius: 0.5rem;
}

.setting-item label {
    display: block;
    margin-bottom: 0.5rem;
}

#themeSelect {
    background: var(--input-bg);
    color: var(--text-primary);
    padding: 0.5rem;
    border: 1px solid var(--border-color);
    border-radius: 0.5rem;
    width: 100%;
}

#fontSize {
    width: 100%;
    accent-color: var(--accent-blue);
}

.save-btn {
    width: 100%;
    padding: 0.75rem;
    background: var(--accent-blue);
    color: white;
    border: none;
    border-radius: 0.5rem;
    cursor: pointer;
    margin-top: 1rem;
}

.preview-themes {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
    margin: 1rem 0;
}

.theme-preview {
    height: 80px;
    border-radius: 8px;
    cursor: pointer;
    border: 2px solid transparent;
    transition: all 0.2s;
}

.theme-preview:hover {
    transform: scale(1.05);
}

.theme-preview.dark { background: #0f172a; border-color: #334155; }
.theme-preview.light { background: #ffffff; border-color: #e5e7eb; }
.theme-preview.blue { background: #0c4a6e; border-color: #0369a1; }

.theme-preview.active {
    border-color: var(--accent-blue);
    box-shadow: 0 0 10px rgba(59, 130, 246, 0.3);
}

.message.ai {
    background: var(--ai-message-bg);
    border: 1px solid var(--ai-message-border);
}

/* For light mode contrast */
center .message.ai {
    background: var(--ai-message-bg) !important;
}
  
.plan-options {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin: 1rem 0;
}

.plan-card {
    padding: 1rem;
    border: 2px solid var(--border-color);
    border-radius: 0.5rem;
    cursor: pointer;
    transition: all 0.2s;
    position: relative;
}

.plan-card:hover {
    border-color: var(--accent-blue);
}

.plan-card.selected {
    border-color: var(--accent-blue);
    background: rgba(59, 130, 246, 0.1);
}

.plan-check {
    position: absolute;
    top: 0.5rem;
    right: 0.5rem;
    color: var(--accent-blue);
    display: none;
}

.plan-card.selected .plan-check {
    display: block;
}

    </style>
</head>
<body>
    <button class="menu-toggle" onclick="toggleSidebar()">☰<span class="blue-dot"></span></button>
    
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <button class="new-chat-btn" onclick="createNewConversation()">New Chat</button>
            <button class="settings-btn" onclick="openSettingsModal()">⚙ Settings</button>
            <button class="logout-btn" onclick="logout()">Logout</button>
        </div>
        <div class="conversation-list" id="conversationList"></div>
    </div>

    <div class="chat-container" id="chatContainer">
        <div class="message-wrapper"></div>
    </div>

    <div class="input-container">
    <div class="input-wrapper">
        <div class="image-previews" id="imagePreviews"></div>
        <div class="input-group">
            <!-- Image Generation Button -->
            <button class="ai-button" onclick="openImageGenerator()">
                <i class="fas fa-star"></i>
            <!-- Document Button -->
<button class="attachment-btn" onclick="openPdfModal()">
    <i class="fas fa-file-pdf"></i>
</button>
            <!-- Attachment Button -->
            <button class="attachment-btn" onclick="document.getElementById('imageUpload').click()">
                <i class="fas fa-paperclip"></i>
            </button>
            <input type="file" id="imageUpload" multiple accept="image/*" style="display: none;">
            <!-- Text Input -->
            <textarea id="userInput" placeholder="Ask me anything..." rows="1"></textarea>
            <!-- Send Button -->
            <button class="send-btn" onclick="sendMessage()">
                <i class="fas fa-arrow-up"></i>
            </button>
        </div>
    </div>
</div>
       
    
               
        </div>
        
    </div>
    

    <div id="confirmationModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeConfirmation()">&times;</span>
        <h3>Generate AI Image?</h3>
        <p>This will open the AI image generator. Continue?</p>
        <div class="modal-buttons">
            <button onclick="proceedToGenerate()">Yes</button>
            <button onclick="closeConfirmation()">No</button>
        </div>
    </div>
</div>

    <div id="imageModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h3>Generate Image</h3>
        <div class="input-group">
            <input type="text" id="promptInput" placeholder="Describe the image you want to generate...">
            <button onclick="generateImage()" id="generateButton">Generate</button>
        </div>
        <div id="loader" class="loader" style="display: none;"></div>
        <div id="imageContainer">
            <img id="generatedImage" style="display: none;">
            <button id="downloadButton" style="display: none;" onclick="downloadImage()">Download</button>
        </div>
        <div id="error" class="error-message"></div>
    </div>
</div> <!-- Graph Modal -->
<div id="graphModal" class="modal">
    <div class="modal-content" style="max-width: 800px;">
        <span class="close" onclick="closeGraphModal()">&times;</span>
        <h3>AI Graph Generator</h3>
        
        <div class="input-group">
            <textarea id="graphPrompt" placeholder="Describe the graph you want (e.g., 'Bar graph of monthly sales from January to April')" rows="3"></textarea>
            <button onclick="generateGraphFromPrompt()">Generate</button>
        </div>
        
        <div id="graphLoader" style="display: none; text-align: center;">
            <p>AI is generating your graph...</p>
            <div class="typing-indicator">
                <div class="typing-dot"></div>
                <div class="typing-dot"></div>
                <div class="typing-dot"></div>
            </div>
        </div>
        
        <div id="graphResults" style="display: none;">
            <div id="graphVisualization" style="height: 300px; width: 100%; margin: 20px 0;"></div>
            
            <div class="graph-actions">
                <button onclick="insertGraphToChat()">Insert to Chat</button>
                <button onclick="downloadGraphData()">Download Data</button>
                <button onclick="copyGraphCode()">Copy Code</button>
            </div>
            
            <div id="graphCodeContainer" style="margin-top: 20px; display: none;">
                <h4>Implementation Code:</h4>
                <pre id="graphCode"></pre>
            </div>
        </div>
    </div>
</div>
<!-- PDF Modal -->
<div id="pdfModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closePdfModal()">&times;</span>
        <h3>Convert Text to PDF</h3>
        <textarea id="pdfText" placeholder="Enter text to convert to PDF..." rows="10"></textarea>
        <button onclick="convertToPdf()" id="convertButton">Convert to PDF</button>
        <div id="pdfLoader" class="loader" style="display: none;"></div>
        <div id="pdfError" class="error-message"></div>
    </div>
</div>

<div id="paymentModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closePaymentModal()">&times;</span>
        <h3>Choose Subscription Plan</h3>
        <div class="plan-options">
            <div class="plan-card" onclick="selectPlan('monthly')">
                <h4>Monthly</h4>
                <p>₵1/month</p>
                <div class="plan-check">✓</div>
            </div>
            <div class="plan-card" onclick="selectPlan('yearly')">
                <h4>Yearly</h4>
                <p>₵200/year</p>
                <div class="plan-check">✓</div>
            </div>
        </div>
        <button id="payButton" onclick="initializePayment()">Continue to Payment</button>
    </div>
</div>
<div id="settingsModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeSettingsModal()">&times;</span>
        <h3><i class="fas fa-palette"></i> Theme Settings</h3>
        <div class="settings-content">
            <div class="setting-item">
                <label>Select Theme:</label>
                <select id="themeSelect" class="theme-select">
                    <option value="dark">Dark Theme</option>
                    <option value="light">Light Theme</option>
                    <option value="blue">Ocean Blue</option>
                </select>
            </div>
            <div class="preview-themes">
                <div class="theme-preview dark" onclick="selectTheme('dark')"></div>
                <div class="theme-preview light" onclick="selectTheme('light')"></div>
                <div class="theme-preview blue" onclick="selectTheme('blue')"></div>
            </div>
            <div class="setting-item">
                <label>Font Size:</label>
                <input type="range" id="fontSize" min="12" max="20" value="16">
            </div>
        </div>
        <div class="modal-buttons">
            <button onclick="saveSettings()" class="save-btn">Save Changes</button>
            <button onclick="resetToDefaults()" class="reset-btn">Reset Defaults</button>
        </div>
    </div>
</div>
    </body>
    <script>
// Initialize chat history Map
const chatHistory = new Map();

// Load existing conversations from PHP
// Load existing conversations from PHP
<?php foreach ($groupedConversations as $conversationId => $messages): ?>
    chatHistory.set('<?= $conversationId ?>', <?= json_encode(array_map(function($msg) {
        // Decode JSON content if it's a string
        $content = $msg['content'];
        if (is_string($content)) {
            $decoded = json_decode($content, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $content = $decoded;
            }
        }

        return [
            'role' => $msg['role'],
            'content' => $content
        ];
    }, $messages), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>);
<?php endforeach; ?>


//jude
let selectedPlan = 'monthly';

function selectPlan(plan) {
    selectedPlan = plan;
    document.querySelectorAll('.plan-card').forEach(card => {
        card.classList.remove('selected');
    });
    event.currentTarget.classList.add('selected');
}

async function initializePayment() {
    const amount = selectedPlan === 'monthly' ? 100 : 20000; 
    const email = "<?= $_SESSION['email'] ?>";
    
    const handler = PaystackPop.setup({
        key: 'pk_live_72d2f119cb45af8af8a916d32057a808b3f6761d',
        email: email,
        amount: amount,
        currency: 'GHS',
        ref: 'SUB-' + Date.now(),
        metadata: {
            plan: selectedPlan
        },
        onClose: function() {
            alert('Payment cancelled');
        },
        callback: function(response) {
            verifyPayment(response.reference, email, selectedPlan);
        }
    });
    handler.openIframe();
}

async function verifyPayment(reference, email, plan) {
    try {
        const response = await fetch('verify_payment.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ reference, email, plan })
        });

        const data = await response.json();
        if (data.success) {
            alert('Payment successful! Subscription active until ' + data.expiry_date);
            closePaymentModal();
            window.location.reload();
        } else {
            alert('Payment verification failed');
        }
    } catch (error) {
        console.error('Payment verification error:', error);
        alert('Error verifying payment');
    }
}
// Open/Close Payment Modal
function openPaymentModal() {
    document.getElementById('paymentModal').style.display = 'flex';
}

function closePaymentModal() {
    document.getElementById('paymentModal').style.display = 'none';
}

// Check User Payment Status
async function checkUserPaymentStatus() {
    try {
        const response = await fetch('check_payment_status.php');
        const data = await response.json();
        return data.has_paid || data.usage_count < 5;
    } catch (error) {
        console.error('Error checking payment status:', error);
        return false;
    }
}

      // Updated JavaScript for image handling
let uploadedImages = [];

document.getElementById('imageUpload').addEventListener('change', function(e) {
    const files = Array.from(e.target.files);
    const previewContainer = document.getElementById('imagePreviews');
    
    files.forEach(file => {
        if (!file.type.startsWith('image/')) return;
        
        const reader = new FileReader();
        reader.onload = function(e) {
            const previewItem = document.createElement('div');
            previewItem.className = 'preview-item';
            previewItem.innerHTML = `
                <img src="${e.target.result}">
                <button class="remove-btn" onclick="removeImage(this)">&times;</button>
                <div class="upload-progress">
                    <div class="progress-bar" style="width: 0%"></div>
                </div>
            `;
            
            previewContainer.appendChild(previewItem);
            uploadedImages.push({
                element: previewItem,
                file: file,
                data: e.target.result.split(',')[1],
                mimeType: file.type
            });
            
            // Simulate upload progress
            simulateUploadProgress(previewItem);
        };
        reader.readAsDataURL(file);
    });
});



function simulateUploadProgress(previewItem) {
    const progressBar = previewItem.querySelector('.progress-bar');
    let width = 0;
    const interval = setInterval(() => {
        if (width >= 100) {
            clearInterval(interval);
            previewItem.querySelector('.upload-progress').remove();
            return;
        }
        width += 10;
        progressBar.style.width = `${width}%`;
    }, 50);
}

function removeImage(button) {
    const previewItem = button.closest('.preview-item');
    const index = Array.from(previewItem.parentNode.children).indexOf(previewItem);
    uploadedImages.splice(index, 1);
    previewItem.remove();
}

//dot com

let currentImageBlob = null;

function openImageGenerator() {
    document.getElementById("confirmationModal").style.display = "flex";
}

function proceedToGenerate() {
    closeConfirmation();
    document.getElementById("imageModal").style.display = "flex";
    document.getElementById("promptInput").focus();
}

function closeConfirmation() {
    document.getElementById("confirmationModal").style.display = "none";
}

async function generateImage() {
    const usageCount = await getUsageCount();
    if (usageCount >= 2) {
        openPaymentModal();
        return;
    }

    const prompt = document.getElementById("promptInput").value;
    const generateButton = document.getElementById("generateButton");
    const loader = document.getElementById("loader");
    const generatedImage = document.getElementById("generatedImage");
    const downloadButton = document.getElementById("downloadButton");
    const error = document.getElementById("error");

    generatedImage.style.display = "none";
    downloadButton.style.display = "none";
    error.style.display = "none";
    error.innerText = "";
    currentImageBlob = null;

    if (!prompt) {
        error.style.display = "block";
        error.innerText = "Please enter a prompt.";
        return;
    }

    generateButton.disabled = true;
    loader.style.display = "block";

    try {
        const apiUrl = `https://ab-hyper-ai.abrahamdw882.workers.dev/?q=${encodeURIComponent(prompt)}`;
        const response = await fetch(apiUrl, { method: "GET" });

        if (!response.ok) throw new Error(`API request failed`);

        const contentType = response.headers.get("Content-Type");
        if (contentType && contentType.includes("image/")) {
            currentImageBlob = await response.blob();
            const imageUrl = URL.createObjectURL(currentImageBlob);
            
            // New image handling with resizing
            const img = new Image();
            img.onload = function() {
                const maxSize = 350;
                const ratio = Math.min(maxSize / this.naturalWidth, maxSize / this.naturalHeight);
                
                generatedImage.width = this.naturalWidth * ratio;
                generatedImage.height = this.naturalHeight * ratio;
                generatedImage.src = imageUrl;
                generatedImage.style.display = "block";
                downloadButton.style.display = "block";
                
                generateButton.disabled = false;
                loader.style.display = "none";
            };
            
            img.onerror = function() {
                error.style.display = "block";
                error.innerText = "Failed to load generated image.";
                generateButton.disabled = false;
                loader.style.display = "none";
            };
            
            img.src = imageUrl;
        } else {
            throw new Error("Expected an image response, but got something else.");
        }
    } catch (err) {
        error.style.display = "block";
        error.innerText = "Failed to generate image. Please try again.";
        generateButton.disabled = false;
        loader.style.display = "none";
    }
}

function downloadImage() {
    if (!currentImageBlob) return;
    const link = document.createElement("a");
    link.download = "generated-image.png";
    link.href = URL.createObjectURL(currentImageBlob);
    link.click();
}

function closeModal() {
    document.getElementById("imageModal").style.display = "none";
    currentImageBlob = null;
}

// Enter key listener
document.getElementById("promptInput").addEventListener("keypress", (e) => {
    if (e.key === "Enter") generateImage();
});







//pdf
// Function to open the PDF modal
function openPdfModal() {
    document.getElementById("pdfModal").style.display = "flex";
    document.getElementById("pdfText").focus();
}

// Function to close the PDF modal
function closePdfModal() {
    document.getElementById("pdfModal").style.display = "none";
}

// Function to convert text to PDF
async function convertToPdf() {

    const usageCount = await getUsageCount();
    if (usageCount >= 5) {
        openPaymentModal();
        return;
    }

    const text = document.getElementById("pdfText").value.trim();
    const convertButton = document.getElementById("convertButton");
    const pdfLoader = document.getElementById("pdfLoader");
    const pdfError = document.getElementById("pdfError");

    pdfError.style.display = "none";
    pdfError.innerText = "";
    convertButton.disabled = true;
    pdfLoader.style.display = "block";

    if (!text) {
        pdfError.style.display = "block";
        pdfError.innerText = "Please enter some text.";
        convertButton.disabled = false;
        pdfLoader.style.display = "none";
        return;
    }

    try {
        const apiUrl = `https://bk9.fun/tools/pdf?q=${encodeURIComponent(text)}`;
        const response = await fetch(apiUrl);

        if (!response.ok) throw new Error(`API request failed`);

        const blob = await response.blob();
        const url = URL.createObjectURL(blob);

    const link = document.createElement("a");
        link.href = url;
        link.download = "converted-document.pdf";
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);

        closePdfModal();
    } catch (err) {
        pdfError.style.display = "block";
        pdfError.innerText = "Failed to convert text to PDF. Please try again.";
    } finally {
        convertButton.disabled = false;
        pdfLoader.style.display = "none";
    }
}



//rest


let currentAudio = null; // Track the currently playing audio
async function playTTS(text, messageDiv) {
    const ttsButton = messageDiv.querySelector('.tts-btn');
    if (!ttsButton) return;

    try {
        ttsButton.classList.toggle('active');
        const cleanText = text.replace(/<[^>]+>/g, '').replace(/&[^;]+;/g, '');
        const encodedText = encodeURIComponent(cleanText);
        const visualizer = messageDiv.querySelector('#visualizer');
        if (visualizer) visualizer.style.display = 'flex';
        if (currentAudio) {
            currentAudio.pause();
            currentAudio = null;
        }
        const response = await fetch(
            `https://ab-text-voice.abrahamdw882.workers.dev/api/tts?model=tts-english3&text=${encodedText}`
        );

        if (!response.ok) throw new Error('TTS request failed');
        
        const data = await response.json();
        const audioUrl = data.audio.dl_url;
        currentAudio = new Audio(audioUrl);
        currentAudio.play();
        currentAudio.onended = () => {
            ttsButton.classList.remove('active');
            if (visualizer) visualizer.style.display = 'none';
        };
        currentAudio.onerror = () => {
            ttsButton.classList.remove('active');
            if (visualizer) visualizer.style.display = 'none';
            alert('Error playing audio');
        };

    } catch (error) {
        console.error("TTS Error:", error);
        ttsButton.classList.remove('active');
        if (visualizer) visualizer.style.display = 'none';
        alert("Failed to generate speech");
    }
}

function stopTTS() {
    if (currentAudio) {
        currentAudio.pause();
        currentAudio = null;
    }
    document.querySelectorAll('#visualizer').forEach(vis => vis.style.display = 'none');
    document.querySelectorAll('.tts-btn.active').forEach(btn => btn.classList.remove('active'));
}




    let currentConversationId = null;
    const MAX_HISTORY = 10;

//EMMA
    function addInitialMessage() {
        const initialMessage = `
        <center>
            <div class="message ai">
                <div class="message-content">
                    <br> <br>
                    Hello! I'm BITMASTER AI. How can I help you today? 😊
                    <br><br>
                    <small style="color: var(--text-secondary)">
                        I can help with programming, research, and general knowledge.
                    </small>
                </div>
                
            </div>
            </center>
        `;
        document.getElementById('chatContainer').querySelector('.message-wrapper').innerHTML = initialMessage;
    }

    function toggleSidebar() {
    let sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('active');
    const menuToggle = document.querySelector('.menu-toggle');
    menuToggle.classList.remove('has-new-message');
}

    function toggleNewMessageIndicator(show) {
    const menuToggle = document.querySelector('.menu-toggle');
    if (show) {
        menuToggle.classList.add('has-new-message');
    } else {
        menuToggle.classList.remove('has-new-message');
    }
}

    function createNewConversation() {
    const timestamp = Date.now();
    const randomSuffix = Math.floor(Math.random() * 10000);
    currentConversationId = `${timestamp}-${randomSuffix}`;
    
    // Initialize with empty array if doesn't exist
    if (!chatHistory.has(currentConversationId)) {
        chatHistory.set(currentConversationId, []);
    }
    
    clearChatContainer();
    addInitialMessage();
    updateConversationList();
    document.getElementById('conversationList').style.display = 'block';
    toggleSidebar();
}

function updateConversationList() {
    const list = document.getElementById('conversationList');
    list.innerHTML = Array.from(chatHistory.entries()).map(([id, messages]) => {
        const lastMessage = messages[messages.length - 1];
        let contentPreview = 'New Conversation';
        let conversationDate = '';

        if (lastMessage) {
            if (typeof lastMessage.content === 'object') {
                contentPreview = lastMessage.content.text || 'Image Uploaded';
            } else if (Array.isArray(lastMessage.content)) {
                const textPart = lastMessage.content.find(part => part.text);
                contentPreview = textPart?.text || 'Image Uploaded';
            } else {
                contentPreview = lastMessage.content;
            }

            contentPreview = contentPreview.substring(0, 30).trim();
            if (contentPreview.length >= 30) contentPreview += '...';

            const timestamp = parseInt(id.split('-')[0]);
            conversationDate = new Date(timestamp).toLocaleDateString('en-GB', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric'
            });
        }

        const isActive = id === currentConversationId ? 'active-conversation' : '';
        return `
            <div class="conversation-item ${isActive}" onclick="loadConversation('${id}')">
                <div>
                    ${contentPreview || 'New Conversation'}
                    <small style="color: var(--text-secondary)">
                        ${conversationDate}
                    </small>
                </div>
                <button class="delete-btn" onclick="event.stopPropagation(); deleteConversation('${id}')">✕</button>
            </div>
        `;
    }).join('');
}
function loadConversation(conversationId) {
    currentConversationId = conversationId;
    const history = chatHistory.get(conversationId) || [];
    console.log('Loading conversation:', conversationId, history); 
    
    
    updateConversationList();
    clearChatContainer();

    // Filter out any empty messages that might have been created
    const cleanHistory = history.filter(msg => {
        if (msg.role === 'user') {
            return typeof msg.content === 'object' 
                ? (msg.content.text || msg.content.images)
                : msg.content.trim() !== '';
        }
        return true;
    });

    // Update history with cleaned version
    chatHistory.set(conversationId, cleanHistory);

    // Display messages
    
        // Display existing messages
        history.forEach(msg => {
            const message = createMessage(msg.content, msg.role);
            document.getElementById('chatContainer').querySelector('.message-wrapper').appendChild(message);
        });

    updateConversationList();
    toggleSidebar();
    scrollToBottom();
}


async function loadConversation(conversationId) {
            currentConversationId = conversationId;

            try {
                // Fetch messages from the database for this conversation
                const response = await fetch(`get_messages.php?conversationId=${conversationId}`);
                if (!response.ok) throw new Error('Failed to fetch messages');

                const messages = await response.json();

                // Update the chat history
                chatHistory.set(conversationId, messages);

                // Clear the chat container
                clearChatContainer();

                // Display all messages
                messages.forEach(msg => {
                    const message = createMessage(msg.content, msg.role);
                    document.getElementById('chatContainer').querySelector('.message-wrapper').appendChild(message);
                });

                // Update the conversation list
                updateConversationList();

                // Scroll to the bottom of the chat
                scrollToBottom();
            } catch (error) {
                console.error('Error loading conversation:', error);
                alert('Failed to load conversation');
            }
        }

    function clearChatContainer() {
        document.getElementById('chatContainer').querySelector('.message-wrapper').innerHTML = '';
    }

    let isGenerating = false;

    async function checkAccess() {
    try {
        const response = await fetch('check_payment_status.php');
        const data = await response.json();
        
        if (!data.has_access) {
            openPaymentModal();
            return false;
        }
        return true;
    } catch (error) {
        console.error('Access check failed:', error);
        return false;
    }
}
//BROWN 
async function sendMessage() {
    if (isGenerating) return;
    if (!await checkAccess()) return;

    

//    const usageCount = await getUsageCount();
    //if (usageCount >= 5) {
        //openPaymentModal();
      //  return;
    
    //}

    const userInput = document.getElementById('userInput');
    const message = userInput.value.trim();
    const imageFiles = Array.from(document.getElementById('imageUpload').files);


    if (!message && imageFiles.length === 0) return;

    if (!currentConversationId) {
        createNewConversation();
    }

    isGenerating = true;
    userInput.disabled = true;
    document.querySelector('.send-btn').style.color = '#3b82f6';

    try {
        const messageContent = { 
            text: message,
            images: [] 
        };
        // Process images first
        const imageParts = await Promise.all(imageFiles.map(async (file) => {
            const base64Data = await new Promise((resolve) => {
                const reader = new FileReader();
                reader.onloadend = () => resolve(reader.result.split(',')[1]);
                reader.readAsDataURL(file);
            });
            return {
                inlineData: {
                    mimeType: file.type,
                    data: base64Data
                }
            };
        }));

       

        // Create message parts

        
        const parts = [...imageParts];
        if (message) {
            parts.push({ text: message });
        }

        if (imageFiles.length > 0) {
    messageContent.images = await Promise.all(imageFiles.map(async (file) => {
        const base64Data = await new Promise((resolve) => {
            const reader = new FileReader();
            reader.onloadend = () => resolve(reader.result.split(',')[1]);
            reader.readAsDataURL(file);
        });
        return {
            name: file.name,
            type: file.type,
            size: file.size,
            data: base64Data // Store base64 data
        };
    }));
}

        
        // Save message with image metadata
        await saveMessageToDatabase(currentConversationId, 'user', JSON.stringify(messageContent));

        const history = chatHistory.get(currentConversationId);
        history.push({ role: 'user', content: parts });

        const newMessage = {
            role: 'user',
            content: messageContent // Store structured content instead of parts
        };
        history.push(newMessage);

        // Keep last 5 messages for context
        while (history.length > 5) {
            history.shift();
        }

        // Create and display user message with images
        const userMessage = createMessageWithContent(parts, 'user');
        document.querySelector('.message-wrapper').appendChild(userMessage);

        const loadingMessage = createLoadingIndicator();
        document.querySelector('.message-wrapper').appendChild(loadingMessage);
        scrollToBottom();

        // Clear inputs
        userInput.value = '';
        document.getElementById('imageUpload').value = '';
        document.getElementById('imagePreviews').innerHTML = '';

        // Generate AI response
        const response = await generateAnswer(history);
        let content = response.choices?.[0]?.message?.content || "I'm sorry, I couldn't process your request.";
        content = content.replace(/Mistral AI/gi, "BIT MASTER TEAM");
        const responseContent = response.choices?.[0]?.message?.content || "I'm sorry, I couldn't process your request.";
        const parsedContent = await marked.parse(responseContent);

        // Save and display AI response
        await saveMessageToDatabase(currentConversationId, 'assistant', parsedContent);
        history.push({ role: 'assistant', content: parsedContent });

        loadingMessage.remove();
        const aiMessage = createMessage(parsedContent, 'ai');
        document.querySelector('.message-wrapper').appendChild(aiMessage);
        
        toggleNewMessageIndicator(true);
        // Add copy buttons to code blocks
        aiMessage.querySelectorAll('pre, code').forEach(element => {
            const button = document.createElement('button');
            button.className = 'copy-btn';
            button.innerHTML = '📋';
            button.onclick = () => copyToClipboard(element);
            element.parentNode.insertBefore(button, element.nextSibling);
        });

        scrollToBottom();
        updateConversationList();

    } catch (error) {
    console.error('Error:', error);
    
    // Find the existing AI message container
    const aiMessage = document.querySelector('.message.ai:last-child');
    
    if (aiMessage) {
        // Update the existing message container
        aiMessage.innerHTML = `
            <div class="message-content">
                Sorry, there was an error processing your request. 
                <button class="regenerate-btn" onclick="retryLastMessage()">
                    Regenerate
                </button>
            </div>
        `;
        
        // Add code block handling if needed
        aiMessage.querySelectorAll('pre code').forEach(element => {
            const button = document.createElement('button');
            button.className = 'copy-btn';
            button.innerHTML = '📋';
            button.onclick = () => copyToClipboard(element);
            element.parentNode.insertBefore(button, element.nextSibling);
        });
    } else {
        // Fallback in case no message exists
        const errorMessage = createMessage("Sorry, there was an error processing your request. Please try again.", 'ai');
        const regenerateBtn = document.createElement('button');
        regenerateBtn.className = 'regenerate-btn';
        regenerateBtn.textContent = 'Regenerate';
        regenerateBtn.onclick = retryLastMessage;
        errorMessage.querySelector('.message-content').appendChild(regenerateBtn);
        document.querySelector('.message-wrapper').appendChild(errorMessage);
    }
    
    scrollToBottom();

// Add this function to handle retries
} finally {
        isGenerating = false;
        userInput.disabled = false;
        document.querySelector('.send-btn').style.color = '';
        userInput.focus();
    }
}
async function getUsageCount() {
    try {
        const response = await fetch('get_usage_count.php');
        const data = await response.json();
        return data.usage_count;
    } catch (error) {
        console.error('Error getting usage count:', error);
        return 0;
    }
}
    // Move this function outside of sendMessage
async function retryLastMessage() {
    const aiMessage = document.querySelector('.message.ai:last-child');
    if (!aiMessage) return;

    // Show loading state in existing container
    aiMessage.innerHTML = `
        <div class="message-content">
            <div class="typing-indicator">
                <div class="typing-dot"></div>
                <div class="typing-dot"></div>
                <div class="typing-dot"></div>
            </div>
        </div>
    `;

    try {
        const history = chatHistory.get(currentConversationId);
        const response = await generateAnswer(history);
      let content = response.choices?.[0]?.message?.content || "I'm sorry, I couldn't process your request.";

        // Replace "Mistral AI" with "BIT MASTER TEAM" in the AI's response
        content = content.replace(/Mistral AI/gi, "BIT MASTER TEAM"); 
        const parsedContent = await marked.parse(content);

        // Update the existing message container
        aiMessage.innerHTML = `<div class="message-content">${parsedContent}</div>`;
        
        // Update history and add copy buttons
        await saveMessageToDatabase(currentConversationId, 'assistant', parsedContent);
        aiMessage.querySelectorAll('pre code').forEach(element => {
            const button = document.createElement('button');
            button.className = 'copy-btn';
            button.innerHTML = '📋';
            button.onclick = () => copyToClipboard(element);
            element.parentNode.insertBefore(button, element.nextSibling);
        });

    } catch (error) {
        console.error('Retry error:', error);
        // Update existing container with error state
        aiMessage.innerHTML = `
            <div class="message-content">
                Error regenerating response. 
                <button class="regenerate-btn" onclick="retryLastMessage()">
                    Try Again
                </button>
            </div>
        `;
    }
    
    scrollToBottom();
}

// Helper function to create messages with images
function createMessageWithContent(parts, role) {
    const messageDiv = document.createElement('div');
    messageDiv.className = `message ${role}`;
    
    const contentDiv = document.createElement('div');
    contentDiv.className = 'message-content';

    parts.forEach(part => {
        if (part.text) {
            const textElement = document.createElement('div');
            textElement.textContent = part.text;
            contentDiv.appendChild(textElement);
        }
        if (part.inlineData) {
            const imgContainer = document.createElement('div');
            imgContainer.className = 'message-image-container';
            
            const img = document.createElement('img');
            img.src = `data:${part.inlineData.mimeType};base64,${part.inlineData.data}`;
            img.alt = 'Uploaded content';
            
            imgContainer.appendChild(img);
            contentDiv.appendChild(imgContainer);
        }
    });

    messageDiv.appendChild(contentDiv);
    return messageDiv;
}
function createMessage(content, type) {
    
    const messageDiv = document.createElement('div');
    messageDiv.className = `message ${type}`;

    let messageContent = '';

    // If content is a string, try to parse it as JSON
    if (typeof content === 'string') {
        try {
            content = JSON.parse(content); // Parse the string into an object
        } catch (e) {
            // If parsing fails, treat it as plain text
            console.warn("Content is not valid JSON:", content);
        }
    }

    // Handle different types of content
    if (typeof content === 'object' && content !== null) {
        // If content is an object (e.g., from JSON)
        if (content.text) {
            messageContent = content.text; // Use the text property
        }
        if (content.images && content.images.length > 0) {
            messageContent += `<div class="image-grid">${
                content.images.map(img => 
                    `<img src="data:${img.type};base64,${img.data}" 
                          alt="${img.name}" 
                          class="upload-preview"
                          style="max-width: 200px; margin-top: 8px;">`
                ).join('')
            }</div>`;
        }
    } else if (typeof content === 'string') {
        // If content is a plain string
        messageContent = content;
    }

    // Add fallback for empty content
    if (!messageContent.trim()) {
        messageContent = '<span style="opacity:0.5">[Message content unavailable]</span>';
    }

    // Parse markdown content if applicable
    if (type === 'ai' && typeof messageContent === 'string') {
        messageContent = marked.parse(messageContent);
    }

    messageContent = DOMPurify.sanitize(messageContent);
    messageDiv.innerHTML = `<div class="message-content">${messageContent}</div>`;


    
    // Inside the createMessage function, after adding the TTS button

    if (type === 'ai' && !messageDiv.querySelector('.initial-message')) {
    const ttsButton = document.createElement('button');
    ttsButton.className = 'tts-btn';
    ttsButton.innerHTML = '<i class="fas fa-volume-up"></i>';
    ttsButton.onclick = () => playTTS(messageContent, messageDiv); // Pass the messageDiv for the playing display
    messageDiv.appendChild(ttsButton);

    // Add playing display container
    const visualizer = document.createElement('div');
    visualizer.id = 'visualizer';
    visualizer.innerHTML = `
        <div class="bar"></div>
        <div class="bar"></div>
        <div class="bar"></div>
        <div class="bar"></div>
        <div class="bar"></div>
    `;
    visualizer.style.display = 'none'; // Hide by default
    messageDiv.appendChild(visualizer);
}
    // Add copy buttons to code blocks
    messageDiv.querySelectorAll('pre code').forEach((codeBlock) => {
        const copyButton = document.createElement('button');
        copyButton.className = 'copy-btn';
        copyButton.innerHTML = '📋';
        copyButton.onclick = () => copyToClipboard(codeBlock);
        codeBlock.parentNode.insertBefore(copyButton, codeBlock.nextSibling);
    });

    return messageDiv;
}
    function createLoadingIndicator() {
        const loadingDiv = document.createElement('div');
        loadingDiv.className = 'message ai';
        loadingDiv.innerHTML = `
            <div class="message-content">
                <div class="typing-indicator">
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                </div>
            </div>
        `;
        return loadingDiv;
    }


    function scrollToBottom() {
        const container = document.getElementById('chatContainer');
        container.scrollTop = container.scrollHeight;
    }
//ABRAHAM TECH
//this function is designed  to send a conversation history to the ai api and retrieve a response

 //api  (application programming interface) is a set of rules or protocol that allow different softwares to comunicate 
        //with each other () 
        async function generateAnswer(history) {
    const MISTRAL_API_KEY = "PB1YjvrlGDByR0ZME7ir4zNL69cw2JXS"; // Your Mistral API key
    const apiUrl = "https://api.mistral.ai/v1/chat/completions"; // Updated API endpoint

    try {
        const messages = history.map(msg => {
            let contentParts = [];

            if (Array.isArray(msg.content)) {
                contentParts = msg.content.map(part => {
                    if (part.text) {
                        return { type: "text", text: part.text };
                    } else if (part.inlineData) {
                        return {
                            type: "image_url",
                            image_url: {
                                url: `data:${part.inlineData.mimeType};base64,${part.inlineData.data}`
                            }
                        };
                    }
                    return null;
                }).filter(Boolean); 
            } else if (typeof msg.content === 'string') {
                contentParts = [{ type: "text", text: msg.content }];
            }

            return {
                role: msg.role,
                content: contentParts
            };
        });
        const response = await fetch(apiUrl, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Authorization": `Bearer ${MISTRAL_API_KEY}`
            },
            body: JSON.stringify({
                model: "pixtral-12b-2409", 
                messages: messages,
                max_tokens: 300
            })
        });

        if (!response.ok) {
            throw new Error(`API request failed with status ${response.status}`);
        }

        const data = await response.json();
        return data;
    } catch (error) {
        console.error("Error generating answer:", error);
        throw error; // Re-throw the error to handle it in the calling function
    }
}

function copyToClipboard(element) {
        const text = element.textContent;
        navigator.clipboard.writeText(text).then(() => {
            const btn = element.nextElementSibling;
            btn.textContent = 'Copied!';
            setTimeout(() => btn.textContent = 'Copy', 2000);
        });
    }
function scrollToBottom() {
        const container = document.getElementById('chatContainer');
        container.scrollTop = container.scrollHeight;
    }
 // OLIVER
 async function saveMessageToDatabase(conversationId, role, content) {
    try {
        const response = await fetch('save_message.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                conversationId: conversationId,
                role: role,
                content: content
            }),
        });

        if (!response.ok) {
            throw new Error('Failed to save message');
        }
    } catch (error) {
        console.error('Error saving message:', error);
    }
}


//RUBEN
    async function deleteConversation(conversationId) {
        if (!confirm('Are you sure you want to delete this conversation?')) return;

        try {
            const response = await fetch('delete_conversation.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ conversationId }),
            });

            if (!response.ok) throw new Error('Failed to delete conversation');
            
            chatHistory.delete(conversationId);
            
            if (currentConversationId === conversationId) {
                currentConversationId = null;
                clearChatContainer();
                addInitialMessage();
            }
            
            updateConversationList();
        } catch (error) {
            console.error('Error deleting conversation:', error);
            alert('Failed to delete conversation');
        }
    }

    document.getElementById('userInput').addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
    addInitialMessage();
    updateConversationList();
    toggleNewMessageIndicator(true);
    const firstConversationId = Array.from(chatHistory.keys())[0];
    if (firstConversationId) {
        loadConversation(firstConversationId);
    }

    toggleSidebar();
});

    const textarea = document.getElementById('userInput');
textarea.addEventListener('input', () => {
    textarea.style.height = 'auto';
});

textarea.addEventListener('keydown', (e) => {
    if (e.key === 'Backspace' || e.key === 'Delete') {
        if (textarea.value === '') {
            textarea.style.height = 'auto'; // Reset height when text is cleared
        }
    }
});

async function openSettingsModal() {
    try {
        const response = await fetch('get_settings.php');
        const settings = await response.json();
        
        document.getElementById('themeSelect').value = settings.theme || 'dark';
        document.querySelectorAll('.theme-preview').forEach(preview => {
            preview.classList.remove('active');
            if (preview.classList.contains(settings.theme)) {
                preview.classList.add('active');
            }
        });
        
        document.getElementById('settingsModal').style.display = 'flex';
    } catch (error) {
        console.error('Error loading settings:', error);
    }
}

function selectTheme(themeName) {
    document.getElementById('themeSelect').value = themeName;
    applyTheme(themeName);
    document.querySelectorAll('.theme-preview').forEach(preview => {
        preview.classList.remove('active');
        if (preview.classList.contains(themeName)) {
            preview.classList.add('active');
        }
    });
}

function applyTheme(themeName) {
    const theme = themes[themeName] || themes.dark;
    Object.entries(theme).forEach(([property, value]) => {
        document.documentElement.style.setProperty(property, value);
    });
}


async function saveSettings() {
    const newSettings = {
        theme: document.getElementById('themeSelect').value,
        font_size: document.getElementById('fontSize').value
    };

    try {
        const response = await fetch('save_settings.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(newSettings)
        });

        const data = await response.json();
        if (data.success) {
            applySettings(newSettings);
            closeSettingsModal();
        }
    } catch (error) {
        console.error('Error saving settings:', error);
        alert('Error saving settings. Check console for details.');
    }
}


function resetToDefaults() {
    selectTheme('dark');
    document.getElementById('themeSelect').value = 'dark';
    document.getElementById('fontSize').value = 16;
    applySettings({ theme: 'dark', font_size: 16 });
}

// Load theme when page starts
window.addEventListener('load', async () => {
    try {
        const response = await fetch('get_settings.php');
        const settings = await response.json();
        applyTheme(settings.theme || 'dark');
    } catch (error) {
        console.error('Error loading theme:', error);
    }
});

function closeSettingsModal() {
    document.getElementById('settingsModal').style.display = 'none';
}

function applySettings(settings) {
    // Apply theme
    applyTheme(settings.theme);
    
    // Apply font size
    document.documentElement.style.fontSize = `${settings.font_size}px`;
}

// Add this near the top of your script section
const themes = {
    dark: {
        '--primary-bg': '#0f172a',
        '--secondary-bg': '#1e293b',
        '--accent-blue': '#3b82f6',
        '--text-primary': '#f8fafc',
        '--text-secondary': '#94a3b8',
        '--border-color': '#334155',
        '--input-bg': '#1e293b',
        '--ai-message-bg': '#0f172a',
        '--ai-message-border': '#0f172a'
    },
    light: {
        '--primary-bg': '#ffffff',
        '--secondary-bg': '#f3f4f6',
        '--accent-blue': '#2563eb',
        '--text-primary': '#1f2937',
        '--text-secondary': '#6b7280',
        '--border-color': '#e5e7eb',
        '--input-bg': '#f3f4f6',
        '--ai-message-bg': '#ffffff',
        '--ai-message-border': '#e5e7eb'
    },
    blue: {
        '--primary-bg': '#0c4a6e',
        '--secondary-bg': '#075985',
        '--accent-blue': '#38bdf8',
        '--text-primary': '#e0f2fe',
        '--text-secondary': '#7dd3fc',
        '--border-color': '#0369a1',
        '--input-bg': '#075985',
        '--ai-message-bg': '#075985',
        '--ai-message-border': '#0369a1'
    }
};   // Graph Modal Functions (completely standalone)

    </script>


<script>
    function logout() {
        if (confirm('Are you sure you want to log out?')) {
            window.location.href = 'logout.php';
        }
    }
</script>
</body>
</html>