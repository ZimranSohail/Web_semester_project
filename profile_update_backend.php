<?php
session_start();
include "connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=login_required");
    exit;
}

$user_id = $_SESSION['user_id'];

$fullname = trim($_POST['fullname']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);
$address = trim($_POST['address']);
$password = $_POST['password'];

// PASSWORD UPDATE LOGIC
if (empty($password)) {
    // Update everything except password
    $stmt = $conn->prepare("
        UPDATE users SET fullname=?, email=?, phone=?, address=? WHERE id=?
    ");
    $stmt->bind_param("ssssi", $fullname, $email, $phone, $address, $user_id);

} else {
    // Update including hashed password
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("
        UPDATE users SET fullname=?, email=?, phone=?, address=?, password=? WHERE id=?
    ");
    $stmt->bind_param("sssssi", $fullname, $email, $phone, $address, $hashed, $user_id);
}

if ($stmt->execute()) {
    // Update session name so navbar updates too
    $_SESSION['fullname'] = $fullname;

    header("Location: profile.php?success=1");
    exit;
} else {
    echo "Error updating profile: " . $conn->error;
}

$stmt->close();
