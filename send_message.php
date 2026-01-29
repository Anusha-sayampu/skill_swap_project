<?php
session_start();
include 'db_connect.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id']; // sender

// Handle message submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $receiver_id = $_POST['receiver_id'];
    $message_text = trim($_POST['message_text']);

    if (!empty($receiver_id) && !empty($message_text)) {
        $sql = "INSERT INTO messages (sender_id, receiver_id, message_text) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iis", $user_id, $receiver_id, $message_text);

        if ($stmt->execute()) {
            $success = "Message sent successfully!";
        } else {
            $error = "Error sending message.";
        }
    } else {
        $error = "Please select a user and type a message.";
    }
}

// Fetch all users except the current user
$userQuery = $conn->prepare("SELECT user_id, username FROM users WHERE user_id != ?");
$userQuery->bind_param("i", $user_id);
$userQuery->execute();
$users = $userQuery->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Send Message - Skill Swap</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f0f2f5; margin:0; }
    .header { background:#28a745; color:#fff; padding:20px; text-align:center; }
    .container { max-width:600px; margin:30px auto; background:#fff; padding:25px; border-radius:10px; box-shadow:0 6px 15px rgba(0,0,0,0.1); }
    h2 { margin-top:0; }
    select, textarea, button { width:100%; margin:10px 0; padding:12px; border-radius:8px; border:1px solid #ccc; font-size:14px; }
    button { background:#28a745; color:#fff; border:none; cursor:pointer; }
    button:hover { background:#218838; }
    .msg { text-align:center; font-weight:bold; margin-bottom:10px; }
    .success { color:green; }
    .error { color:red; }
  </style>
</head>
<body>
  <div class="header">
    <h2>Send a Message</h2>
  </div>
  <div class="container">
    <?php if (!empty($success)): ?>
      <p class="msg success"><?= $success ?></p>
    <?php elseif (!empty($error)): ?>
      <p class="msg error"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST">
      <label for="receiver">Select User:</label>
      <select name="receiver_id" required>
        <option value="">-- Choose User --</option>
        <?php while($row = $users->fetch_assoc()): ?>
          <option value="<?= $row['user_id'] ?>"><?= htmlspecialchars($row['username']) ?></option>
        <?php endwhile; ?>
      </select>

      <label for="message">Message:</label>
      <textarea name="message_text" rows="4" placeholder="Type your message..." required></textarea>

      <button type="submit">Send</button>
    </form>
  </div>
</body>
</html>
