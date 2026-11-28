<?php
include 'db.php';

if (!isset($_SESSION['verify_email'])) {
    header("Location: index.php");
    exit();
}

$email = $_SESSION['verify_email'];
$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $entered_otp = trim($_POST['otp']);

    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND otp = ?");
    $stmt->bind_param("ss", $email, $entered_otp);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $update = $conn->prepare("UPDATE users SET is_verified = 1, otp = NULL WHERE email = ?");
        $update->bind_param("s", $email);
        $update->execute();

        unset($_SESSION['verify_email']);
        header("Location: index.php?verified=1");
        exit();
    } else {
        $msg = "ভুল OTP কোড দিয়েছেন! ইমেইল চেক করে আবার দিন।";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify OTP - Online Quiz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-body p-4 text-center">
                    <h3 class="mb-3">ইমেইল ভেরিফিকেশন</h3>
                    <p class="text-muted small">
                        আমরা <strong><?php echo htmlspecialchars($email); ?></strong> ঠিকানায় একটি ৬-ডিজিটের OTP কোড পাঠিয়েছি।
                    </p>
                    <?php if($msg) echo "<div class='alert alert-danger'>$msg</div>"; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <input type="text" name="otp" maxlength="6" class="form-control form-control-lg text-center fw-bold" style="letter-spacing: 8px;" placeholder="000000" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">ভেরিফাই করুন</button>
                    </form>
                    <p class="mt-3 mb-0 small"><a href="index.php">লগইন পেজে ফিরে যান</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>