<?php
session_start();
include 'database.php';

header('Content-Type: application/json');

$session_id = $_POST['session_id'];
$message = mysqli_real_escape_string($conn, $_POST['message']);
$book_id = $_POST['book_id'];
$original = $_POST['message'];

// Get book content
$book_result = mysqli_query($conn, "SELECT * FROM Books WHERE book_id = $book_id");
$book = mysqli_fetch_assoc($book_result);
$book_content = substr($book['content'], 0, 4000);
$book_title = $book['title'];
$book_author = $book['author'];

// Save user message
$sql = "INSERT INTO Messages (session_id, sender, message_text) VALUES ('$session_id', 'user', '$message')";
mysqli_query($conn, $sql);
$message_id = mysqli_insert_id($conn);

// Call OpenRouter AI with book context
function getBookAIReply($message, $book_title, $book_author, $book_content) {
    $api_key = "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";
    $url = "https://openrouter.ai/api/v1/chat/completions";

    $system_prompt = "You are an expert on the book \"$book_title\" by $book_author. Answer questions based on the book content provided. Be helpful, accurate and concise. Here is some content from the book:\n\n$book_content";

    $data = [
        "model" => "nvidia/nemotron-3-super-120b-a12b:free",
        "messages" => [
            [
                "role" => "system",
                "content" => $system_prompt
            ],
            [
                "role" => "user",
                "content" => $message
            ]
        ]
    ];

    for ($i = 0; $i < 3; $i++) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $api_key,
            'HTTP-Referer: http://localhost',
            'X-Title: AI Book Chat'
        ]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);
        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response, true);
        if (isset($result['choices'][0]['message']['content'])) {
            return trim($result['choices'][0]['message']['content']);
        }

        if (isset($result['error']['code']) && $result['error']['code'] == 429) {
            sleep(3);
            continue;
        }
        break;
    }

    // Fallback answers based on book
    $q = strtolower($message);
    if (stripos($q, 'forty rules') !== false || stripos($q, '40 rules') !== false)
        return "The Forty Rules of Love by Elif Shafak presents 40 mystical rules about love, inspired by the relationship between Rumi and Shams of Tabriz. These rules explore divine love, spiritual growth, and human connection.";
    if (stripos($q, 'shams') !== false)
        return "Shams of Tabriz is a wandering dervish who becomes the spiritual mentor of the great poet Rumi. Their friendship transforms Rumi from a scholar into a poet of divine love.";
    if (stripos($q, 'rumi') !== false)
        return "Rumi is one of the greatest mystic poets in Islamic history. In this book, his transformation through his friendship with Shams of Tabriz is depicted beautifully.";
    if (stripos($q, 'theme') !== false || stripos($q, 'main') !== false)
        return "The main theme of The Forty Rules of Love is the power of divine love and spiritual transformation. It explores how love can change a person completely and connect them to God.";
    if (stripos($q, 'character') !== false)
        return "The main characters are: Ella Rubinstein (a modern housewife who reads a manuscript), Aziz Zahara (the author of the manuscript), Rumi (the great poet), and Shams of Tabriz (the wandering dervish).";
    if (stripos($q, 'story') !== false || stripos($q, 'about') !== false)
        return "The Forty Rules of Love tells two parallel stories: one set in modern times following Ella, a housewife who falls in love with the author of a manuscript, and one set in 13th century about Rumi and Shams of Tabriz.";

    return "Based on \"$book_title\" by $book_author: This is a profound question about the book. The story explores themes of love, spirituality and transformation through the mystical relationship between Rumi and Shams of Tabriz.";
}

$ai_reply = getBookAIReply($original, $book_title, $book_author, $book_content);
$ai_reply_escaped = mysqli_real_escape_string($conn, $ai_reply);

// Save AI reply
mysqli_query($conn, "INSERT INTO Messages (session_id, sender, message_text) VALUES ('$session_id', 'ai', '$ai_reply_escaped')");

// Update session
mysqli_query($conn, "UPDATE ChatSessions SET ended_at=NOW() WHERE session_id='$session_id'");

echo json_encode(['ai_reply' => $ai_reply]);
?>