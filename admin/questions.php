<?php
require_once "../config/db.php";
require_once "../config/auth.php";
require_admin();

$quiz_id = isset($_GET['quiz_id']) ? (int)$_GET['quiz_id'] : 0;
if (!$quiz_id) {
    header("Location: quizzes.php");
    exit;
}

// Get quiz title
$stmt = mysqli_prepare($conn, "SELECT title FROM quizzes WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $quiz_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $quiz_title);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

if (!$quiz_title) {
    header("Location: quizzes.php");
    exit;
}

$message = "";

/**
 * ADD / UPDATE QUESTION
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question_type = $_POST['question_type']; // mcq, text, image

    $question = trim($_POST['question'] ?? '');
    $a = trim($_POST['option_a'] ?? '');
    $b = trim($_POST['option_b'] ?? '');
    $c = trim($_POST['option_c'] ?? '');
    $d = trim($_POST['option_d'] ?? '');
    $correct = $_POST['correct_option'] ?? '';
    $correct_text = trim($_POST['correct_text'] ?? '');

    $uploadDir = "../uploads/questions/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $question_image = null;
    $oa_img = null; 
    $ob_img = null; 
    $oc_img = null; 
    $od_img = null;

    // small helper for image upload
    function em_upload_img($field, $dir) {
        if (!empty($_FILES[$field]['name'])) {
            $name = time() . "_" . preg_replace("/[^A-Za-z0-9\.\-_]/", "_", $_FILES[$field]['name']);
            $target = $dir . $name;
            if (move_uploaded_file($_FILES[$field]['tmp_name'], $target)) {
                return $name;
            }
        }
        return null;
    }

    if ($question_type === 'image') {
        $question_image = em_upload_img('question_image', $uploadDir);
        $oa_img = em_upload_img('option_a_image', $uploadDir);
        $ob_img = em_upload_img('option_b_image', $uploadDir);
        $oc_img = em_upload_img('option_c_image', $uploadDir);
        $od_img = em_upload_img('option_d_image', $uploadDir);
    }

    // validation + insert
    if ($question_type === 'mcq') {
        if (!$question || !$a || !$b || !$c || !$d || !in_array($correct, ['A','B','C','D'])) {
            $message = "MCQ: all text options + correct option required.";
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO questions
                (quiz_id, question_type, question, option_a, option_b, option_c, option_d, correct_option)
                VALUES (?,?,?,?,?,?,?,?)");
            mysqli_stmt_bind_param($stmt, "isssssss",
                $quiz_id, $question_type, $question, $a, $b, $c, $d, $correct
            );
            if (mysqli_stmt_execute($stmt)) {
                $message = "MCQ question added.";
            } else {
                $message = "Error adding MCQ question.";
            }
            mysqli_stmt_close($stmt);
        }
    } elseif ($question_type === 'text') {
        if (!$question || !$correct_text) {
            $message = "Text question: question + correct answer required.";
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO questions
                (quiz_id, question_type, question, correct_text)
                VALUES (?,?,?,?)");
            mysqli_stmt_bind_param($stmt, "isss",
                $quiz_id, $question_type, $question, $correct_text
            );
            if (mysqli_stmt_execute($stmt)) {
                $message = "Text question added.";
            } else {
                $message = "Error adding text question.";
            }
            mysqli_stmt_close($stmt);
        }
    } elseif ($question_type === 'image') {
        if (!$question_image || !$oa_img || !$ob_img || !$oc_img || !$od_img || !in_array($correct, ['A','B','C','D'])) {
            $message = "Image MCQ: upload all images + choose correct option.";
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO questions
                (quiz_id, question_type, question_image, option_a_image, option_b_image, option_c_image, option_d_image, correct_option)
                VALUES (?,?,?,?,?,?,?,?)");
            mysqli_stmt_bind_param($stmt, "isssssss",
                $quiz_id, $question_type, $question_image, $oa_img, $ob_img, $oc_img, $od_img, $correct
            );
            if (mysqli_stmt_execute($stmt)) {
                $message = "Image question added.";
            } else {
                $message = "Error adding image question.";
            }
            mysqli_stmt_close($stmt);
        }
    }
}

/**
 * DELETE QUESTION
 */
if (isset($_GET['delete'])) {
    $qid = (int)$_GET['delete'];
    $stmt = mysqli_prepare($conn, "DELETE FROM questions WHERE id = ? AND quiz_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $qid, $quiz_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    $message = "Question deleted.";
}

// fetch existing questions
$qres = mysqli_query($conn, "SELECT * FROM questions WHERE quiz_id = $quiz_id ORDER BY id");
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <title>Questions - <?= htmlspecialchars($quiz_title) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/theme.js"></script>
</head>
<body>
<div class="topbar">
    <div class="topbar-title">Questions - <?= htmlspecialchars($quiz_title) ?></div>
    <button id="theme-toggle-btn" class="theme-toggle-btn">Switch to Dark</button>
</div>

<p><a href="quizzes.php">Back to Quizzes</a></p>

<div class="card">
    <p style="color:green;"><?= htmlspecialchars($message) ?></p>
    <h3>Add Question</h3>

    <form method="POST" enctype="multipart/form-data">
        <label>Question Type:</label><br>
        <select name="question_type" id="question_type" required>
            <option value="mcq">MCQ (Text)</option>
            <option value="text">Text Answer</option>
            <option value="image">Image-based MCQ</option>
        </select><br><br>

        <div id="question-text-block">
            <textarea name="question" placeholder="Question text (for MCQ / Text)" rows="3" cols="50"></textarea><br><br>
        </div>

        <div id="question-image-block" style="display:none;">
            Question Image: <input type="file" name="question_image" accept="image/*"><br><br>
        </div>

        <!-- MCQ text options -->
        <div id="mcq-text-options">
            <input type="text" name="option_a" placeholder="Option A (text)"><br><br>
            <input type="text" name="option_b" placeholder="Option B (text)"><br><br>
            <input type="text" name="option_c" placeholder="Option C (text)"><br><br>
            <input type="text" name="option_d" placeholder="Option D (text)"><br><br>
        </div>

        <!-- MCQ image options -->
        <div id="mcq-image-options" style="display:none;">
            Option A Image: <input type="file" name="option_a_image" accept="image/*"><br><br>
            Option B Image: <input type="file" name="option_b_image" accept="image/*"><br><br>
            Option C Image: <input type="file" name="option_c_image" accept="image/*"><br><br>
            Option D Image: <input type="file" name="option_d_image" accept="image/*"><br><br>
        </div>

        <!-- Text answer key -->
        <div id="text-answer-block" style="display:none;">
            <label>Correct Text Answer (case-insensitive):</label><br>
            <input type="text" name="correct_text" placeholder="Correct answer text"><br><br>
        </div>

        <label>Correct Option (for MCQ / Image MCQ):</label><br>
        <select name="correct_option">
            <option value="">Select</option>
            <option value="A">A</option>
            <option value="B">B</option>
            <option value="C">C</option>
            <option value="D">D</option>
        </select><br><br>

        <button type="submit">Add Question</button>
    </form>
</div>

<div class="card">
    <h3>Existing Questions</h3>
    <table>
        <tr>
            <th>ID</th><th>Type</th><th>Question / Image</th><th>Correct</th><th>Action</th>
        </tr>
        <?php while ($q = mysqli_fetch_assoc($qres)): ?>
            <tr>
                <td><?= $q['id'] ?></td>
                <td><?= htmlspecialchars($q['question_type']) ?></td>
                <td>
                    <?php if ($q['question_type'] === 'image'): ?>
                        <?php if (!empty($q['question_image'])): ?>
                            <img src="../uploads/questions/<?= htmlspecialchars($q['question_image']) ?>" style="max-width:150px;">
                        <?php else: ?>
                            (No question image)
                        <?php endif; ?>
                    <?php else: ?>
                        <?= nl2br(htmlspecialchars($q['question'])) ?>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($q['question_type'] === 'text'): ?>
                        <?= htmlspecialchars($q['correct_text']) ?>
                    <?php else: ?>
                        <?= htmlspecialchars($q['correct_option']) ?>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="?quiz_id=<?= $quiz_id ?>&delete=<?= $q['id'] ?>" onclick="return confirm('Delete this question?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const typeSelect = document.getElementById('question_type');
    const qText = document.getElementById('question-text-block');
    const qImg  = document.getElementById('question-image-block');
    const mcqText = document.getElementById('mcq-text-options');
    const mcqImg  = document.getElementById('mcq-image-options');
    const textAns = document.getElementById('text-answer-block');

    function update() {
        const t = typeSelect.value;
        if (t === 'mcq') {
            qText.style.display = 'block';
            qImg.style.display = 'none';
            mcqText.style.display = 'block';
            mcqImg.style.display = 'none';
            textAns.style.display = 'none';
        } else if (t === 'text') {
            qText.style.display = 'block';
            qImg.style.display = 'none';
            mcqText.style.display = 'none';
            mcqImg.style.display = 'none';
            textAns.style.display = 'block';
        } else if (t === 'image') {
            qText.style.display = 'none';
            qImg.style.display = 'block';
            mcqText.style.display = 'none';
            mcqImg.style.display = 'block';
            textAns.style.display = 'none';
        }
    }

    typeSelect.addEventListener('change', update);
    update();
});
</script>

</body>
</html>
