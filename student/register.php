<?php
require_once "../config/db.php";
session_start();

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    if ($name && $email && $pass) {
        $hash = hash('sha256', $pass);
        $stmt = mysqli_prepare($conn, "INSERT INTO students (name, email, password) VALUES (?,?,?)");
        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hash);
        if (mysqli_stmt_execute($stmt)) {
            $message = "Registered successfully. You can login now.";
        } else {
            $message = "Error / Email already used.";
        }
        mysqli_stmt_close($stmt);
    } else {
        $message = "All fields required.";
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <title>Student Register - EduMasters</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/theme.js"></script>
</head>
<body>
<div class="topbar">
    <div class="topbar-title">Student Register</div>
    <button id="theme-toggle-btn" class="theme-toggle-btn">Switch to Dark</button>
</div>

<div class="card">
    <p style="color:red;"><?= htmlspecialchars($message) ?></p>
    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required><br><br>
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit">Register</button>
    </form>
    <br>
    <a href="login.php">Back to Login</a>
</div>
</body>
</html>
