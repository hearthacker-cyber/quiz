<?php
require_once "../config/db.php";
require_once "../config/auth.php";
require_student();

$qres = mysqli_query($conn, "SELECT id, title FROM quizzes ORDER BY title");
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <title>Leaderboard - EduMasters</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/theme.js"></script>
</head>
<body>
<div class="topbar">
    <div class="topbar-title">Leaderboard</div>
    <button id="theme-toggle-btn" class="theme-toggle-btn">Switch to Dark</button>
</div>

<p><a href="dashboard.php">Back</a></p>

<?php while ($quiz = mysqli_fetch_assoc($qres)): ?>
    <div class="card">
        <h3><?= htmlspecialchars($quiz['title']) ?></h3>
        <?php
        $qid = $quiz['id'];
        $lb = "
          SELECT s.name, MAX(r.percentage) AS best_percent
          FROM results r
          JOIN students s ON r.student_id = s.id
          WHERE r.quiz_id = ?
          GROUP BY r.student_id
          ORDER BY best_percent DESC
          LIMIT 10
        ";
        $stmt = mysqli_prepare($conn, $lb);
        mysqli_stmt_bind_param($stmt, "i", $qid);
        mysqli_stmt_execute($stmt);
        $lres = mysqli_stmt_get_result($stmt);
        ?>
        <table>
            <tr><th>Rank</th><th>Student</th><th>Best %</th></tr>
            <?php
            $rank = 1;
            while ($row = mysqli_fetch_assoc($lres)): ?>
                <tr>
                    <td><?= $rank++ ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= round($row['best_percent'],2) ?>%</td>
                </tr>
            <?php endwhile; ?>
            <?php if ($rank === 1): ?>
                <tr><td colspan="3">No attempts yet.</td></tr>
            <?php endif; ?>
        </table>
        <?php mysqli_stmt_close($stmt); ?>
    </div>
<?php endwhile; ?>

</body>
</html>
