<?php
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$quizzes = $conn->query("SELECT * FROM quizzes ORDER BY id DESC");

// শিক্ষার্থীর পরিসংখ্যান (Stats) বের করা
$stats = $conn->query("SELECT COUNT(*) as total_exams, MAX(score) as high_score, AVG(score) as avg_score FROM results WHERE user_id = $user_id")->fetch_assoc();

$my_results = $conn->query("SELECT results.*, quizzes.title 
                            FROM results 
                            JOIN quizzes ON results.quiz_id = quizzes.id 
                            WHERE results.user_id = $user_id 
                            ORDER BY results.submitted_at DESC");
include 'header.php';
?>

<nav class="navbar navbar-dark navbar-custom px-4 py-3">
    <span class="navbar-brand fw-bold fs-4"><i class="fas fa-laptop-code me-2"></i> অনলাইন এক্সাম সিস্টেম</span>
    <div class="d-flex align-items-center text-white">
        <span class="me-3"><i class="fas fa-user-circle me-1"></i> <?php echo htmlspecialchars($_SESSION['name']); ?></span>
        <a href="logout.php" class="btn btn-outline-light btn-sm"><i class="fas fa-sign-out-alt me-1"></i> লগআউট</a>
    </div>
</nav>

<div class="container mt-4 mb-5">
    <!-- টপ স্ট্যাটাস কার্ডসমূহ -->
    <div class="row mb-4">
        <div class="col-md-4 mb-2">
            <div class="card bg-primary text-white p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-0 opacity-75">মোট অংশগ্রহণকৃত পরীক্ষা</p>
                        <h2 class="fw-bold mb-0"><?php echo $stats['total_exams'] ?? 0; ?> টি</h2>
                    </div>
                    <i class="fas fa-file-alt fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-2">
            <div class="card bg-success text-white p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-0 opacity-75">সর্বোচ্চ প্রাপ্ত নম্বর</p>
                        <h2 class="fw-bold mb-0"><?php echo number_format($stats['high_score'] ?? 0, 2); ?></h2>
                    </div>
                    <i class="fas fa-trophy fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-2">
            <div class="card bg-info text-dark p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-0 opacity-75">গড় স্কোর (Average)</p>
                        <h2 class="fw-bold mb-0"><?php echo number_format($stats['avg_score'] ?? 0, 2); ?></h2>
                    </div>
                    <i class="fas fa-chart-line fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <h4 class="fw-bold mb-3 text-dark"><i class="fas fa-book-open text-primary me-2"></i> চলমান পরীক্ষাসমূহ</h4>
    <div class="row">
        <?php while($q = $quizzes->fetch_assoc()): 
            $qid = $q['id'];
            $q_count = $conn->query("SELECT COUNT(*) as total FROM questions WHERE quiz_id = $qid")->fetch_assoc()['total'];
        ?>
        <div class="col-md-4 mb-4">
            <div class="card quiz-card h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <span class="badge bg-primary-subtle text-primary mb-2 px-3 py-2 rounded-pill">MCQ Exam</span>
                        <h5 class="card-title fw-bold fs-4 mb-3"><?php echo htmlspecialchars($q['title']); ?></h5>
                        <ul class="list-unstyled text-muted">
                            <li class="mb-2"><i class="fas fa-question-circle text-primary me-2"></i> মোট প্রশ্ন: <strong><?php echo $q_count; ?>টি</strong></li>
                            <li class="mb-2"><i class="fas fa-clock text-warning me-2"></i> সময়: <strong><?php echo $q['duration_minutes']; ?> মিনিট</strong></li>
                            <li><i class="fas fa-minus-circle text-danger me-2"></i> নেগেটিভ মার্ক: <strong><?php echo $q['negative_mark']; ?></strong></li>
                        </ul>
                    </div>
                    
                    <?php if($q_count > 0): ?>
                        <a href="take_quiz.php?quiz_id=<?php echo $qid; ?>" class="btn btn-primary w-100 mt-3 py-2">
                            <i class="fas fa-play-circle me-1"></i> পরীক্ষা শুরু করুন
                        </a>
                    <?php else: ?>
                        <button class="btn btn-secondary w-100 mt-3 py-2" disabled>প্রশ্ন যোগ করা হয়নি</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <h4 class="fw-bold mt-4 mb-3 text-dark"><i class="fas fa-history text-success me-2"></i> আমার পূর্ববর্তী ফলাফল</h4>
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">পরীক্ষার নাম</th>
                            <th>প্রাপ্ত নম্বর</th>
                            <th>মোট প্রশ্ন</th>
                            <th>তারিখ ও সময়</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($my_results->num_rows > 0): ?>
                            <?php while($res = $my_results->fetch_assoc()): ?>
                            <tr>
                                <td class="ps-4 fw-semibold"><?php echo htmlspecialchars($res['title']); ?></td>
                                <td><span class="badge bg-success fs-6 px-3"><?php echo $res['score']; ?></span></td>
                                <td><?php echo $res['total_questions']; ?></td>
                                <td class="text-muted"><?php echo date("d M Y, h:i A", strtotime($res['submitted_at'])); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="4" class="text-center py-4 text-muted">আপনি এখনো কোনো পরীক্ষায় অংশগ্রহণ করেননি।</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>