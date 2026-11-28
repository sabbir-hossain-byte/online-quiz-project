<?php
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

$sql = "SELECT results.*, users.name AS student_name, quizzes.title AS quiz_title 
        FROM results 
        JOIN users ON results.user_id = users.id 
        JOIN quizzes ON results.quiz_id = quizzes.id 
        ORDER BY results.score DESC, results.submitted_at DESC";
$results = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Student Results</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <a href="admin_dashboard.php" class="btn btn-secondary mb-3">← ড্যাশবোর্ডে ফিরে যান</a>
    <div class="card shadow-sm">
        <div class="card-header bg-info text-dark fw-bold">শিক্ষার্থীদের ফলাফল ও লিডারবোর্ড</div>
        <div class="card-body">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>র‍্যাঙ্ক</th>
                        <th>শিক্ষার্থীর নাম</th>
                        <th>কুইজের নাম</th>
                        <th>প্রাপ্ত নম্বর</th>
                        <th>মোট প্রশ্ন</th>
                        <th>জমা দেওয়ার সময়</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $rank = 1; while($row = $results->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $rank++; ?></td>
                        <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['quiz_title']); ?></td>
                        <td class="fw-bold text-success"><?php echo $row['score']; ?></td>
                        <td><?php echo $row['total_questions']; ?></td>
                        <td><?php echo date("d M Y, h:i A", strtotime($row['submitted_at'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>