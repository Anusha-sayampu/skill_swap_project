<?php
session_start();
include 'db_connect.php';

$user_id = $_SESSION['user_id'];

$sql = "SELECT m.message_id, m.message_text, m.sent_at, u.username AS sender_name 
        FROM messages m
        JOIN users u ON m.sender_id = u.user_id
        WHERE m.receiver_id = ?
        ORDER BY m.sent_at ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    echo '<div class="message">';
    echo '<span class="sender">' . htmlspecialchars($row['sender_name']) . ':</span>';
    echo '<p>' . htmlspecialchars($row['message_text']) . '</p>';
    echo '<span class="time">' . $row['sent_at'] . '</span>';
    echo '</div>';
}
$stmt->close();
