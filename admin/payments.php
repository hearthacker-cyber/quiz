<?php
require_once "../config/db.php";
require_once "../config/auth.php";
require_admin();

// simple filters
$status = $_GET['status'] ?? '';
$provider = $_GET['provider'] ?? '';
$where = [];
$params = [];
$types  = '';

if ($status !== '') {
    $where[] = "p.payment_status = ?";
    $params[] = $status;
    $types   .= 's';
}
if ($provider !== '') {
    $where[] = "p.provider = ?";
    $params[] = $provider;
    $types   .= 's';
}

$sql = "SELECT p.*, s.name AS student_name, q.title AS quiz_title
        FROM payments p
        JOIN students s ON p.student_id = s.id
        LEFT JOIN quizzes q ON p.quiz_id = q.id";

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY p.created_at DESC";

$stmt = mysqli_prepare($conn, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <title>Payments - EduMasters</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/theme.js"></script>
</head>
<body>
<div class="topbar">
    <div class="topbar-title">Payments / Money Management</div>
    <button id="theme-toggle-btn" class="theme-toggle-btn">Switch to Dark</button>
</div>

<p>
    <a href="dashboard.php">Back to Dashboard</a>
</p>

<div class="card">
    <h3>Filter</h3>
    <form method="GET">
        Status:
        <select name="status">
            <option value="">All</option>
            <option value="completed" <?= $status==='completed'?'selected':'' ?>>Completed</option>
            <option value="pending"   <?= $status==='pending'?'selected':'' ?>>Pending</option>
            <option value="failed"    <?= $status==='failed'?'selected':'' ?>>Failed</option>
        </select>
        Provider:
        <select name="provider">
            <option value="">All</option>
            <option value="paypal" <?= $provider==='paypal'?'selected':'' ?>>PayPal</option>
        </select>
        <button type="submit">Apply</button>
    </form>
</div>

<div class="card">
    <h3>Transactions</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Date</th>
            <th>Student</th>
            <th>Quiz</th>
            <th>Amount</th>
            <th>Currency</th>
            <th>Status</th>
            <th>Provider</th>
            <th>Txn ID</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($res)): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['created_at'] ?></td>
                <td><?= htmlspecialchars($row['student_name']) ?></td>
                <td><?= htmlspecialchars($row['quiz_title'] ?? '-') ?></td>
                <td><?= number_format($row['amount'],2) ?></td>
                <td><?= htmlspecialchars($row['currency']) ?></td>
                <td><?= htmlspecialchars($row['payment_status']) ?></td>
                <td><?= htmlspecialchars($row['provider']) ?></td>
                <td><?= htmlspecialchars($row['transaction_id']) ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
