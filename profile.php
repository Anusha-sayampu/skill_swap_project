<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'db_connect.php';

$uid = (int)$_SESSION['user_id'];
$message = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $username = $conn->real_escape_string($_POST['username']);
    $profession = $conn->real_escape_string($_POST['profession']);
    $age = (int)$_POST['age'];
    $skills_offered = $conn->real_escape_string($_POST['skills_offered']);
    $skills_wanted = $conn->real_escape_string($_POST['skills_wanted']);
    $languages = $conn->real_escape_string($_POST['communication_languages']);

    $stmt = $conn->prepare("UPDATE users SET username=?, profession=?, age=?, skills_offered=?, skills_wanted=?, communication_languages=? WHERE user_id=?");
    $stmt->bind_param("ssisssi", $username, $profession, $age, $skills_offered, $skills_wanted, $languages, $uid);
    if ($stmt->execute()) {
        $message = "Profile updated successfully.";
        $_SESSION['username'] = $username;
    } else {
        $message = "Update failed: " . $stmt->error;
    }
    $stmt->close();
}

// Fetch profile
$stmt = $conn->prepare("SELECT username, email, profession, age, skills_offered, skills_wanted, communication_languages FROM users WHERE user_id=?");
$stmt->bind_param("i", $uid);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Profile - Skill Swap</title>
  <style>
    body{font-family:Arial;background:#f3f6fb;margin:0;padding:0;}
    .header{background:linear-gradient(90deg,#6a11cb,#2575fc);color:#fff;padding:18px;text-align:center;}
    .container{max-width:900px;margin:30px auto;padding:20px;}
    .card{background:#fff;border-radius:12px;padding:20px;box-shadow:0 6px 20px rgba(0,0,0,0.08);}
    .grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
    label{font-weight:600;color:#333}
    input, textarea{width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;margin-top:6px}
    button{background:#2575fc;color:#fff;padding:10px 14px;border:none;border-radius:8px;cursor:pointer}
    .msg{margin:10px 0;padding:8px;background:#e6ffed;border:1px solid #bde6c9;color:#1f8a3e;border-radius:6px}
    .profile-line{margin:8px 0;padding:10px;background:#f7f9fc;border-radius:8px}
  </style>
</head>
<body>
  <div class="header">
    <h1><?php echo htmlspecialchars($user['username'] ?? $_SESSION['username']); ?>'s Profile</h1>
  </div>

  <div class="container">
    <?php if ($message): ?><div class="msg"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
    <div class="card">
      <h3>View Info</h3>
      <div class="profile-line"><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></div>
      <div class="profile-line"><strong>Profession:</strong> <?php echo htmlspecialchars($user['profession']); ?></div>
      <div class="profile-line"><strong>Age:</strong> <?php echo htmlspecialchars($user['age']); ?></div>
      <div class="profile-line"><strong>Skills Offered:</strong> <?php echo htmlspecialchars($user['skills_offered']); ?></div>
      <div class="profile-line"><strong>Skills Wanted:</strong> <?php echo htmlspecialchars($user['skills_wanted']); ?></div>
      <div class="profile-line"><strong>Languages:</strong> <?php echo htmlspecialchars($user['communication_languages']); ?></div>
    </div>
    <a href="add_favorite.php?id=<?php echo $uid; ?>" 
   style="display:inline-block; margin-top:15px; padding:10px 15px; background:#2575fc; color:#fff; text-decoration:none; border-radius:6px;">
   ❤️ Add to Favorites
</a>


    <div style="height:20px"></div>

    <div class="card">
      <h3>Edit Profile</h3>
      <form method="POST">
        <div class="grid">
          <div>
            <label>Username</label>
            <input name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
          </div>
          <div>
            <label>Profession</label>
            <input name="profession" value="<?php echo htmlspecialchars($user['profession']); ?>">
          </div>
          <div>
            <label>Age</label>
            <input name="age" type="number" value="<?php echo htmlspecialchars($user['age']); ?>">
          </div>
          <div>
            <label>Languages</label>
            <input name="communication_languages" value="<?php echo htmlspecialchars($user['communication_languages']); ?>">
          </div>
        </div>

        <div style="height:12px"></div>

        <label>Skills Offered</label>
        <input name="skills_offered" value="<?php echo htmlspecialchars($user['skills_offered']); ?>">

        <label>Skills Wanted</label>
        <input name="skills_wanted" value="<?php echo htmlspecialchars($user['skills_wanted']); ?>">

        <div style="height:10px"></div>
        <button type="submit" name="update_profile">Save Changes</button>
      </form>
    </div>
  </div>
</body>
</html>
