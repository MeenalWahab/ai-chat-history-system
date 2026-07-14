<?php
$api_key = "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";
$url = "https://openrouter.ai/api/v1/chat/completions";

$data = [
    "model" => "nvidia/nemotron-3-super-120b-a12b:free",
    "messages" => [
        ["role" => "user", "content" => "Say hello in one sentence"]
    ]
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $api_key,
    'HTTP-Referer: http://localhost',
    'X-Title: AI Chat System'
]);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 15);
$response = curl_exec($ch);
$error = curl_error($ch);
curl_close($ch);

echo "<b>CURL Error:</b> " . ($error ? $error : "None") . "<br><br>";
echo "<b>Raw Response:</b><br>";
echo $response;
?>