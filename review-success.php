<?php
session_start();

// OPTIONAL: Restrict page to logged-in users
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Submitted - Restaurantly</title>

    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/main.css" rel="stylesheet">

    <style>
        body {
            background: #0c0b09 !important;
        }

        .success-wrapper {
            padding-top: 120px;
            padding-bottom: 100px;
            text-align: center;
            color: #fff;
        }

        .success-box {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            padding: 40px;
            border-radius: 12px;
            max-width: 600px;
            margin: auto;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(4px);
            animation: fadeIn 0.7s ease-in-out;
        }

        .success-icon {
            font-size: 70px;
            color: #6f0303;
            margin-bottom: 20px;
        }

        .success-box h2 {
            font-family: "Playfair Display", serif;
            font-size: 40px;
            font-weight: 700;
            color: #6f0303;
            margin-bottom: 15px;
        }

        .success-box p {
            font-size: 18px;
            color: #ddd;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .btn-gold {
            background: #6f0303;
            color: #fff;
            border-radius: 50px;
            padding: 12px 30px;
            font-size: 18px;
            font-weight: 500;
            transition: 0.3s;
        }

        .btn-gold:hover {
            background: #6f0303;
            color: #fff;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <?php include "header.php"; ?>

    <div class="success-wrapper">
        <div class="success-box">
            <i class="bi bi-check-circle-fill success-icon"></i>

            <h2>Thank You!</h2>
            <p>Your review has been submitted successfully.<br>
                We appreciate your feedback and hope to serve you again soon.</p>

            <a href="index.php#testimonials" class="btn btn-gold">View Testimonials</a>
            <br><br>
            <a href="index.php" class="btn btn-outline-light mt-2">Back to Home</a>
        </div>
    </div>

</body>

</html>