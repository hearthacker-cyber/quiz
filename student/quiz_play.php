<?php
require_once "../config/db.php";
require_once "../config/auth.php";
require_student();

if (empty($_SESSION['quiz_id']) || empty($_SESSION['quiz_start_time'])) {
    header("Location: dashboard.php");
    exit;
}

$quiz_id = (int)$_SESSION['quiz_id'];

// Get quiz
$qsql = "SELECT * FROM quizzes WHERE id = ?";
$stmt = mysqli_prepare($conn, $qsql);
mysqli_stmt_bind_param($stmt, "i", $quiz_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$quiz = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$quiz) {
    header("Location: dashboard.php");
    exit;
}

$time_limit = (int)$quiz['time_limit'];

// Get questions
$q2 = "SELECT * FROM questions WHERE quiz_id = ?";
$stmt = mysqli_prepare($conn, $q2);
mysqli_stmt_bind_param($stmt, "i", $quiz_id);
mysqli_stmt_execute($stmt);
$res2 = mysqli_stmt_get_result($stmt);
$questions = [];
while ($row = mysqli_fetch_assoc($res2)) {
    $questions[] = $row;
}
mysqli_stmt_close($stmt);

if (!$questions) {
    echo "No questions.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <title>Quiz - <?= htmlspecialchars($quiz['title']) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/timer.js"></script>
    <script src="../assets/js/theme.js"></script>
</head>
<body onload="startTimer(<?= $time_limit * 60 ?>, document.querySelector('#time'), 'quizForm');">
<div class="topbar">
    <div class="topbar-title">Quiz: <?= htmlspecialchars($quiz['title']) ?></div>
    <button id="theme-toggle-btn" class="theme-toggle-btn">Switch to Dark</button>
</div>

<div class="card">
    <p>Time left: <span id="time"></span></p>

    <form id="quizForm" method="POST" action="quiz_submit.php">
        <?php foreach ($questions as $index => $q): ?>
            <div style="margin-bottom:20px;">
                <strong>Q<?= $index+1 ?>.</strong><br>

                <?php if ($q['question_type'] === 'image'): ?>
                    <?php if (!empty($q['question_image'])): ?>
                        <img src="../uploads/questions/<?= htmlspecialchars($q['question_image']) ?>" style="max-width:300px; display:block; margin:8px 0;">
                    <?php else: ?>
                        <em>(No question image)</em><br>
                    <?php endif; ?>

                    <label>
                        <input type="radio" name="ans[<?= $q['id'] ?>]" value="A">
                        <?php if (!empty($q['option_a_image'])): ?>
                            <img src="../uploads/questions/<?= htmlspecialchars($q['option_a_image']) ?>" style="max-width:150px;">
                        <?php else: ?>
                            Option A
                        <?php endif; ?>
                    </label><br>

                    <label>
                        <input type="radio" name="ans[<?= $q['id'] ?>]" value="B">
                        <?php if (!empty($q['option_b_image'])): ?>
                            <img src="../uploads/questions/<?= htmlspecialchars($q['option_b_image']) ?>" style="max-width:150px;">
                        <?php else: ?>
                            Option B
                        <?php endif; ?>
                    </label><br>

                    <label>
                        <input type="radio" name="ans[<?= $q['id'] ?>]" value="C">
                        <?php if (!empty($q['option_c_image'])): ?>
                            <img src="../uploads/questions/<?= htmlspecialchars($q['option_c_image']) ?>" style="max-width:150px;">
                        <?php else: ?>
                            Option C
                        <?php endif; ?>
                    </label><br>

                    <label>
                        <input type="radio" name="ans[<?= $q['id'] ?>]" value="D">
                        <?php if (!empty($q['option_d_image'])): ?>
                            <img src="../uploads/questions/<?= htmlspecialchars($q['option_d_image']) ?>" style="max-width:150px;">
                        <?php else: ?>
                            Option D
                        <?php endif; ?>
                    </label><br>

                <?php elseif ($q['question_type'] === 'text'): ?>
                    <?= nl2br(htmlspecialchars($q['question'])) ?><br><br>
                    <textarea name="ans_text[<?= $q['id'] ?>]" rows="2" cols="50" placeholder="Your answer"></textarea>

                <?php else: ?>
                    <?= nl2br(htmlspecialchars($q['question'])) ?><br>
                    <label><input type="radio" name="ans[<?= $q['id'] ?>]" value="A"> <?= htmlspecialchars($q['option_a']) ?></label><br>
                    <label><input type="radio" name="ans[<?= $q['id'] ?>]" value="B"> <?= htmlspecialchars($q['option_b']) ?></label><br>
                    <label><input type="radio" name="ans[<?= $q['id'] ?>]" value="C"> <?= htmlspecialchars($q['option_c']) ?></label><br>
                    <label><input type="radio" name="ans[<?= $q['id'] ?>]" value="D"> <?= htmlspecialchars($q['option_d']) ?></label><br>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <button type="submit">Submit Quiz</button>
    </form>
</div>
</body>
</html>
