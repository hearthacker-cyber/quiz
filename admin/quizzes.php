<?php
require_once "../config/db.php";
require_once "../config/auth.php";
require_admin();

$message = "";

$cres = mysqli_query($conn, "SELECT id, name FROM categories ORDER BY name");
$categories = [];
while ($c = mysqli_fetch_assoc($cres)) {
    $categories[] = $c;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id = (int)$_POST['category_id'];
    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);
    $time_limit  = (int)$_POST['time_limit'];
    $price       = (float)$_POST['price'];
    $is_paid     = isset($_POST['is_paid']) ? 1 : 0;
    $max_attempts = (int)$_POST['max_attempts'];

    if ($category_id && $title && $time_limit > 0) {
        $stmt = mysqli_prepare($conn, "INSERT INTO quizzes (category_id, title, description, time_limit, price, is_paid, max_attempts) VALUES (?,?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, "issdiii", $category_id, $title, $description, $time_limit, $price, $is_paid, $max_attempts);
        if (mysqli_stmt_execute($stmt)) {
            $message = "Quiz added.";
        } else {
            $message = "Error adding quiz.";
        }
        mysqli_stmt_close($stmt);
    } else {
        $message = "Title, category and time required.";
    }
}

$qsql = "SELECT q.*, c.name AS category_name
         FROM quizzes q
         JOIN categories c ON q.category_id = c.id
         ORDER BY c.name, q.title";
$qres = mysqli_query($conn, $qsql);
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <title>Manage Quizzes - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/theme.js"></script>
</head>
<body>
<div class="topbar">
    <div class="topbar-title">Manage Quizzes</div>
    <button id="theme-toggle-btn" class="theme-toggle-btn">Switch to Dark</button>
</div>
<p><a href="dashboard.php">Back to Dashboard</a></p>

<div class="card">
    <p style="color:green;"><?= htmlspecialchars($message) ?></p>
    <h3>Add New Quiz</h3>
    <form method="POST">
        <label>Category:</label><br>
        <select name="category_id" required>
            <option value="">--Select--</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <input type="text" name="title" placeholder="Quiz Title" required><br><br>
        <textarea name="description" placeholder="Short Description"></textarea><br><br>
        <input type="number" name="time_limit" placeholder="Time (minutes)" value="10" required><br><br>
        <input type="number" step="0.01" name="price" placeholder="Price (for paid quiz)" value="0.00"><br><br>
        <label><input type="checkbox" name="is_paid"> Paid Quiz?</label><br><br>
        <input type="number" name="max_attempts" placeholder="Max Attempts" value="3"><br><br>

        <button type="submit">Create Quiz</button>
    </form>
</div>

<div class="card">
    <h3>Existing Quizzes</h3>
    <table>
        <tr>
            <th>ID</th><th>Category</th><th>Title</th><th>Time</th><th>Type</th><th>Max Attempts</th><th>Questions</th>
        </tr>
        <?php while ($q = mysqli_fetch_assoc($qres)): ?>
            <tr>
                <td><?= $q['id'] ?></td>
                <td><?= htmlspecialchars($q['category_name']) ?></td>
                <td><?= htmlspecialchars($q['title']) ?></td>
                <td><?= (int)$q['time_limit'] ?> mins</td>
                <td><?= $q['is_paid'] ? 'Paid' : 'Free' ?></td>
                <td><?= (int)$q['max_attempts'] ?></td>
                <td><a href="questions.php?quiz_id=<?= $q['id'] ?>">Manage Questions</a></td>
                <td>
    <a href="questions.php?quiz_id=<?= $q['id'] ?>">Questions</a> |
    <a href="quizzes_edit.php?id=<?= $q['id'] ?>">Edit</a>
</td>

            </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
