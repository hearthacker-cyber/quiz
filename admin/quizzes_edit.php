<?php
require_once "../config/db.php";
require_once "../config/auth.php";
require_admin();

$quiz_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$quiz_id) {
    header("Location: quizzes.php");
    exit;
}

$message = "";

// fetch quiz
$stmt = mysqli_prepare($conn, "SELECT category_id, title, description, time_limit, price, is_paid, max_attempts FROM quizzes WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $quiz_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $category_id, $title, $description, $time_limit, $price, $is_paid, $max_attempts);
if (!mysqli_stmt_fetch($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: quizzes.php");
    exit;
}
mysqli_stmt_close($stmt);

// categories
$cres = mysqli_query($conn, "SELECT id, name FROM categories ORDER BY name");
$categories = [];
while ($c = mysqli_fetch_assoc($cres)) {
    $categories[] = $c;
}

// update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id = (int)$_POST['category_id'];
    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);
    $time_limit  = (int)$_POST['time_limit'];
    $price       = (float)$_POST['price'];
    $is_paid     = isset($_POST['is_paid']) ? 1 : 0;
    $max_attempts = (int)$_POST['max_attempts'];

    if ($category_id && $title && $time_limit > 0) {
        $stmt = mysqli_prepare($conn, "UPDATE quizzes
            SET category_id=?, title=?, description=?, time_limit=?, price=?, is_paid=?, max_attempts=?
            WHERE id=?");
        mysqli_stmt_bind_param($stmt, "issdiiii",
            $category_id, $title, $description, $time_limit, $price, $is_paid, $max_attempts, $quiz_id
        );
        if (mysqli_stmt_execute($stmt)) {
            $message = "Quiz updated.";
        } else {
            $message = "Error updating quiz.";
        }
        mysqli_stmt_close($stmt);
    } else {
        $message = "Category, title and time required.";
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <title>Edit Quiz - EduMasters</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/theme.js"></script>
</head>
<body>
<div class="topbar">
    <div class="topbar-title">Edit Quiz</div>
    <button id="theme-toggle-btn" class="theme-toggle-btn">Switch to Dark</button>
</div>

<p><a href="quizzes.php">Back to Quizzes</a></p>

<div class="card">
    <p style="color:green;"><?= htmlspecialchars($message) ?></p>
    <form method="POST">
        <label>Category:</label><br>
        <select name="category_id" required>
            <option value="">--Select--</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $c['id']==$category_id?'selected':'' ?>>
                    <?= htmlspecialchars($c['name']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Title:</label><br>
        <input type="text" name="title" value="<?= htmlspecialchars($title) ?>" required><br><br>

        <label>Description:</label><br>
        <textarea name="description"><?= htmlspecialchars($description) ?></textarea><br><br>

        <label>Time (minutes):</label><br>
        <input type="number" name="time_limit" value="<?= (int)$time_limit ?>" required><br><br>

        <label>Price (USD):</label><br>
        <input type="number" step="0.01" name="price" value="<?= number_format($price,2,'.','') ?>"><br><br>

        <label><input type="checkbox" name="is_paid" <?= $is_paid?'checked':'' ?>> Paid Quiz?</label><br><br>

        <label>Max Attempts:</label><br>
        <input type="number" name="max_attempts" value="<?= (int)$max_attempts ?>"><br><br>

        <button type="submit">Save</button>
    </form>
</div>
</body>
</html>
 