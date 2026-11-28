<?php
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: index.php");
    exit();
}

$quiz_id = isset($_GET['quiz_id']) ? (int)$_GET['quiz_id'] : 0;
$quiz = $conn->query("SELECT * FROM quizzes WHERE id = $quiz_id")->fetch_assoc();
if (!$quiz) die("কুইজ পাওয়া যায়নি!");

$questions = $conn->query("SELECT * FROM questions WHERE quiz_id = $quiz_id ORDER BY RAND()");
include 'header.php';
?>

<div class="timer-box d-flex justify-content-between align-items-center shadow">
    <h5 class="mb-0"><i class="fas fa-edit text-warning me-2"></i> <?php echo htmlspecialchars($quiz['title']); ?></h5>
    <div class="fs-5 fw-bold text-warning bg-dark px-3 py-1 rounded border border-warning">
        <i class="fas fa-stopwatch me-1"></i> <span id="timer">00:00</span>
    </div>
</div>

<div class="container mt-4 mb-5" style="max-width: 850px;">
    <div id="cheat-warning" class="alert alert-danger d-none fw-bold shadow-sm">
        <i class="fas fa-exclamation-triangle me-2"></i> সতর্কতা! পরীক্ষা চলাকালীন ব্রাউজারের ট্যাব পরিবর্তন করা নিষেধ।
    </div>

    <form id="quizForm" action="submit_quiz.php" method="POST">
        <input type="hidden" name="quiz_id" value="<?php echo $quiz_id; ?>">
        
        <?php $q_no = 1; while($row = $questions->fetch_assoc()): $qid = $row['id']; ?>
        <div class="card mb-4 p-2">
            <div class="card-body">
                <h5 class="fw-bold mb-3 text-dark">
                    <span class="badge bg-primary me-2">প্রশ্ন <?php echo $q_no++; ?></span>
                    <?php echo htmlspecialchars($row['question_text']); ?>
                </h5>
                <input type="hidden" name="question_ids[]" value="<?php echo $qid; ?>">

                <label class="option-box">
                    <input class="form-check-input me-2" type="radio" name="ans[<?php echo $qid; ?>]" value="a">
                    <span><strong>A.</strong> <?php echo htmlspecialchars($row['option_a']); ?></span>
                </label>

                <label class="option-box">
                    <input class="form-check-input me-2" type="radio" name="ans[<?php echo $qid; ?>]" value="b">
                    <span><strong>B.</strong> <?php echo htmlspecialchars($row['option_b']); ?></span>
                </label>

                <label class="option-box">
                    <input class="form-check-input me-2" type="radio" name="ans[<?php echo $qid; ?>]" value="c">
                    <span><strong>C.</strong> <?php echo htmlspecialchars($row['option_c']); ?></span>
                </label>

                <label class="option-box">
                    <input class="form-check-input me-2" type="radio" name="ans[<?php echo $qid; ?>]" value="d">
                    <span><strong>D.</strong> <?php echo htmlspecialchars($row['option_d']); ?></span>
                </label>
            </div>
        </div>
        <?php endwhile; ?>

        <button type="submit" class="btn btn-success btn-lg w-100 py-3 shadow" onclick="return confirm('আপনি কি পরীক্ষা সাবমিট করতে নিশ্চিত?')">
            <i class="fas fa-paper-plane me-2"></i> উত্তরপত্র জমা দিন (Submit Exam)
        </button>
    </form>
</div>

<script>
    let timeInSeconds = <?php echo $quiz['duration_minutes'] * 60; ?>;
    const timerDisplay = document.getElementById('timer');
    const quizForm = document.getElementById('quizForm');

    const countdown = setInterval(() => {
        let minutes = Math.floor(timeInSeconds / 60);
        let seconds = timeInSeconds % 60;
        minutes = minutes < 10 ? '0' + minutes : minutes;
        seconds = seconds < 10 ? '0' + seconds : seconds;
        timerDisplay.textContent = `${minutes}:${seconds}`;

        if (timeInSeconds <= 0) {
            clearInterval(countdown);
            alert("সময় শেষ! আপনার উত্তরপত্র অটোমেটিক সাবমিট হচ্ছে।");
            quizForm.submit();
        }
        timeInSeconds--;
    }, 1000);

    let warningCount = 0;
    document.addEventListener("visibilitychange", function() {
        if (document.hidden) {
            warningCount++;
            const warningBox = document.getElementById('cheat-warning');
            warningBox.classList.remove('d-none');
            warningBox.innerHTML = `<i class="fas fa-exclamation-triangle me-2"></i> সতর্কতা (${warningCount} বার)! পরীক্ষা চলাকালীন অন্য ট্যাবে যাওয়া নিষেধ।`;
        }
    });
</script>
</body>
</html>