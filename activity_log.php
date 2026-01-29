<?php
session_start();
require 'db_connect.php';
$user_id = $_SESSION['user_id'];
$res = $conn->query("SELECT * FROM activity_log WHERE user_id=$user_id ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Activity Log</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2>Your Activity</h2>
    <ul class="list-group">
        <?php while($a = $res->fetch_assoc()) { ?>
            <li class="list-group-item">
                <?php echo $a['action']; ?>
                <span class="text-muted float-end"><?php echo $a['created_at']; ?></span>
            </li>
        <?php } ?>
    </ul>
</div>
</body>
</html>
