<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - Skill Swap</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f7f9fc; margin:0; }
    header { background:#2575fc; color:#fff; padding:15px; text-align:center; }
    nav { background:#1a5fc4; padding:12px; text-align:center; }
    nav a { 
      color:#fff; 
      text-decoration:none; 
      margin:8px 15px; 
      font-weight:bold; 
      display:inline-block; 
      transition:0.3s;
    }
    nav a:hover { 
      text-decoration:underline; 
      transform:scale(1.1); 
    }
    .container { padding:30px; text-align:center; }
    h2 { color:#333; }
    .icon { margin-right:6px; }
    .zoom-btn {
      padding:10px 15px; 
      background:#2575fc; 
      color:#fff; 
      border:none; 
      border-radius:8px; 
      cursor:pointer; 
      margin-top:15px;
    }
    .zoom-btn:hover { background:#1a5fc4; }
  </style>
</head>
<body>
<header>
  <h1>Welcome, <?php echo $_SESSION['full_name']; ?> 🎉</h1>
</header>
<nav>
  <a href="profile.php"><span class="icon">👤</span>My Profile</a>
  <a href="viewrequests.php"><span class="icon">📂</span>View Requests</a>
  <a href="notifications.php"><span class="icon">🔔</span>Notifications</a>
  <a href="swap_request.php"><span class="icon">🔄</span>Swap Request</a>
  <a href="reviews.php"><span class="icon">⭐</span>Reviews</a>
  <a href="messages.php"><span class="icon">💬</span>Messages</a>
  <a href="send_message.php"><span class="icon">✉️</span>Send Message</a>
  <a href="favorites.php"><span class="icon">❤️</span>Favorites</a>
  <a href="activity_log.php"><span class="icon">📜</span>Activity Log</a>
  <a href="search_users.php"><span class="icon">🔍</span>Search Users</a>
  <a href="logout.php"><span class="icon">🚪</span>Logout</a>
</nav>
<div class="container">
  <h2>📊 Dashboard</h2>
  <p>Manage your skills, connect with people, and swap skills effectively.</p>

  <!-- Zoom Meeting Button -->
  <div>
    <a href="https://zoom.us/j/1234567890" target="_blank">
      <button class="zoom-btn">Join Zoom Meeting</button>
    </a>
  </div>
</div>
</body>
</html>
