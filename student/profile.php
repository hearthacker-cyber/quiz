<?php
require_once "../config/db.php";
require_once "../config/auth.php";
require_student();

$student_id = $_SESSION['student_id'];
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $pass = $_POST['password'];

    if ($name) {
        if ($pass) {
            $hash = hash('sha256', $pass);
            $stmt = mysqli_prepare($conn, "UPDATE students SET name = ?, password = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "ssi", $name, $hash, $student_id);
        } else {
            $stmt = mysqli_prepare($conn, "UPDATE students SET name = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "si", $name, $student_id);
        }
        if (mysqli_stmt_execute($stmt)) {
            $message = "Profile updated.";
            $_SESSION['student_name'] = $name;
        } else {
            $message = "Error updating.";
        }
        mysqli_stmt_close($stmt);
    }
}

$stmt = mysqli_prepare($conn, "SELECT name, email FROM students WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $name, $email);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <title>Profile - EduMasters</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/theme.js"></script>
</head>
<body>
<div class="topbar">
    <div class="topbar-title">My Profile</div>
    <button id="theme-toggle-btn" class="theme-toggle-btn">Switch to Dark</button>
</div>

<p><a href="dashboard.php">Back</a></p>
<div class="card">
    <p style="color:green;"><?= htmlspecialchars($message) ?></p>
    <form method="POST">
        <label>Name:</label><br>
        <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" required><br><br>
        <label>Email:</label><br>
        <input type="email" value="<?= htmlspecialchars($email) ?>" disabled><br><br>
        <label>New Password (leave blank to keep):</label><br>
        <input type="password" name="password"><br><br>
        <button type="submit">Save</button>
    </form>
</div>
</body>
</html>
