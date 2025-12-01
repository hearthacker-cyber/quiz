<?php
require_once "../config/db.php";
require_once "../config/auth.php";
require_student();

$student_id = $_SESSION['student_id'];
$quiz_id = (int)($_GET['quiz_id'] ?? 0);
$order_id = $_GET['order_id'] ?? null;
$status = $_GET['status'] ?? 'failed';

if (!$quiz_id || !$order_id) {
    header("Location: dashboard.php");
    exit;
}

// Check price
$stmt = mysqli_prepare($conn, "SELECT price FROM quizzes WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $quiz_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $amount);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

// Save transaction
$stmt = mysqli_prepare($conn, "INSERT INTO payments 
        (student_id, quiz_id, amount, payment_status, transaction_id)
        VALUES (?,?,?,?,?)");
mysqli_stmt_bind_param($stmt, "iidss", 
    $student_id, $quiz_id, $amount, $status, $order_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

// If completed, grant access
if ($status === 'completed') {
    $stmt = mysqli_prepare($conn, 
        "INSERT IGNORE INTO student_quiz_access 
            (student_id, quiz_id, granted_by) 
         VALUES (?, ?, 'paypal')");
    mysqli_stmt_bind_param($stmt, "ii", $student_id, $quiz_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

// Redirect to dashboard
header("Location: dashboard.php?payment=".$status);
exit;
