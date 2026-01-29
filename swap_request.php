<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
include 'db_connect.php';

$uid = (int)$_SESSION['user_id'];
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $partner_email = trim($_POST['partner_email']);
    $skill = trim($_POST['skill']);
    $message = trim($_POST['message']);

    // find receiver by email
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $partner_email);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows === 0) {
        $msg = "No user found with that email.";
    } else {
        $row = $res->fetch_assoc();
        $receiver_id = (int)$row['user_id'];

        // insert request
        $ins = $conn->prepare("INSERT INTO swap_requests (requester_id, receiver_id, skill, status) VALUES (?, ?, ?, 'Pending')");
        $ins->bind_param("iis", $uid, $receiver_id, $skill);
        if ($ins->execute()) {
            $msg = "Swap request sent!";
        } else {
            $msg = "Error sending request: " . $ins->error;
        }
        $ins->close();
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Request Skill Swap</title>
  <style>
    body{font-family:Arial;background:#f5f7fb;margin:0;padding:30px;}
    .card{max-width:560px;margin:20px auto;background:#fff;padding:20px;border-radius:12px;box-shadow:0 6px 18px rgba(0,0,0,0.08);}
    input, textarea{width:100%;padding:10px;border-radius:8px;border:1px solid #ddd;margin-top:8px}
    button{background:#28a745;color:#fff;border:none;padding:10px 14px;border-radius:8px;cursor:pointer}
    .msg{padding:10px;margin-bottom:12px;border-radius:8px;background:#eefde8;border:1px solid #c7f1cf;color:#1a6c2c}
  </style>
</head>
<body>
  <div class="card">
    <h2>Request a Skill Swap</h2>
    <?php if ($msg): ?><div class="msg"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
    <form method="POST">
      <label>Partner's Email</label>
      <input type="email" name="partner_email" placeholder="partner@example.com" required>
      <label>Skill you want</label>
      <input name="skill" placeholder="e.g. Guitar lessons" required>
      <label>Optional message</label>
      <textarea name="message" rows="4" placeholder="Message (optional)"></textarea>
      <div style="height:12px"></div>
      <button type="submit">Send Request</button>
    </form>
    <div style="margin-top:12px"><a href="viewrequests.php">View Requests</a> | <a href="dashboard.php">Back to Dashboard</a></div>
  </div>
</body>
</html>
