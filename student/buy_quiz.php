<?php
require_once "../config/db.php";
require_once "../config/auth.php";
require_student();

$student_id = $_SESSION['student_id'];
$quiz_id = isset($_GET['quiz_id']) ? (int)$_GET['quiz_id'] : 0;

if (!$quiz_id) {
    header("Location: dashboard.php");
    exit;
}

$sql = "SELECT q.*, c.name AS category_name
        FROM quizzes q
        JOIN categories c ON q.category_id = c.id
        WHERE q.id = ? AND q.is_paid = 1";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $quiz_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$quiz = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$quiz) {
    header("Location: dashboard.php");
    exit;
}

// already has access?
$hasAccess = false;
$chk = mysqli_prepare($conn, "SELECT 1 FROM student_quiz_access WHERE student_id = ? AND quiz_id = ?");
mysqli_stmt_bind_param($chk, "ii", $student_id, $quiz_id);
mysqli_stmt_execute($chk);
mysqli_stmt_store_result($chk);
if (mysqli_stmt_num_rows($chk) > 0) $hasAccess = true;
mysqli_stmt_close($chk);

if ($hasAccess) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <title>Buy Quiz - <?= htmlspecialchars($quiz['title']) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/theme.js"></script>
</head>
<body>
<div class="topbar">
    <div class="topbar-title">Buy Quiz</div>
    <button id="theme-toggle-btn" class="theme-toggle-btn">Switch to Dark</button>
</div>

<div class="card">
    <h2><?= htmlspecialchars($quiz['title']) ?></h2>
    <p>Category: <?= htmlspecialchars($quiz['category_name']) ?></p>
    <p>Price: ₹<?= number_format($quiz['price'], 2) ?></p>
    <p>Time Limit: <?= (int)$quiz['time_limit'] ?> mins</p>

    <h3>Pay with PayPal</h3>

    <!-- 🔴 PAYPAL PLACEHOLDER START -->
    <!--
        Later you can integrate PayPal here:

        1. Add PayPal JS SDK:
           <script src="https://www.paypal.com/sdk/js?client-id=YOUR_CLIENT_ID&currency=USD"></script>

        2. Render button into a div:
           <div id="paypal-button-container"></div>

        3. On approve, call buy_quiz_process.php with:
           quiz_id, amount, payment_status='completed', transaction_id etc.
    -->
    <!-- 🔴 PAYPAL PLACEHOLDER END -->

    <!-- Dev/Test button: simulates success -->
    <form method="POST" action="buy_quiz_process.php">
        <input type="hidden" name="quiz_id" value="<?= $quiz['id'] ?>">
        <input type="hidden" name="amount" value="<?= $quiz['price'] ?>">
        <input type="hidden" name="fake_txn" value="DEMO_TXN_<?= time() ?>">
        <button type="submit">Simulate PayPal Success (DEV)</button>
    </form>

    <br>
    <a href="dashboard.php">Cancel</a>
</div>
</body>
</html>
<!-- PayPal JS SDK -->
<script src="https://www.paypal.com/sdk/js?client-id=AZD9P2_fxrjf6wbAjnb4fFDHPmPs9P_lAX1Acu-9YfmnuB6qLfIZ1nRXVVI0V78VsZhVpdSwYLwoL64D&currency=USD"></script>

<div id="paypal-button-container"></div>

<script>
paypal.Buttons({
    createOrder: function(data, actions) {
        return actions.order.create({
            purchase_units: [{
                amount: {
                    value: "<?= number_format($quiz['price'],2,'.','') ?>"
                }
            }]
        });
    },
    onApprove: function(data, actions) {
        return actions.order.capture().then(function(details) {
            // Redirect to payment success processor
            window.location.href = "buy_quiz_process.php?quiz_id=<?= $quiz_id ?>&order_id=" 
                + data.orderID + "&status=completed";
        });
    }
}).render('#paypal-button-container');
</script>
