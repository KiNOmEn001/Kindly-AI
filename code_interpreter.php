<?php
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$prompt = $data['prompt'];
$conversationId = $data['conversationId'];

// Call Mistral API with special instructions for code interpretation
$response = file_get_contents('https://api.mistral.ai/v1/chat/completions', false, stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/json\r\nAuthorization: Bearer PB1YjvrlGDByR0ZME7ir4zNL69cw2JXS\r\n",
        'content' => json_encode([
            'model' => 'pixtral-12b-2409',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => "You are a Python code interpreter. When asked to analyze data:
1. First explain what analysis you'll perform
2. Provide the Python code that would solve the problem
3. Explain the code clearly
4. Provide the expected output

Format code blocks with ```python and ```"
                ],
                [
                    'role' => 'user',
                    'content' => $prompt
                ]
            ],
            'temperature' => 0.3 // Lower temperature for more precise code
        ])
    ]
]));

echo $response;