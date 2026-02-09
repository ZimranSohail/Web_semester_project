<?php
session_start();
include "connection.php";

// User must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=login_required");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user data
$stmt = $conn->prepare("SELECT fullname, email, phone, address FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($fullname, $email, $phone, $address);
$stmt->fetch();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Profile</title>

    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/main.css" rel="stylesheet">

    <style>
        button {
            background-color: var(--accent-color) !important;
            color: white;
        }
    </style>
</head>

<body>

    <?php include "header.php"; ?>

    <section class="section py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">

                    <h3 class="text-center mb-4">Edit Profile</h3>

                    <?php if (isset($_GET['success'])): ?>
                        <div class="alert alert-success text-center">
                            Profile updated successfully!
                        </div>
                    <?php endif; ?>

                    <form action="profile_update_backend.php" method="POST">

                        <div class="mb-3">
                            <label>Full Name</label>
                            <input type="text" name="fullname" class="form-control"
                                value="<?= htmlspecialchars($fullname) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control"
                                value="<?= htmlspecialchars($email) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label>Phone</label>
                            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($phone) ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label>Address</label>
                            <input type="text" name="address" class="form-control"
                                value="<?= htmlspecialchars($address) ?>">
                        </div>

                        <div class="mb-3">
                            <label>New Password (optional)</label>
                            <input type="password" name="password" class="form-control"
                                placeholder="Leave blank to keep old password">
                        </div>

                        <button class="btn btn-lg w-100">Save Changes</button>

                    </form>

                </div>
            </div>
        </div>
    </section>

    <?php include "footer.php"; ?>

</body>

</html>