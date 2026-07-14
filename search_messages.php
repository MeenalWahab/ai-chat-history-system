<?php
session_start();
include 'database.php';

header('Content-Type: application/json');

$user_id = $_SESSION['user_id'];
$query = mysqli_real_escape_string($conn, $_GET['q']);

$sql = "SELECT m.message_text, m.sent_at, cs.title, cs.session_id 
        FROM Messages m
        JOIN ChatSessions cs ON m.session_id = cs.session_id
        WHERE cs.user_id = $user_id 
        AND m.message_text LIKE '%$query%'
        ORDER BY m.sent_at DESC
        LIMIT 10";

$result = mysqli_query($conn, $sql);
$messages = [];
while ($row = mysqli_fetch_assoc($result)) {
    $messages[] = $row;
}
echo json_encode($messages);
?>