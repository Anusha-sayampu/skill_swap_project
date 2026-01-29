<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
include 'db_connect.php';

$uid = (int)$_SESSION['user_id'];
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $recipient_email = trim($_POST['recipient_email']);
    $rating = (int)$_POST['rating'];
    $comment = trim($_POST['comment']);

    // find reviewee
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $recipient_email);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows === 0) {
        $msg = "No user with that email.";
    } else {
        $row = $res->fetch_assoc();
        $reviewee_id = (int)$row['user_id'];
        $ins = $conn->prepare("INSERT INTO reviews (reviewer_id, reviewee_id, rating, comment) VALUES (?, ?, ?, ?)");
        $ins->bind_param("iiis", $uid, $reviewee_id, $rating, $comment);
        if ($ins->execute()) {
            $msg = "Review submitted.";
        } else {
            $msg = "Error: " . $ins->error;
        }
        $ins->close();
    }
    $stmt->close();
}

// fetch reviews where current user is reviewee OR reviewer (for display)
$stmt = $conn->prepare("SELECT r.*, ru.username AS reviewer_name, rv.username AS reviewee_name FROM reviews r JOIN users ru ON ru.user_id=r.reviewer_id JOIN users rv ON rv.user_id=r.reviewee_id WHERE r.reviewer_id = ? OR r.reviewee_id = ? ORDER BY r.review_date DESC");
$stmt->bind_param("ii", $uid, $uid);
$stmt->execute();
$reviews = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Reviews - Skill Swap</title>
  <style>
    body{font-family:Arial;background:#f7fafc;padding:30px;}
    .card{max-width:900px;margin:auto;background:#fff;padding:18px;border-radius:12px;box-shadow:0 8px 20px rgba(0,0,0,0.06)}
    input, textarea, select{width:100%;padding:10px;border-radius:8px;border:1px solid #ddd;margin-top:8px}
    button{background:#2575fc;color:#fff;padding:10px;border:none;border-radius:8px;cursor:pointer}
    .msg{padding:10px;margin-bottom:12px;border-radius:6px;background:#eef3ff;border:1px solid #cfe0ff;color:#0b57d0}
    .review{padding:12px;border-bottom:1px solid #eee}
  </style>
</head>
<body>
  <div class="card">
    <h2>Leave a Review</h2>
    <?php if ($msg): ?><div class="msg"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
    <form method="POST">
      <label>Recipient Email</label>
      <input type="email" name="recipient_email" required>
      <label>Rating</label>
      <select name="rating" required>
        <option value="5">5 — Excellent</option>
        <option value="4">4 — Very Good</option>
        <option value="3">3 — Good</option>
        <option value="2">2 — Fair</option>
        <option value="1">1 — Poor</option>
      </select>
      <label>Comment</label>
      <textarea name="comment" rows="4" required></textarea>
      <div style="height:10px"></div>
      <button name="submit_review" type="submit">Submit Review</button>
    </form>

    <div style="height:20px"></div>
    <h3>Your Reviews (as reviewer or reviewee)</h3>
    <?php if (empty($reviews)): ?>
      <p>No reviews yet.</p>
    <?php else: ?>
      <?php foreach ($reviews as $rv): ?>
        <div class="review">
          <strong><?php echo htmlspecialchars($rv['reviewer_name']); ?></strong> → <strong><?php echo htmlspecialchars($rv['reviewee_name']); ?></strong>
          <div>Rating: <?php echo (int)$rv['rating']; ?> / 5</div>
          <div><?php echo nl2br(htmlspecialchars($rv['comment'])); ?></div>
          <div style="color:#777;font-size:13px"><?php echo htmlspecialchars($rv['review_date']); ?></div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>

    <div style="margin-top:12px"><a href="dashboard.php">Back to Dashboard</a></div>
  </div>
</body>
</html>
