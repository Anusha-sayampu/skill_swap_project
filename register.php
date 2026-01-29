<?php
include("db_connect.php"); // Database connection

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $profession = trim($_POST['profession']);
    $age = $_POST['age'];
    $skills_offered = trim($_POST['skills_offered']);
    $skills_wanted = trim($_POST['skills_wanted']);
    $languages = trim($_POST['communication_languages']);

    $sql = "INSERT INTO users (username, full_name, email, password, profession, age, skills_offered, skills_wanted, communication_languages) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssissss", $username, $full_name, $email, $password, $profession, $age, $skills_offered, $skills_wanted, $languages);

    if ($stmt->execute()) {
        $message = "✅ Registration successful! <a href='login.php'>Login here</a>";
    } else {
        $message = "❌ Error: " . $stmt->error;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - Skill Swap</title>
  <style>
    body { background:#f0f2f5; font-family:Arial,sans-serif; }
    .container { max-width:500px; margin:50px auto; background:#fff; padding:30px; border-radius:15px; box-shadow:0 8px 20px rgba(0,0,0,0.2); }
    h2 { text-align:center; margin-bottom:20px; color:#2575fc; }
    input, select { width:100%; padding:12px; margin:8px 0; border:1px solid #ccc; border-radius:8px; }
    button { width:100%; padding:12px; background:#2575fc; color:#fff; font-size:16px; border:none; border-radius:8px; cursor:pointer; }
    button:hover { background:#1a5fc4; }
    .link { text-align:center; margin-top:10px; }
    .message { text-align:center; margin-top:15px; font-weight:bold; color:green; }
    .error { color:red; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Create Account</h2>
    <?php if (!empty($message)) { echo "<div class='message'>$message</div>"; } ?>
    <form method="POST">
      <input type="text" name="username" placeholder="Username" required>
      <input type="text" name="full_name" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="text" name="profession" placeholder="Profession">
      <input type="number" name="age" placeholder="Age">
      <input type="text" name="skills_offered" placeholder="Skills Offered">
      <input type="text" name="skills_wanted" placeholder="Skills Wanted">
      <input type="text" name="communication_languages" placeholder="Languages (English, Hindi...)">
      <button type="submit">Register</button>
    </form>
    <div class="link">
      Already have an account? <a href="login.php">Login</a>
    </div>
  </div>
</body>
</html>
