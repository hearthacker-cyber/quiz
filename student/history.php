<?php
require_once "../config/db.php";
require_once "../config/auth.php";
require_student();

$student_id = $_SESSION['student_id'];
    
$sql = "SELECT q.title, r.score, r.total_questions, r.percentage, r.completed_at
        FROM results r
        JOIN quizzes q ON r.quiz_id = q.id
        WHERE r.student_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <title>My History - EduMasters</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/theme.js"></script>
</head>
<body>
<div class="topbar">
    <div class="topbar-title">My History</div>
    <button id="theme-toggle-btn" class="theme-toggle-btn">Switch to Dark</button>
</div>

<p><a href="dashboard.php">Back</a></p>
<div class="card">
<table>
<tr>
    <th>Quiz</th><th>Attempt</th><th>Score</th><th>%</th><th>Date</th>
</tr>
<?php while ($row = mysqli_fetch_assoc($res)): ?>
<tr>
    <td><?= htmlspecialchars($row['title']) ?></td>
    <td>#<?= (int)$row['attempt_no'] ?></td>
    <td><?= $row['score'] ?>/<?= $row['total_questions'] ?></td>
    <td><?= round($row['percentage'],2) ?>%</td>
    <td><?= $row['completed_at'] ?></td>
</tr>
<?php endwhile; ?>
</table>

</div>
</body>
</html>
