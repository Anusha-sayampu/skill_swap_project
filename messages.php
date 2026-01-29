<?php
session_start();
include 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch inbox messages function
function fetchMessages($conn, $user_id) {
    $sql = "SELECT m.message_id, m.message_text, m.sent_at, u.username AS sender_name 
            FROM messages m
            JOIN users u ON m.sender_id = u.user_id
            WHERE m.receiver_id = ?
            ORDER BY m.sent_at ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $messages = [];
    while ($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }
    $stmt->close();
    return $messages;
}

// Handle new message submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['receiver_id']) && isset($_POST['message_text'])) {
    $receiver_id = (int)$_POST['receiver_id'];
    $message_text = $conn->real_escape_string($_POST['message_text']);

    $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message_text) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $user_id, $receiver_id, $message_text);
    $stmt->execute();
    $stmt->close();
    exit(); // for AJAX call
}

$messages = fetchMessages($conn, $user_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Inbox - Skill Swap</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f0f2f5; margin:0; }
    .header { background:#2575fc; color:#fff; padding:20px; text-align:center; }
    .container { max-width:800px; margin:30px auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 8px 20px rgba(0,0,0,0.1); }
    h2 { margin-top:0; }
    .message { border-bottom:1px solid #ddd; padding:10px 0; }
    .message:last-child { border-bottom:none; }
    .sender { font-weight:bold; color:#2575fc; }
    .time { color:#888; font-size:12px; }
    .chat-input { display:flex; margin-top:20px; }
    .chat-input input { flex:1; padding:10px; border-radius:6px; border:1px solid #ccc; }
    .chat-input button { padding:10px 15px; margin-left:8px; background:#2575fc; color:#fff; border:none; border-radius:6px; cursor:pointer; }
    .chat-input button:hover { background:#1a5fc4; }
  </style>
</head>
<body>
  <div class="header">
    <h2>Inbox / Chat</h2>
  </div>
  <div class="container">
    <div id="chat-box">
      <?php if (!empty($messages)): ?>
        <?php foreach($messages as $row): ?>
          <div class="message">
            <span class="sender"><?= htmlspecialchars($row['sender_name']) ?>:</span>
            <p><?= htmlspecialchars($row['message_text']) ?></p>
            <span class="time"><?= $row['sent_at'] ?></span>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p>No messages yet.</p>
      <?php endif; ?>
    </div>

    <!-- Chat input -->
    <div class="chat-input">
      <input type="text" id="receiver_id" placeholder="Receiver ID">
      <input type="text" id="message_text" placeholder="Type your message">
      <button onclick="sendMessage()">Send</button>
    </div>
  </div>

  <script>
    function sendMessage() {
      let receiver_id = document.getElementById('receiver_id').value;
      let message_text = document.getElementById('message_text').value;
      if (!receiver_id || !message_text) return alert('Enter receiver ID and message');

      let formData = new FormData();
      formData.append('receiver_id', receiver_id);
      formData.append('message_text', message_text);

      fetch('messages.php', {
        method: 'POST',
        body: formData
      }).then(() => {
        document.getElementById('message_text').value = '';
        loadMessages();
      });
    }

    function loadMessages() {
      fetch('messages_ajax.php')
        .then(response => response.text())
        .then(html => document.getElementById('chat-box').innerHTML = html);
    }

    // Auto-refresh chat every 3 seconds
    setInterval(loadMessages, 3000);
  </script>
</body>
</html>
