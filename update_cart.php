<?php
session_start();
include "connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$cart_id = $_POST['cart_id'];
$action = $_POST['action'];

// Get current quantity
$stmt = $conn->prepare("SELECT quantity FROM cart WHERE id = ?");
$stmt->bind_param("i", $cart_id);
$stmt->execute();
$result = $stmt->get_result();
$item = $result->fetch_assoc();

if (!$item) {
    header("Location: cart.php");
    exit;
}

$quantity = $item['quantity'];

if ($action == "increase") {
    $quantity++;
} elseif ($action == "decrease") {
    $quantity--;
}

if ($quantity <= 0) {
    // Remove item if qty is zero
    $del = $conn->prepare("DELETE FROM cart WHERE id = ?");
    $del->bind_param("i", $cart_id);
    $del->execute();
} else {
    // Update quantity
    $upd = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
    $upd->bind_param("ii", $quantity, $cart_id);
    $upd->execute();
}

header("Location: cart.php");
exit;
