<?php
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: student_dashboard.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$quiz_id = (int)$_POST['quiz_id'];
$user_answers = isset($_POST['ans']) ? $_POST['ans'] : [];
$question_ids = isset($_POST['question_ids']) ? $_POST['question_ids'] : [];

$quiz = $conn->query("SELECT * FROM quizzes WHERE id = $quiz_id")->fetch_assoc();
$neg_mark = (float)$quiz['negative_mark'];

$score = 0;
$correct_count = 0;
$wrong_count = 0;
$unanswered_count = 0;
$total_questions = count($question_ids);
$review_data = [];

foreach ($question_ids as $qid) {
    $qid = (int)$qid;
    $q_data = $conn->query("SELECT * FROM questions WHERE id = $qid")->fetch_assoc();
    $correct_opt = $q_data['correct_option'];
    $selected_opt = isset($user_answers[$qid]) ? $user_answers[$qid] : null;

    if ($selected_opt === null) {
        $unanswered_count++;
        $status = "unanswered";
    } elseif ($selected_opt === $correct_opt) {
        $score += 1;
        $correct_count++;
        $status = "correct";
    } else {
        $score -= $neg_mark;
        $wrong_count++;
        $status = "wrong";
    }

    $review_data[] = [
        'question' => $q_data['question_text'],
        'options' => [
            'a' => $q_data['option_a'],
            'b' => $q_data['option_b'],
            'c' => $q_data['option_c'],
            'd' => $q_data['option_d']
        ],
        'correct' => $correct_opt,
        'selected' => $selected_opt,
        'status' => $status
    ];
}

// ডেটাবেসে ফলাফল সেভ করা
$stmt = $conn->prepare("INSERT INTO results (user_id, quiz_id, score, total_questions) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iidi", $user_id, $quiz_id, $score, $total_questions);
$stmt->execute();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quiz Result & Review</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4 mb-5">
    <div class="card shadow text-center mb-4">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">পরীক্ষার ফলাফল: <?php echo htmlspecialchars($quiz['title']); ?></h4>
        </div>
        <div class="card-body">
            <h2 class="display-5 fw-bold text-primary">প্রাপ্ত নম্বর: <?php echo $score; ?> / <?php echo $total_questions; ?></h2>
            <div class="d-flex justify-content-center gap-4 mt-3">
                <span class="badge bg-success fs-6">সঠিক উত্তর: <?php echo $correct_count; ?></span>
                <span class="badge bg-danger fs-6">ভুল উত্তর: <?php echo $wrong_count; ?></span>
                <span class="badge bg-secondary fs-6">উত্তর দেননি: <?php echo $unanswered_count; ?></span>
            </div>
            <a href="student_dashboard.php" class="btn btn-dark mt-4">ড্যাশবোর্ডে ফিরে যান</a>
        </div>
    </div>

    <!-- উত্তরপত্র রিভিউ সেকশন -->
    <h4 class="mb-3">উত্তরপত্র রিভিউ (Answer Sheet Review)</h4>
    <?php $i = 1; foreach ($review_data as $item): ?>
        <div class="card mb-3 border-<?php echo ($item['status'] == 'correct') ? 'success' : (($item['status'] == 'wrong') ? 'danger' : 'secondary'); ?>">
            <div class="card-body">
                <h6><?php echo $i++ . ". " . htmlspecialchars($item['question']); ?></h6>
                <p class="mb-1">
                    <strong>আপনার উত্তর:</strong> 
                    <?php 
                        if ($item['selected']) {
                            echo strtoupper($item['selected']) . " (" . htmlspecialchars($item['options'][$item['selected']]) . ")";
                        } else {
                            echo "<span class='text-muted'>উত্তর দেওয়া হয়নি</span>";
                        }
                    ?>
                </p>
                <p class="mb-0 text-success">
                    <strong>সঠিক উত্তর:</strong> 
                    <?php echo strtoupper($item['correct']) . " (" . htmlspecialchars($item['options'][$item['correct']]) . ")"; ?>
                </p>
            </div>
        </div>
    <?php endforeach; ?>
</div>
</body>
</html>