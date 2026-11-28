<?php
include 'db.php';

// শুধু অ্যাডমিন প্রবেশ করতে পারবে
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

// নতুন কুইজ তৈরি করার কোড
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['create_quiz'])) {
    $title = trim($_POST['title']);
    $duration = (int)$_POST['duration'];
    $negative = (float)$_POST['negative'];

    $stmt = $conn->prepare("INSERT INTO quizzes (title, duration_minutes, negative_mark) VALUES (?, ?, ?)");
    $stmt->bind_param("sid", $title, $duration, $negative);
    $stmt->execute();
    header("Location: admin_dashboard.php?success=1");
    exit();
}

// কুইজ ডিলিট করার কোড
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM quizzes WHERE id = $id");
    header("Location: admin_dashboard.php");
    exit();
}

$quizzes = $conn->query("SELECT * FROM quizzes ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand">অ্যাডমিন প্যানেল (স্বাগতম, <?php echo $_SESSION['name']; ?>)</span>
    <div>
        <a href="view_results.php" class="btn btn-info btn-sm me-2">সব রেজাল্ট দেখুন</a>
        <a href="logout.php" class="btn btn-danger btn-sm">লগআউট</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="row">
        <!-- বাম পাশে: নতুন কুইজ তৈরির ফর্ম -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">নতুন কুইজ তৈরি করুন</div>
                <div class="card-body">
                    <?php if(isset($_GET['success'])) echo "<div class='alert alert-success'>কুইজ তৈরি হয়েছে!</div>"; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label>কুইজের নাম (যেমন: PHP Basic)</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>সময় (মিনিটে)</label>
                            <input type="number" name="duration" class="form-control" value="10" min="1" required>
                        </div>
                        <div class="mb-3">
                            <label>নেগেটিভ মার্ক (প্রতি ভুল উত্তরে কত কাটবে)</label>
                            <input type="number" step="0.25" name="negative" class="form-control" value="0.00" min="0" required>
                        </div>
                        <button type="submit" name="create_quiz" class="btn btn-primary w-100">কুইজ সেভ করুন</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- ডান পাশে: তৈরি করা কুইজের তালিকা -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">সকল কুইজের তালিকা</div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>কুইজের নাম</th>
                                <th>সময়</th>
                                <th>নেগেটিভ মার্ক</th>
                                <th>অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $quizzes->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['title']); ?></td>
                                <td><?php echo $row['duration_minutes']; ?> মিনিট</td>
                                <td><?php echo $row['negative_mark']; ?></td>
                                <td>
                                    <a href="add_question.php?quiz_id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">+ প্রশ্ন যোগ করুন</a>
                                    <a href="admin_dashboard.php?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('নিশ্চিত ডিলিট করতে চান?')">ডিলিট</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>