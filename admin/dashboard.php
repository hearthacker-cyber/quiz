<?php
require_once "../config/db.php";
require_once "../config/auth.php";
require_admin();

$counts = [];
$tables = ['students','parents','categories','quizzes','results'];
foreach ($tables as $t) {
    $res = mysqli_query($conn, "SELECT COUNT(*) AS c FROM $t");
    $row = mysqli_fetch_assoc($res);
    $counts[$t] = $row['c'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - EduMasters</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/theme.js"></script>
</head>
<body>
<div class="topbar">
    <div class="topbar-title">Admin Dashboard - <?= htmlspecialchars($_SESSION['admin_username']) ?></div>
    <button id="theme-toggle-btn" class="theme-toggle-btn">Switch to Dark</button>
</div>
<p>
    <a href="categories.php">Manage Categories</a> |
    <a href="quizzes.php">Manage Quizzes</a> |
    <a href="payments.php">Payments</a> 
    <a href="api_clients.php">API Management</a> |
|

    <a href="logout.php">Logout</a>
</p>

<div class="card">
    <h3>Stats</h3>
    <ul>
        <li>Total Students: <?= $counts['students'] ?></li>
        <li>Total Parents: <?= $counts['parents'] ?></li>
        <li>Total Categories: <?= $counts['categories'] ?></li>
        <li>Total Quizzes: <?= $counts['quizzes'] ?></li>
        <li>Total Attempts: <?= $counts['results'] ?></li>
    </ul>
</div>
</body>
</html>
