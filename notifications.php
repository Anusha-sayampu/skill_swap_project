<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
include 'db_connect.php';

$uid = (int)$_SESSION['user_id'];

// fetch pending requests where receiver = user
$stmt = $conn->prepare("SELECT sr.request_id, ru.username AS requester_name, sr.skill, sr.created_at FROM swap_requests sr JOIN users ru ON ru.user_id=sr.requester_id WHERE sr.receiver_id=? AND sr.status='Pending' ORDER BY sr.created_at DESC");
$stmt->bind_param("i", $uid);
$stmt->execute();
$notes = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Notifications - Skill Swap</title>
  <style>
    body{font-family:Arial;background:#fbfcfe;padding:30px}
    .card{max-width:800px;margin:auto;background:#fff;padding:18px;border-radius:12px;box-shadow:0 8px 20px rgba(0,0,0,0.05)}
    .note{padding:12px;border-bottom:1px solid #eee}
    a{color:#2575fc}
  </style>
</head>
<body>
  <div class="card">
    <h2>Notifications</h2>
    <?php if (empty($notes)): ?>
      <p>No new notifications.</p>
    <?php else: ?>
      <?php foreach ($notes as $n): ?>
        <div class="note">
          <strong><?php echo htmlspecialchars($n['requester_name']); ?></strong> requested <em><?php echo htmlspecialchars($n['skill']); ?></em>
          <div style="color:#777;font-size:13px"><?php echo htmlspecialchars($n['created_at']); ?></div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
    <div style="margin-top:12px"><a href="viewrequests.php">View Requests</a> | <a href="dashboard.php">Dashboard</a></div>
  </div>
</body>
</html>
