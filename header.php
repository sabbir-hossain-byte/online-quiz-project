<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Quiz & Exam System</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts (বাংলা ও ইংরেজির জন্য সেরা ফন্ট) -->
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Hind Siliguri', 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            min-height: 100vh;
        }
        /* নেভিগেশন বার গ্রেডিয়েন্ট */
        .navbar-custom {
            background: linear-gradient(90deg, #1e3c72 0%, #2a5298 100%);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        /* কার্ড ডিজাইন ও হোভার ইফেক্ট */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.06);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .quiz-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.12);
        }
        .card-header {
            border-radius: 15px 15px 0 0 !important;
            font-weight: 600;
            padding: 15px 20px;
        }
        /* বাটন ডিজাইন */
        .btn {
            border-radius: 8px;
            font-weight: 500;
            padding: 8px 18px;
            transition: all 0.2s;
        }
        .btn-primary {
            background: linear-gradient(90deg, #2563eb, #1d4ed8);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(90deg, #1d4ed8, #1e40af);
            transform: scale(1.02);
        }
        /* পরীক্ষার অপশনগুলো বক্সের মতো দেখানোর জন্য */
        .option-box {
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.2s;
            display: block;
        }
        .option-box:hover {
            background-color: #f8fafc;
            border-color: #3b82f6;
        }
        .option-box input[type="radio"]:checked + span {
            color: #1d4ed8;
            font-weight: 600;
        }
        /* স্টিকি টাইমার বক্স */
        .timer-box {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: linear-gradient(90deg, #0f172a, #1e293b);
            color: #fff;
            padding: 14px 25px;
            border-bottom: 3px solid #f59e0b;
        }
    </style>
</head>
<body>