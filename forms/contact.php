<?php
include "../connection.php"; // adjust path if needed

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $subject = trim($_POST['subject']);
  $message = trim($_POST['message']);

  // Basic validation
  if (empty($name) || empty($email) || empty($subject) || empty($message)) {
    echo "Error: All fields are required.";
    exit;
  }

  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Error: Invalid email format.";
    exit;
  }

  // Insert into database
  $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message)
                            VALUES (?, ?, ?, ?)");
  $stmt->bind_param("ssss", $name, $email, $subject, $message);

  if ($stmt->execute()) {
    echo "OK"; // success message for frontend
  } else {
    echo "Error: Message not saved.";
  }
}
