<?php
require_once "../config/db.php";
require_once "../config/auth.php";
require_student();

$result_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$student_id = $_SESSION['student_id'];

$sql = "SELECT r.*, q.title 
        FROM results r
        JOIN quizzes q ON r.quiz_id = q.id
        WHERE r.id = ? AND r.student_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $result_id, $student_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$result = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$result) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <title>Result - <?= htmlspecialchars($result['title']) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/theme.js"></script>
</head>
<body>
<div class="topbar">
    <div class="topbar-title">Result</div>
    <button id="theme-toggle-btn" class="theme-toggle-btn">Switch to Dark</button>
</div>

<div class="card">
    <h2><?= htmlspecialchars($result['title']) ?></h2>
    <p>Score: <?= $result['score'] ?>/<?= $result['total_questions'] ?></p>
    <p>Correct: <?= $result['correct_answers'] ?> | Wrong: <?= $result['wrong_answers'] ?></p>
    <p>Percentage: <?= round($result['percentage'], 2) ?>%</p>
    <p>Started: <?= $result['started_at'] ?> | Completed: <?= $result['completed_at'] ?></p>
    <p>
        <a class="btn" href="../certificate.php?result_id=<?= $result['id'] ?>">Download Certificate</a>
        <a href="dashboard.php">Back to Dashboard</a>
    </p>
</div>
</body>
</html>
