<?php
require_once "../config/db.php";
require_once "../config/auth.php";
require_admin();

$message = "";

// add new client
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    if ($name) {
        $api_key = bin2hex(random_bytes(24)); // 48-char token
        $stmt = mysqli_prepare($conn, "INSERT INTO api_clients (name, api_key) VALUES (?,?)");
        mysqli_stmt_bind_param($stmt, "ss", $name, $api_key);
        if (mysqli_stmt_execute($stmt)) {
            $message = "API client created. Key: " . $api_key;
        } else {
            $message = "Error creating API client.";
        }
        mysqli_stmt_close($stmt);
    } else {
        $message = "Name required.";
    }
}

// toggle active
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    mysqli_query($conn, "UPDATE api_clients SET is_active = 1 - is_active WHERE id = $id");
}

$res = mysqli_query($conn, "SELECT * FROM api_clients ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <title>API Clients - EduMasters</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/theme.js"></script>
</head>
<body>
<div class="topbar">
    <div class="topbar-title">API Management</div>
    <button id="theme-toggle-btn" class="theme-toggle-btn">Switch to Dark</button>
</div>

<p><a href="dashboard.php">Back to Dashboard</a></p>

<div class="card">
    <p style="color:green;"><?= htmlspecialchars($message) ?></p>
    <h3>Create New API Client</h3>
    <form method="POST">
        <input type="text" name="name" placeholder="Client name (eg. Mobile App)" required>
        <button type="submit">Create</button>
    </form>
</div>

<div class="card">
    <h3>Existing API Clients</h3>
    <table>
        <tr><th>ID</th><th>Name</th><th>API Key</th><th>Status</th><th>Action</th></tr>
        <?php while ($row = mysqli_fetch_assoc($res)): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><code><?= htmlspecialchars($row['api_key']) ?></code></td>
                <td><?= $row['is_active'] ? 'Active' : 'Disabled' ?></td>
                <td>
                    <a href="?toggle=<?= $row['id'] ?>">
                        <?= $row['is_active'] ? 'Disable' : 'Enable' ?>
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
