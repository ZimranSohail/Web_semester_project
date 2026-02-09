<?php
session_start();

// If user is already logged in → redirect to home
if (isset($_SESSION['user_id'])) {
    header("Location: index.php?msg=already_logged_in");
    exit;
}

include "connection.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup - Restaurantly</title>

    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/main.css" rel="stylesheet">

    <style>
     button {
  background-color: var(--accent-color) !important;
  outline: var(--accent-color);
  color: #fff;
}
    </style>
    <!-- Prevent Back Button From Showing Cached Signup Page -->
    <script>
        window.addEventListener("pageshow", function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>
</head>

<body>

    <?php include "header.php"; ?>

    <section class="section py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">

                    <div class="section-title text-center mb-4">
                        <p>Create Account</p>
                    </div>

                    <?php if (isset($_GET['error']) && $_GET['error'] === "email"): ?>
                        <div class="alert alert-danger text-center">
                            Email already exists. Try logging in.
                        </div>
                    <?php endif; ?>

                    <form action="forms/signup_backend.php" method="POST" class="php-email-form">

                        <div class="mb-3">
                            <input type="text" name="fullname" class="form-control" placeholder="Full Name" required>
                        </div>

                        <div class="mb-3">
                            <input type="email" name="email" class="form-control" placeholder="Email" required>
                        </div>

                        <div class="mb-3">
                            <input type="text" name="phone" class="form-control" placeholder="Phone Number" required>
                        </div>

                        <div class="mb-3">
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>

                        <div class="mb-3">
                            <input type="text" name="address" class="form-control" placeholder="Address" required>
                        </div>

                        <div class="text-center mt-4">
                            <button class="btn btn-lg w-100">Sign Up</button>
                        </div>

                        <p class="text-center mt-3">
                            Already have an account? <a href="login.php">Login</a>
                        </p>

                    </form>

                </div>
            </div>
        </div>
    </section>

    <?php include "footer.php"; ?>

</body>

</html>