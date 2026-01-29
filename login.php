<?php
include 'db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($res);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['full_name'] = $user['full_name'];
        header("Location: dashboard.php");
        exit;
    } else {
        echo "<script>alert('Invalid Email or Password');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - Skill Swap</title>
  <style>
    body { background:linear-gradient(135deg,#ff512f,#dd2476); font-family:Arial,sans-serif; }
    .container { max-width:400px; margin:100px auto; background:#fff; padding:30px; border-radius:15px; box-shadow:0 8px 20px rgba(0,0,0,0.3); }
    h2 { text-align:center; margin-bottom:20px; color:#dd2476; }
    input { width:100%; padding:12px; margin:8px 0; border:1px solid #ccc; border-radius:8px; }
    button { width:100%; padding:12px; background:#dd2476; color:#fff; font-size:16px; border:none; border-radius:8px; cursor:pointer; }
    button:hover { background:#a71d5a; }
    .link { text-align:center; margin-top:15px; }
    .link a { color:#dd2476; text-decoration:none; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Login</h2>
    <form method="POST">
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
    <div class="link">
      Don’t have an account? <a href="register.php">Register</a>
    </div>
  </div>
</body>
</html>
