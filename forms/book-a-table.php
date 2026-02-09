<?php
header("Content-Type: application/json");
session_start();
date_default_timezone_set("Asia/Karachi");

if (!isset($_SESSION['user_id'])) {
  echo json_encode(["success" => false, "message" => "Login required."]);
  exit;
}

include __DIR__ . '/../connection.php';

function clean($v) {
  return htmlspecialchars(trim($v));
}

$user_id = $_SESSION['user_id'];

$name = clean($_POST['name'] ?? '');
$email = clean($_POST['email'] ?? '');
$phone = clean($_POST['phone'] ?? '');
$date = clean($_POST['date'] ?? '');
$time = clean($_POST['time'] ?? '');
$people = intval($_POST['people'] ?? 0);
$flexible_time = isset($_POST['flexible_time']) ? 1 : 0;
$seating = clean($_POST['seating'] ?? '');
$special_requests = clean($_POST['special_requests'] ?? '');
$message = clean($_POST['message'] ?? '');

$errors = [];

if ($name === '') $errors[] = "Name required";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email required";
if ($phone === '') $errors[] = "Phone required";
if (!strtotime($date)) $errors[] = "Valid date required";
if (!preg_match("/^\d{2}:\d{2}$/", $time)) $errors[] = "Valid time required";
if ($people < 1) $errors[] = "At least 1 person is required";

if ($errors) {
  echo json_encode(["success" => false, "message" => implode(". ", $errors)]);
  exit;
}

/* DOUBLE ENTRY HARD BLOCKER (even same-second duplicates) */
$check = $conn->prepare("
  SELECT id FROM reservations 
  WHERE user_id = ? AND date = ? AND time = ?
  LIMIT 1
");
$check->bind_param("iss", $user_id, $date, $time);
$check->execute();
$res = $check->get_result();

if ($res->num_rows > 0) {
  echo json_encode(["success" => false, "message" => "Duplicate reservation detected."]);
  exit;
}

/* INSERT RESERVATION */
$stmt = $conn->prepare("
  INSERT INTO reservations
  (user_id, name, email, phone, date, time, people, flexible_time, seating, special_requests, message, created_at)
  VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
");

$stmt->bind_param(
  "issssiissss",
  $user_id,
  $name,
  $email,
  $phone,
  $date,
  $time,
  $people,
  $flexible_time,
  $seating,
  $special_requests,
  $message
);

if ($stmt->execute()) {
  echo json_encode(["success" => true, "message" => "Reservation submitted!"]);
} else {
  echo json_encode(["success" => false, "message" => "Database error."]);
}
