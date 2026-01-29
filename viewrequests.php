<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
include 'db_connect.php';

$uid = (int)$_SESSION['user_id'];
$msg = '';

// Handle actions: accept/reject/cancel
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['request_id'])) {
    $action = $_POST['action'];
    $rid = (int)$_POST['request_id'];

    if ($action === 'accept') {
        $stmt = $conn->prepare("UPDATE swap_requests SET status='Accepted' WHERE request_id=? AND receiver_id=?");
        $stmt->bind_param("ii", $rid, $uid);
        $stmt->execute();
        $msg = "Request accepted.";
        $stmt->close();
    } elseif ($action === 'reject') {
        $stmt = $conn->prepare("UPDATE swap_requests SET status='Rejected' WHERE request_id=? AND receiver_id=?");
        $stmt->bind_param("ii", $rid, $uid);
        $stmt->execute();
        $msg = "Request rejected.";
        $stmt->close();
    } elseif ($action === 'cancel') {
        $stmt = $conn->prepare("UPDATE swap_requests SET status='Cancelled' WHERE request_id=? AND requester_id=?");
        $stmt->bind_param("ii", $rid, $uid);
        $stmt->execute();
        $msg = "Request cancelled.";
        $stmt->close();
    }
}

// fetch requests (both where user is requester or receiver)
$sql = "SELECT sr.request_id, sr.requester_id, sr.receiver_id, sr.skill, sr.status, sr.created_at,
        ru.username AS requester_username, rv.username AS receiver_username, ru.email AS requester_email, rv.email AS receiver_email
        FROM swap_requests sr
        JOIN users ru ON ru.user_id = sr.requester_id
        JOIN users rv ON rv.user_id = sr.receiver_id
        WHERE sr.requester_id = ? OR sr.receiver_id = ?
        ORDER BY sr.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $uid, $uid);
$stmt->execute();
$res = $stmt->get_result();
$requests = $res->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>View Swap Requests</title>
  <style>
    body{font-family:Arial;background:#f6f8fb;padding:30px;}
    .card{max-width:1100px;margin:10px auto;background:#fff;padding:18px;border-radius:10px;box-shadow:0 8px 20px rgba(0,0,0,0.06)}
    table{width:100%;border-collapse:collapse}
    th,td{padding:10px;border-bottom:1px solid #eee;text-align:left}
    th{background:#2575fc;color:#fff}
    .btn{padding:6px 10px;border-radius:6px;border:none;color:#fff;cursor:pointer}
    .accept{background:#28a745}
    .reject{background:#dc3545}
    .cancel{background:#6c757d}
    .msg{padding:10px;margin-bottom:12px;border-radius:6px;background:#eefbe9;border:1px solid #c6eccf;color:#13621f}
  </style>
</head>
<body>
  <div class="card">
    <h2>Swap Requests</h2>
    <?php if ($msg): ?><div class="msg"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
    <table>
      <thead>
        <tr>
          <th>Request ID</th>
          <th>Requester</th>
          <th>Receiver</th>
          <th>Skill</th>
          <th>Status</th>
          <th>Created At</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($requests)): ?>
        <tr><td colspan="7">No requests found.</td></tr>
      <?php else: ?>
        <?php foreach ($requests as $r): ?>
          <tr>
            <td><?php echo $r['request_id']; ?></td>
            <td><?php echo htmlspecialchars($r['requester_username']); ?></td>
            <td><?php echo htmlspecialchars($r['receiver_username']); ?></td>
            <td><?php echo htmlspecialchars($r['skill']); ?></td>
            <td><?php echo htmlspecialchars($r['status']); ?></td>
            <td><?php echo htmlspecialchars($r['created_at']); ?></td>
            <td>
              <?php if ($r['status'] === 'Pending'): ?>
                <?php if ($r['receiver_id'] == $uid): ?>
                  <form method="POST" style="display:inline">
                    <input type="hidden" name="request_id" value="<?php echo $r['request_id']; ?>">
                    <button class="btn accept" name="action" value="accept">Accept</button>
                  </form>
                  <form method="POST" style="display:inline">
                    <input type="hidden" name="request_id" value="<?php echo $r['request_id']; ?>">
                    <button class="btn reject" name="action" value="reject">Reject</button>
                  </form>
                <?php elseif ($r['requester_id'] == $uid): ?>
                  <form method="POST" style="display:inline">
                    <input type="hidden" name="request_id" value="<?php echo $r['request_id']; ?>">
                    <button class="btn cancel" name="action" value="cancel">Cancel</button>
                  </form>
                <?php else: ?>
                  —
                <?php endif; ?>
              <?php else: ?>
                —
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
      </tbody>
    </table>

    <div style="margin-top:12px"><a href="swap_request.php">Create new request</a> | <a href="dashboard.php">Dashboard</a></div>
  </div>
</body>
</html>
