<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'db_connect.php';

$results = [];
$search_term = '';
if (isset($_GET['q']) && !empty(trim($_GET['q']))) {
    $search_term = trim($_GET['q']);
    $like = "%" . $search_term . "%";

    $stmt = $conn->prepare("
        SELECT user_id, username, full_name, skills_offered, skills_wanted, communication_languages
        FROM users
        WHERE (username LIKE ? OR full_name LIKE ? OR skills_offered LIKE ? OR skills_wanted LIKE ?)
          AND user_id = ?
    ");
    $stmt->bind_param("ssssi", $like, $like, $like, $like, $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $results = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Search Users - Skill Swap</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f3f6fb; margin:0; padding:0; }
        .header { background:#2575fc; color:#fff; padding:18px; text-align:center; }
        .container { max-width:900px; margin:30px auto; padding:20px; }
        input[type=text] { width:70%; padding:10px; border-radius:8px; border:1px solid #ddd; }
        button { padding:10px 14px; background:#2575fc; color:#fff; border:none; border-radius:8px; cursor:pointer; }
        button:hover { background:#1a5fc4; }
        table { width:100%; border-collapse:collapse; margin-top:20px; }
        th, td { padding:12px; border-bottom:1px solid #ddd; text-align:left; }
        th { background:#f7f7f7; }
        tr:hover { background:#f1f1f1; }
        .no-results { margin-top:20px; color:#555; font-style:italic; }
        a.request-btn { background:#28a745; color:#fff; padding:6px 10px; border-radius:6px; text-decoration:none; }
        a.request-btn:hover { background:#218838; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Search Users</h1>
    </div>

    <div class="container">
        <form method="GET">
            <input type="text" name="q" placeholder="Search by username, full name, or skills..." value="<?php echo htmlspecialchars($search_term); ?>">
            <button type="submit">Search</button>
        </form>

        <?php if ($search_term): ?>
            <?php if (count($results) > 0): ?>
                <table>
                    <tr>
                        <th>Username</th>
                        <th>Full Name</th>
                        <th>Skills Offered</th>
                        <th>Skills Wanted</th>
                        <th>Languages</th>
                        <th>Action</th>
                    </tr>
                    <?php foreach ($results as $user): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($user['skills_offered']); ?></td>
                            <td><?php echo htmlspecialchars($user['skills_wanted']); ?></td>
                            <td><?php echo htmlspecialchars($user['communication_languages']); ?></td>
                            <td><a class="request-btn" href="viewrequests.php?uid=<?php echo $user['user_id']; ?>">Send Request</a></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <p class="no-results">No results found for "<?php echo htmlspecialchars($search_term); ?>"</p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>
