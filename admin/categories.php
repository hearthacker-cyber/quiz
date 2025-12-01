<?php
require_once "../config/db.php";
require_once "../config/auth.php";
require_admin();

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])) {
    $name = trim($_POST['name']);
    if ($name) {
        $stmt = mysqli_prepare($conn, "INSERT INTO categories (name) VALUES (?)");
        mysqli_stmt_bind_param($stmt, "s", $name);
        if (mysqli_stmt_execute($stmt)) {
            $message = "Category added.";
        } else {
            $message = "Error adding category.";
        }
        mysqli_stmt_close($stmt);
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = mysqli_prepare($conn, "DELETE FROM categories WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    $message = "Category deleted.";
}

$res = mysqli_query($conn, "SELECT * FROM categories ORDER BY name");
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <title>Manage Categories - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/theme.js"></script>
</head>
<body>
<div class="topbar">
    <div class="topbar-title">Manage Categories</div>
    <button id="theme-toggle-btn" class="theme-toggle-btn">Switch to Dark</button>
</div>
<p><a href="dashboard.php">Back to Dashboard</a></p>
<div class="card">
    <p style="color:green;"><?= htmlspecialchars($message) ?></p>
    <form method="POST">
        <input type="text" name="name" placeholder="New Category Name" required>
        <button type="submit">Add</button>
    </form>
</div>

<div class="card">
    <h3>Existing Categories</h3>
    <table>
        <tr><th>ID</th><th>Name</th><th>Action</th></tr>
        <?php while ($row = mysqli_fetch_assoc($res)): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete?')">Delete</a></td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
