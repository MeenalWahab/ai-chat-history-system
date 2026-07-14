<?php
session_start();
include 'database.php';

$user_id = $_SESSION['user_id'];
$title = mysqli_real_escape_string($conn, $_POST['title']);

$sql = "INSERT INTO ChatSessions (user_id, title) VALUES ('$user_id', '$title')";
mysqli_query($conn, $sql);

$session_id = mysqli_insert_id($conn);

header('Content-Type: application/json');
echo json_encode(['session_id' => $session_id]);
?>