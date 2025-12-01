<?php
require_once "config/db.php";
session_start();

if (empty($_GET['result_id']) || empty($_SESSION['student_id'])) {
    die("Not allowed");
}

$result_id = (int)$_GET['result_id'];
$student_id = $_SESSION['student_id'];

$sql = "SELECT r.*, s.name AS student_name, q.title
        FROM results r
        JOIN students s ON r.student_id = s.id
        JOIN quizzes q ON r.quiz_id = q.id
        WHERE r.id = ? AND r.student_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $result_id, $student_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$row) {
    die("Invalid certificate");
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <title>Certificate - <?= htmlspecialchars($row['student_name']) ?></title>
    <style>
        body { text-align:center; font-family: Arial; }
        .cert {
            border: 5px double #333;
            padding: 40px;
            margin: 40px auto;
            width: 70%;
        }
        .title { font-size: 28px; font-weight: bold; margin-bottom: 20px; }
        .name { font-size: 24px; margin: 10px; }
        .quiz { font-size: 20px; margin: 10px; }
        .score { font-size: 18px; margin: 10px; }
    </style>
</head>
<body onload="window.print()">
<div class="cert">
    <div class="title">Certificate of Achievement</div>
    <p>This is to certify that</p>
    <div class="name"><?= htmlspecialchars($row['student_name']) ?></div>
    <p>has successfully completed the quiz</p>
    <div class="quiz">"<?= htmlspecialchars($row['title']) ?>"</div>
    <p>with a score of</p>
    <div class="score"><?= $row['score'] ?>/<?= $row['total_questions'] ?> (<?= round($row['percentage'],2) ?>%)</div>
    <p>Date: <?= date('Y-m-d', strtotime($row['completed_at'])) ?></p>
</div>
</body>
</html>
