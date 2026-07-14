<?php
session_start();
include 'database.php';

header('Content-Type: application/json');

$session_id = $_POST['session_id'];
$message = mysqli_real_escape_string($conn, $_POST['message']);
$original = $_POST['message'];

// Save user message
$sql = "INSERT INTO Messages (session_id, sender, message_text) VALUES ('$session_id', 'user', '$message')";
mysqli_query($conn, $sql);
$message_id = mysqli_insert_id($conn);

// Save keywords
$stopwords = ['the','a','an','is','are','was','i','you','he','she','it','we','they','do','did','have','to','of','in','for','on','with','at','by','how','what','hi','hello'];
$words = str_word_count(strtolower($original), 1);
$keywords = array_filter($words, fn($w) => !in_array($w, $stopwords) && strlen($w) > 2);
$keywords = array_slice(array_unique($keywords), 0, 5);
foreach ($keywords as $kw) {
    $kw = mysqli_real_escape_string($conn, $kw);
    mysqli_query($conn, "INSERT INTO Keywords (message_id, keyword) VALUES ('$message_id', '$kw')");
}

// Detect topic
$text = strtolower($original);
$topic_name = 'General';
if (strpos($text, 'code') !== false || strpos($text, 'program') !== false || strpos($text, 'php') !== false || strpos($text, 'python') !== false || strpos($text, 'javascript') !== false || strpos($text, 'database') !== false || strpos($text, 'sql') !== false) $topic_name = 'Technology';
elseif (strpos($text, 'health') !== false || strpos($text, 'doctor') !== false || strpos($text, 'medicine') !== false || strpos($text, 'sick') !== false) $topic_name = 'Health';
elseif (strpos($text, 'study') !== false || strpos($text, 'learn') !== false || strpos($text, 'school') !== false || strpos($text, 'university') !== false || strpos($text, 'exam') !== false) $topic_name = 'Education';
elseif (strpos($text, 'weather') !== false || strpos($text, 'rain') !== false || strpos($text, 'sun') !== false || strpos($text, 'temperature') !== false) $topic_name = 'Weather';
elseif (strpos($text, 'food') !== false || strpos($text, 'eat') !== false || strpos($text, 'cook') !== false || strpos($text, 'recipe') !== false) $topic_name = 'Food';

$topic_check = mysqli_query($conn, "SELECT topic_id FROM Topics WHERE topic_name='$topic_name'");
if (mysqli_num_rows($topic_check) == 0) {
    mysqli_query($conn, "INSERT INTO Topics (topic_name) VALUES ('$topic_name')");
    $topic_id = mysqli_insert_id($conn);
} else {
    $topic_row = mysqli_fetch_assoc($topic_check);
    $topic_id = $topic_row['topic_id'];
}

// Detect sentiment
$positive = ['good','great','happy','love','thanks','awesome','nice','wonderful','best','excellent'];
$negative = ['bad','hate','awful','terrible','sad','worst','angry','wrong','horrible'];
$pos = 0; $neg = 0;
foreach ($positive as $w) if (strpos($text, $w) !== false) $pos++;
foreach ($negative as $w) if (strpos($text, $w) !== false) $neg++;
$sentiment = $pos > $neg ? 'Positive' : ($neg > $pos ? 'Negative' : 'Neutral');

// Detect intent
$intent = 'Statement';
if (strpos($original, '?') !== false || stripos($text, 'how') !== false || stripos($text, 'what') !== false || stripos($text, 'why') !== false || stripos($text, 'when') !== false || stripos($text, 'where') !== false) $intent = 'Question';
elseif (stripos($text, 'help') !== false || stripos($text, 'please') !== false) $intent = 'Request';
elseif (stripos($text, 'thanks') !== false || stripos($text, 'thank') !== false) $intent = 'Gratitude';
elseif (stripos($text, 'hello') !== false || stripos($text, 'hi') !== false) $intent = 'Greeting';

// Save AI Analysis
$summary = mysqli_real_escape_string($conn, "sentiment=$sentiment, intent=$intent, topic=$topic_name");
mysqli_query($conn, "INSERT INTO AIAnalysis (message_id, sentiment, intent, topic_id, summary) VALUES ('$message_id', '$sentiment', '$intent', '$topic_id', '$summary')");

// Call OpenRouter AI API
function getAIReply($message) {
    $api_key = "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";
    $url = "https://openrouter.ai/api/v1/chat/completions";

    $data = [
        "model" => "nvidia/nemotron-3-super-120b-a12b:free",
        "messages" => [
            [
                "role" => "system",
                "content" => "You are a helpful AI assistant in a chat system. Give short, clear and helpful answers in 2-3 sentences maximum."
            ],
            [
                "role" => "user",
                "content" => $message
            ]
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
    curl_close($ch);

    $result = json_decode($response, true);
    if (isset($result['choices'][0]['message']['content'])) {
        return trim($result['choices'][0]['message']['content']);
    }
    return "I understand your message. Let me help you with that!";
}

$ai_reply = getAIReply($original);
$ai_reply_escaped = mysqli_real_escape_string($conn, $ai_reply);

// Save AI reply
mysqli_query($conn, "INSERT INTO Messages (session_id, sender, message_text) VALUES ('$session_id', 'ai', '$ai_reply_escaped')");

// Update session ended_at
mysqli_query($conn, "UPDATE ChatSessions SET ended_at=NOW() WHERE session_id='$session_id'");

echo json_encode(['ai_reply' => $ai_reply]);
?>