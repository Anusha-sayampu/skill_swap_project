<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'db_connect.php';

$user_id = $_SESSION['user_id'];

// Fetch favorites with user details
$sql = "SELECT u.full_name, u.email 
        FROM favorites f 
        JOIN users u ON f.favorite_user_id = u.user_id 
        WHERE f.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Favorites - Skill Swap</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f7f9fc; margin:0; padding:20px; }
    h2 { text-align:center; color:#2575fc; }
    table { width:80%; margin:20px auto; border-collapse:collapse; background:#fff; box-shadow:0 4px 10px rgba(0,0,0,0.1); }
    th, td { padding:12px 15px; text-align:left; border-bottom:1px solid #ddd; }
    th { background:#2575fc; color:#fff; }
    tr:hover { background:#f1f1f1; }
    .msg { text-align:center; margin-top:20px; font-size:18px; color:#555; }
  </style>
</head>
<body>
  <h2>❤️ Your Favorites</h2>
  <?php if ($result->num_rows > 0): ?>
  <table>
    <tr>
      <th>Full Name</th>
      <th>Email</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?php echo htmlspecialchars($row['full_name']); ?></td>
      <td><?php echo htmlspecialchars($row['email']); ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
  <?php else: ?>
    <p class="msg">You haven’t added any favorites yet.</p>
  <?php endif; ?>
</body>
</html>
