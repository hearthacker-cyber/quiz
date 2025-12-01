<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function require_admin() {
    if (empty($_SESSION['admin_id'])) {
        header("Location: /edumasters/admin/login.php");
        exit;
    }
}

function require_student() {
    if (empty($_SESSION['student_id'])) {
        header("Location: /edumasters/student/login.php");
        exit;
    }
}

function require_parent() {
    if (empty($_SESSION['parent_id'])) {
        header("Location: /edumasters/parent/login.php");
        exit;
    }
}
?>
