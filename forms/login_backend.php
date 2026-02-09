<?php
session_start();
require "../connection.php";

if (!isset($_POST['email'], $_POST['password'])) {
    header("Location: ../login.php?error=1");
    exit;
}

$email = trim($_POST['email']);
$password = $_POST['password'];

$query = $conn->prepare("SELECT id, fullname, password FROM users WHERE email=? LIMIT 1");
$query->bind_param("s", $email);
$query->execute();
$result = $query->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['fullname'] = $user['fullname'];

        // REMEMBER ME
        if (!empty($_POST['remember'])) {
            $token = bin2hex(random_bytes(32));

            setcookie("remember_me", $token, time() + (86400 * 7), "/", "", false, true);

            $stmt = $conn->prepare("UPDATE users SET remember_token=? WHERE id=?");
            $stmt->bind_param("si", $token, $user['id']);
            $stmt->execute();
        }

        header("Location: ../index.php");
        exit;
    }
}

header("Location: ../login.php?error=1");
exit;
