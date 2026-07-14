<?php
include 'database.php';

$session_id = $_GET['session_id'];

$sql = "SELECT * FROM Messages WHERE session_id=$session_id ORDER BY sent_at ASC";
$result = mysqli_query($conn, $sql);

$messages = [];
while ($row = mysqli_fetch_assoc($result)) {
    $messages[] = $row;
}

echo json_encode($messages);
?>