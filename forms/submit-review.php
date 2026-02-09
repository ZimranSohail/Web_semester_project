<?php
session_start();
include "../connection.php";

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php?error=login_required");
    exit();
}

// Must be POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../leave-review.php?error=invalid_request");
    exit();
}

$name = $_POST['name'];
$role = "customer";   // 🔥 Default role
$phone = $_POST['phone'];
$source = $_POST['source'];
$rating = $_POST['rating'];
$review = $_POST['review'];

// Handle optional photo upload
$image_path = NULL;

if (!empty($_FILES['photo']['name'])) {
    $upload_dir = "../uploads/testimonials/";

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $filename = time() . "_" . basename($_FILES["photo"]["name"]);
    $filepath = $upload_dir . $filename;

    if (move_uploaded_file($_FILES["photo"]["tmp_name"], $filepath)) {
        $image_path = "uploads/testimonials/" . $filename;
    }
}

// INSERT into testimonials table
$sql = "INSERT INTO testimonials (name, role, phone, source, message, image, rating)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "ssssssi",
    $name,
    $role,       // always "customer"
    $phone,
    $source,
    $review,
    $image_path,
    $rating
);

if ($stmt->execute()) {
    header("Location: ../review-success.php");
    exit();
} else {
    echo "Error inserting testimonial: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>