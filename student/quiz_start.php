<?php
require_once "../config/db.php";
require_once "../config/auth.php";
require_student();

$student_id = $_SESSION['student_id'];
$quiz_id = isset($_GET['quiz_id']) ? (int)$_GET['quiz_id'] : 0;

if (!$quiz_id) {
    header("Location: dashboard.php");
    exit;
}

$sql = "SELECT q.*, 
        (SELECT COUNT(*) FROM results r WHERE r.student_id = ? AND r.quiz_id = q.id) AS attempts_done,
        CASE 
          WHEN q.is_paid = 0 THEN 1
          WHEN EXISTS (SELECT 1 FROM student_quiz_access sqa WHERE sqa.student_id = ? AND sqa.quiz_id = q.id) THEN 1
          ELSE 0
        END AS has_access
        FROM quizzes q
        WHERE q.id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "iii", $student_id, $student_id, $quiz_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$quiz = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$quiz) {
    header("Location: dashboard.php");
    exit;
}

if ($quiz['attempts_done'] >= $quiz['max_attempts'] || (!$quiz['has_access'] && $quiz['is_paid'])) {
    header("Location: dashboard.php");
    exit;
}

$qsql = "SELECT * FROM questions WHERE quiz_id = ?";
$stmt = mysqli_prepare($conn, $qsql);
mysqli_stmt_bind_param($stmt, "i", $quiz_id);
mysqli_stmt_execute($stmt);
$qres = mysqli_stmt_get_result($stmt);
$questions = [];
while ($row = mysqli_fetch_assoc($qres)) {
    $questions[] = $row;
}
mysqli_stmt_close($stmt);

if (!$questions) {
    echo "No questions found.";
    exit;
}

$_SESSION['quiz_start_time'] = time();
$_SESSION['quiz_id'] = $quiz_id;
$_SESSION['quiz_started_at'] = date('Y-m-d H:i:s');
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <title>Start Quiz - <?= htmlspecialchars($quiz['title']) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/theme.js"></script>
</head>
<body>
<div class="topbar">
    <div class="topbar-title">Start Quiz</div>
    <button id="theme-toggle-btn" class="theme-toggle-btn">Switch to Dark</button>
</div>

<div class="card">
    <h2><?= htmlspecialchars($quiz['title']) ?></h2>
    <p>Time Limit: <?= (int)$quiz['time_limit'] ?> minutes</p>
    <p>Total Questions: <?= count($questions) ?></p>
    <a class="btn" href="quiz_play.php">Start Now</a>
    <a href="dashboard.php">Back</a>
</div>
</body>
</html>
