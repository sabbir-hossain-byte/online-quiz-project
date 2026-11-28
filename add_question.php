<?php
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

$quiz_id = isset($_GET['quiz_id']) ? (int)$_GET['quiz_id'] : 0;
$quiz = $conn->query("SELECT * FROM quizzes WHERE id = $quiz_id")->fetch_assoc();

if (!$quiz) {
    die("কুইজ পাওয়া যায়নি!");
}

// প্রশ্ন যোগ করার কোড
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_question'])) {
    $q_text = trim($_POST['question_text']);
    $opt_a = trim($_POST['option_a']);
    $opt_b = trim($_POST['option_b']);
    $opt_c = trim($_POST['option_c']);
    $opt_d = trim($_POST['option_d']);
    $correct = $_POST['correct_option'];

    $stmt = $conn->prepare("INSERT INTO questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_option) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssss", $quiz_id, $q_text, $opt_a, $opt_b, $opt_c, $opt_d, $correct);
    $stmt->execute();
    header("Location: add_question.php?quiz_id=$quiz_id&added=1");
    exit();
}

// প্রশ্ন ডিলিট করার কোড
if (isset($_GET['del_q'])) {
    $q_id = (int)$_GET['del_q'];
    $conn->query("DELETE FROM questions WHERE id = $q_id");
    header("Location: add_question.php?quiz_id=$quiz_id");
    exit();
}

$questions = $conn->query("SELECT * FROM questions WHERE quiz_id = $quiz_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Questions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <a href="admin_dashboard.php" class="btn btn-secondary mb-3">← ড্যাশবোর্ডে ফিরে যান</a>
    <h3>কুইজ: <?php echo htmlspecialchars($quiz['title']); ?></h3>

    <div class="row mt-3">
        <!-- প্রশ্ন যোগ করার ফর্ম -->
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">নতুন প্রশ্ন লিখুন</div>
                <div class="card-body">
                    <?php if(isset($_GET['added'])) echo "<div class='alert alert-success'>প্রশ্ন যোগ হয়েছে!</div>"; ?>
                    <form method="POST">
                        <div class="mb-2">
                            <label>প্রশ্ন</label>
                            <textarea name="question_text" class="form-control" rows="2" required></textarea>
                        </div>
                        <div class="mb-2">
                            <label>অপশন A</label>
                            <input type="text" name="option_a" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label>অপশন B</label>
                            <input type="text" name="option_b" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label>অপশন C</label>
                            <input type="text" name="option_c" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label>অপশন D</label>
                            <input type="text" name="option_d" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>সঠিক উত্তর কোনটি?</label>
                            <select name="correct_option" class="form-select" required>
                                <option value="a">Option A</option>
                                <option value="b">Option B</option>
                                <option value="c">Option C</option>
                                <option value="d">Option D</option>
                            </select>
                        </div>
                        <button type="submit" name="add_question" class="btn btn-success w-100">প্রশ্ন যোগ করুন</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- ইতিমধ্যে যোগ করা প্রশ্নের তালিকা -->
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">যোগ করা প্রশ্নসমূহ (মোট: <?php echo $questions->num_rows; ?>টি)</div>
                <div class="card-body">
                    <?php $i = 1; while($q = $questions->fetch_assoc()): ?>
                        <div class="border p-3 mb-2 rounded bg-white">
                            <strong><?php echo $i++ . ". " . htmlspecialchars($q['question_text']); ?></strong>
                            <ul class="mt-2 mb-1">
                                <li>A: <?php echo htmlspecialchars($q['option_a']); ?></li>
                                <li>B: <?php echo htmlspecialchars($q['option_b']); ?></li>
                                <li>C: <?php echo htmlspecialchars($q['option_c']); ?></li>
                                <li>D: <?php echo htmlspecialchars($q['option_d']); ?></li>
                            </ul>
                            <span class="badge bg-success">সঠিক উত্তর: <?php echo strtoupper($q['correct_option']); ?></span>
                            <a href="add_question.php?quiz_id=<?php echo $quiz_id; ?>&del_q=<?php echo $q['id']; ?>" class="btn btn-danger btn-sm float-end">ডিলিট</a>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>