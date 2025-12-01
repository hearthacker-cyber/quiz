<?php
require_once "../config/db.php";
session_start();

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];
    $hash  = hash('sha256', $pass);

    $stmt = mysqli_prepare($conn, "SELECT id, name FROM students WHERE email = ? AND password = ?");
    mysqli_stmt_bind_param($stmt, "ss", $email, $hash);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $id, $name);
    if (mysqli_stmt_fetch($stmt)) {
        $_SESSION['student_id'] = $id;
        $_SESSION['student_name'] = $name;
        header("Location: dashboard.php");
        exit;
    } else {
        $message = "Invalid credentials.";
    }
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <title>Student Login - EduMasters</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/theme.js"></script>
</head>
<body>
<div class="topbar">
    <div class="topbar-title">Student Login</div>
    <button id="theme-toggle-btn" class="theme-toggle-btn">Switch to Dark</button>
</div>
<div class="card">
    <p style="color:red;"><?= htmlspecialchars($message) ?></p>
    <form method="POST">
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit">Login</button>
    </form>
    <br>
    <a href="register.php">Create Account</a>
</div>
</body>
</html>
