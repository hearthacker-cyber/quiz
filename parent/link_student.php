<?php
require_once "../config/db.php";
require_once "../config/auth.php";
require_parent();

$parent_id = $_SESSION['parent_id'];
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['student_email']);
    if ($email) {
        $stmt = mysqli_prepare($conn, "UPDATE students SET parent_id = ? WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "is", $parent_id, $email);
        if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
            $message = "Student linked successfully.";
        } else {
            $message = "Student not found or already linked.";
        }
        mysqli_stmt_close($stmt);
    }
}

$sql = "SELECT * FROM students WHERE parent_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $parent_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <title>Link Student - Parent</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/theme.js"></script>
</head>
<body>
<div class="topbar">
    <div class="topbar-title">Link Student</div>
    <button id="theme-toggle-btn" class="theme-toggle-btn">Switch to Dark</button>
</div>

<p><a href="dashboard.php">Back</a></p>
<div class="card">
    <p style="color:green;"><?= htmlspecialchars($message) ?></p>
    <form method="POST">
        <input type="email" name="student_email" placeholder="Student Email" required>
        <button type="submit">Link</button>
    </form>

    <h3>My Linked Students</h3>
    <table>
        <tr><th>Name</th><th>Email</th></tr>
        <?php while ($st = mysqli_fetch_assoc($res)): ?>
            <tr>
                <td><?= htmlspecialchars($st['name']) ?></td>
                <td><?= htmlspecialchars($st['email']) ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
