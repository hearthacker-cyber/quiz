<?php
require_once "../config/db.php";
require_once "../config/auth.php";
require_student();

$student_id = $_SESSION['student_id'];

$sql = "SELECT q.*, c.name AS category_name,
       (SELECT COUNT(*) FROM results r WHERE r.student_id = ? AND r.quiz_id = q.id) AS attempts_done,
       CASE 
           WHEN q.is_paid = 0 THEN 1
           WHEN EXISTS (SELECT 1 FROM student_quiz_access sqa WHERE sqa.student_id = ? AND sqa.quiz_id = q.id) THEN 1
           ELSE 0
       END AS has_access
FROM quizzes q
JOIN categories c ON q.category_id = c.id
ORDER BY c.name, q.title";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $student_id, $student_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$quizzes = [];
while ($row = mysqli_fetch_assoc($result)) {
    $quizzes[] = $row;
}
mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard - EduMasters</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/theme.js"></script>
</head>
<body>
<div class="topbar">
    <div class="topbar-title">Student Dashboard - <?= htmlspecialchars($_SESSION['student_name']) ?></div>
    <button id="theme-toggle-btn" class="theme-toggle-btn">Switch to Dark</button>
</div>

<p>
    <a href="history.php">My History</a> |
    <a href="leaderboard.php">Leaderboard</a> |
    <a href="profile.php">Profile</a> |
    <a href="logout.php">Logout</a>
</p>

<div class="card">
    <h3>Available Quizzes</h3>
    <table>
        <tr>
            <th>Category</th>
            <th>Title</th>
            <th>Time (mins)</th>
            <th>Type</th>
            <th>Price</th>
            <th>Attempts</th>
            <th>Action</th>
        </tr>
        <?php foreach ($quizzes as $q): ?>
            <tr>
                <td><?= htmlspecialchars($q['category_name']) ?></td>
                <td><?= htmlspecialchars($q['title']) ?></td>
                <td><?= (int)$q['time_limit'] ?></td>
                <td><?= $q['is_paid'] ? 'Paid' : 'Free' ?></td>
                <td><?= $q['is_paid'] ? '₹'.number_format($q['price'],2) : '-' ?></td>
                <td><?= (int)$q['attempts_done'] ?>/<?= (int)$q['max_attempts'] ?></td>
                <td>
                    <?php if ($q['attempts_done'] >= $q['max_attempts']): ?>
                        Max attempts
                    <?php elseif (!$q['has_access'] && $q['is_paid']): ?>
                        <span>Locked</span><br>
                        <a href="buy_quiz.php?quiz_id=<?= $q['id'] ?>">Buy Now</a>
                    <?php else: ?>
                        <a href="quiz_start.php?quiz_id=<?= $q['id'] ?>">Start Quiz</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>
