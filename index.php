<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <title>EduMasters</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/theme.js"></script>
</head>
<body>
<div class="topbar">
    <div class="topbar-title">EduMasters</div>
    <button id="theme-toggle-btn" class="theme-toggle-btn">Switch to Dark</button>
</div>

<div class="card">
    <h2>Welcome to EduMasters</h2>
    <p>Select your portal:</p>
    <p>
        <a class="btn" href="student/login.php">Student Login</a>
        <a class="btn" href="student/register.php">Student Register</a>
    </p>
    <p>
        <a class="btn" href="parent/login.php">Parent Login</a>
        <a class="btn" href="parent/register.php">Parent Register</a>
    </p>
    <p>
        <a class="btn" href="admin/login.php">Admin Login</a>
    </p>
</div>
</body>
</html>
