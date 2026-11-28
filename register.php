
<?php
include 'db.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $otp = rand(100000, 999999);

    // আগে থেকে ইমেইল আছে কি না চেক
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $msg = "এই ইমেইল দিয়ে ইতিমধ্যে অ্যাকাউন্ট খোলা আছে!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, otp, is_verified) VALUES (?, ?, ?, ?, 0)");
        $stmt->bind_param("ssss", $name, $email, $password, $otp);

        if ($stmt->execute()) {
            $mail = new PHPMailer(true);
            try {
                // Gmail SMTP সেটিংস
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'mdsabbirhossain220641@gmail.com'; // এখানে আপনার Gmail দিন
                $mail->Password   = 'tmbfgyurdatxkhsb'; // এখানে ১৬-অক্ষরের App Password দিন (স্পেস ছাড়া)
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                // প্রেরক ও প্রাপক
                $mail->setFrom('mdsabbirhossain220641@gmail.com', 'Online Quiz System');
                $mail->addAddress($email, $name);

                // ইমেইলের বিষয় ও বডি
                $mail->isHTML(true);
                $mail->CharSet = 'UTF-8';
                $mail->Subject = 'Email Verification OTP - Online Quiz System';
                $mail->Body    = "<div style='font-family: Arial, sans-serif; padding: 20px; border: 1px solid #ddd; border-radius: 8px;'>
                                    <h3>হ্যালো $name,</h3>
                                    <p>আপনার অ্যাকাউন্ট ভেরিফাই করার জন্য নিচের ৬-ডিজিটের OTP কোডটি ব্যবহার করুন:</p>
                                    <h2 style='color: #0d6efd; letter-spacing: 5px;'>$otp</h2>
                                    <p style='color: #666; font-size: 12px;'>আপনি এই রেজিস্ট্রেশন না করে থাকলে ইমেইলটি উপেক্ষা করুন।</p>
                                  </div>";

                $mail->send();
                $_SESSION['verify_email'] = $email;
                header("Location: verify_otp.php");
                exit();
            } catch (Exception $e) {
                // ইমেইল না গেলে ইউজার ডেটা মুছে ফেলা যাতে সে আবার চেষ্টা করতে পারে
                $del = $conn->prepare("DELETE FROM users WHERE email = ?");
                $del->bind_param("s", $email);
                $del->execute();
                $msg = "OTP ইমেইল পাঠানো যায়নি! Error: {$mail->ErrorInfo}";
            }
        } else {
            $msg = "রেজিস্ট্রেশন ব্যর্থ হয়েছে! আবার চেষ্টা করুন।";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Online Quiz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-body p-4">
                    <h3 class="text-center mb-4">রেজিস্ট্রেশন করুন</h3>
                    <?php if($msg) echo "<div class='alert alert-danger'>$msg</div>"; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label>পূর্ণ নাম</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>ইমেইল</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>পাসওয়ার্ড</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">অ্যাকাউন্ট তৈরি করুন</button>
                    </form>
                    <p class="text-center mt-3">অ্যাকাউন্ট আছে? <a href="index.php">লগইন করুন</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>