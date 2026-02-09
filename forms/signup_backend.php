<?php
session_start();
require "../connection.php";

if (!isset($_POST['fullname'], $_POST['email'], $_POST['phone'], $_POST['password'], $_POST['address'])) {
    header("Location: ../signup.php?error=1");
    exit;
}

$fullname = trim($_POST['fullname']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);
$address = trim($_POST['address']);
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$check = $conn->prepare("SELECT id FROM users WHERE email=?");
$check->bind_param("s", $email);
$check->execute();
$res = $check->get_result();

if ($res->num_rows > 0) {
    header("Location: ../signup.php?error=email");
    exit;
}

$query = $conn->prepare("INSERT INTO users(fullname,email,phone,password,address) VALUES (?,?,?,?,?)");
$query->bind_param("sssss", $fullname, $email, $phone, $password, $address);
$query->execute();

header("Location: ../login.php?signup=success");
exit;
