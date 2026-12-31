<?php
$data = json_decode(file_get_contents("php://input"), true);
$userMessage = $data['message'];

$apiKey = "YOUR_OPENAI_API_KEY";

$prompt = "You are a dental assistant for Smile City Multispeciality Dental Clinic in Kolhapur. Answer: " . $userMessage;

$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, "https://api.openai.com/v1/chat/completions");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);

curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    "model" => "gpt-4o-mini",
    "messages" => [
        ["role" => "system", "content" => $prompt],
        ["role" => "user", "content" => $userMessage]
    ]
]));

curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer " . $apiKey
]);

$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);
echo json_encode([
    "reply" => $result['choices'][0]['message']['content']
]);
?>