<?php
include 'db.php';
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['role'] = $row['role'];

            if ($row['role'] == 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: student_dashboard.php");
            }
            exit();
        } else {
            $error = "ভুল পাসওয়ার্ড দিয়েছেন!";
        }
    } else {
        $error = "এই ইমেইলে কোনো অ্যাকাউন্ট পাওয়া যায়নি!";
    }
}
include 'header.php';
?>

<div class="container d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="row w-100 justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-lg p-4">
                <div class="text-center mb-4">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 65px; height: 65px;">
                        <i class="fas fa-graduation-cap fa-2x"></i>
                    </div>
                    <h3 class="fw-bold text-dark">অনলাইন কুইজ পোর্টাল</h3>
                    <p class="text-muted small">আপনার অ্যাকাউন্টে লগইন করে পরীক্ষা শুরু করুন</p>
                </div>

                <?php if(isset($_GET['registered'])) echo "<div class='alert alert-success'><i class='fas fa-check-circle me-1'></i> রেজিস্ট্রেশন সফল! এখন লগইন করুন।</div>"; ?>
                <?php if($error) echo "<div class='alert alert-danger'><i class='fas fa-exclamation-circle me-1'></i> $error</div>"; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold"><i class="fas fa-envelope text-primary me-1"></i> ইমেইল অ্যাড্রেস</label>
                        <input type="email" name="email" class="form-control form-control-lg" placeholder="example@gmail.com" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold"><i class="fas fa-lock text-primary me-1"></i> পাসওয়ার্ড</label>
                        <input type="password" name="password" class="form-control form-control-lg" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100 shadow-sm">
                        <i class="fas fa-sign-in-alt me-2"></i> লগইন করুন
                    </button>
                </form>
                <p class="text-center mt-4 mb-0 text-muted">নতুন শিক্ষার্থী? <a href="register.php" class="text-primary fw-bold text-decoration-none">নতুন অ্যাকাউন্ট খুলুন</a></p>
            </div>
        </div>
    </div>
</div>
</body>
</html>