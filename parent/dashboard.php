<?php
require_once "../config/db.php";
require_once "../config/auth.php";
require_parent();

$parent_id = $_SESSION['parent_id'];

$sql = "SELECT s.*, 
       (SELECT COUNT(*) FROM results r WHERE r.student_id = s.id) AS attempts,
       (SELECT AVG(percentage) FROM results r2 WHERE r2.student_id = s.id) AS avg_percent
       FROM students s
       WHERE s.parent_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $parent_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <title>Parent Dashboard - EduMasters</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/theme.js"></script>
</head>
<body>
<div class="topbar">
    <div class="topbar-title">Parent Dashboard - <?= htmlspecialchars($_SESSION['parent_name']) ?></div>
    <button id="theme-toggle-btn" class="theme-toggle-btn">Switch to Dark</button>
</div>

<p>
    <a href="link_student.php">Link Student</a> |
    <a href="logout.php">Logout</a>
</p>

<div class="card">
    <h3>My Students</h3>
    <table>
        <tr><th>Name</th><th>Email</th><th>Total Attempts</th><th>Average %</th></tr>
        <?php while ($s = mysqli_fetch_assoc($res)): ?>
            <tr>
                <td><?= htmlspecialchars($s['name']) ?></td>
                <td><?= htmlspecialchars($s['email']) ?></td>
                <td><?= (int)$s['attempts'] ?></td>
                <td><?= $s['avg_percent'] !== null ? round($s['avg_percent'],2) : '-' ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
