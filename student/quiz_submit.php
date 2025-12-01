<?php
require_once "../config/db.php";
require_once "../config/auth.php";
require_student();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['quiz_id'])) {
    header("Location: dashboard.php");
    exit;
}

$quiz_id = (int)$_SESSION['quiz_id'];
$student_id = $_SESSION['student_id'];

$answers_mcq  = isset($_POST['ans']) ? $_POST['ans'] : [];
$answers_text = isset($_POST['ans_text']) ? $_POST['ans_text'] : [];

// Fetch questions with type + correct keys
$qsql = "SELECT id, question_type, correct_option, correct_text FROM questions WHERE quiz_id = ?";
$stmt = mysqli_prepare($conn, $qsql);
mysqli_stmt_bind_param($stmt, "i", $quiz_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

$total_questions = 0;
$correct = 0;
$wrong = 0;

while ($row = mysqli_fetch_assoc($res)) {
    $total_questions++;
    $qid  = $row['id'];
    $type = $row['question_type'];

    if ($type === 'text') {
        $student_ans = trim($answers_text[$qid] ?? '');
        if ($student_ans === '') {
            $wrong++;
        } else {
            $correct_text = strtolower(trim($row['correct_text'] ?? ''));
            if ($correct_text !== '' && strtolower(trim($student_ans)) === $correct_text) {
                $correct++;
            } else {
                $wrong++;
            }
        }
    } else {
        // mcq + image-based mcq both use correct_option
        $correct_opt = $row['correct_option'];
        if (!empty($answers_mcq[$qid])) {
            if ($answers_mcq[$qid] === $correct_opt) {
                $correct++;
            } else {
                $wrong++;
            }
        } else {
            $wrong++;
        }
    }
}
mysqli_stmt_close($stmt);

$score = $correct;
$percentage = $total_questions > 0 ? ($score / $total_questions) * 100 : 0;

$started_at   = !empty($_SESSION['quiz_started_at']) ? $_SESSION['quiz_started_at'] : null;
$completed_at = date('Y-m-d H:i:s');
// get next attempt number for this student + quiz
$stmt = mysqli_prepare($conn, "SELECT COALESCE(MAX(attempt_no),0)+1 FROM results WHERE student_id=? AND quiz_id=?");
mysqli_stmt_bind_param($stmt, "ii", $student_id, $quiz_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $next_attempt);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

if (!$next_attempt) $next_attempt = 1;

$stmt = mysqli_prepare($conn, "INSERT INTO results 
    (student_id, quiz_id, attempt_no, score, total_questions, correct_answers, wrong_answers, percentage, started_at, completed_at)
    VALUES (?,?,?,?,?,?,?,?,?,?)");
mysqli_stmt_bind_param($stmt, "iiiiddssss",
    $student_id, $quiz_id, $next_attempt, $score, $total_questions, $correct, $wrong, $percentage, $started_at, $completed_at
);
mysqli_stmt_execute($stmt);
$result_id = mysqli_insert_id($conn);
mysqli_stmt_close($stmt);

mysqli_stmt_bind_param($stmt, "iiiiddsss",
    $student_id, $quiz_id, $score, $total_questions, $correct, $wrong, $percentage, $started_at, $completed_at
);
mysqli_stmt_execute($stmt);
$result_id = mysqli_insert_id($conn);
mysqli_stmt_close($stmt);

// cleanup
unset($_SESSION['quiz_id'], $_SESSION['quiz_started_at'], $_SESSION['quiz_start_time']);

header("Location: result.php?id=" . $result_id);
exit;
