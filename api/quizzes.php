<?php
require_once "../config/db.php";

// CORS basic (optional)
header("Content-Type: application/json");

$headers = getallheaders();
$auth = $headers['Authorization'] ?? $headers['authorization'] ?? '';

if (strpos($auth, 'Bearer ') === 0) {
    $token = substr($auth, 7);
} else {
    http_response_code(401);
    echo json_encode(['error' => 'Missing Bearer token']);
    exit;
}

// validate api key
$stmt = mysqli_prepare($conn, "SELECT id FROM api_clients WHERE api_key = ? AND is_active = 1");
mysqli_stmt_bind_param($stmt, "s", $token);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $client_id);
if (!mysqli_stmt_fetch($stmt)) {
    mysqli_stmt_close($stmt);
    http_response_code(403);
    echo json_encode(['error' => 'Invalid or inactive API key']);
    exit;
}
mysqli_stmt_close($stmt);

// fetch published quizzes (you can add a published flag later if needed)
$sql = "SELECT q.id, q.title, q.description, q.time_limit, q.price, q.is_paid, c.name AS category
        FROM quizzes q
        JOIN categories c ON q.category_id = c.id
        ORDER BY c.name, q.title";
$res = mysqli_query($conn, $sql);

$data = [];
while ($row = mysqli_fetch_assoc($res)) {
    $data[] = $row;
}

echo json_encode([
    'status' => 'ok',
    'quizzes' => $data
]);
