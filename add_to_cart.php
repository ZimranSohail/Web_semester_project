<?php
session_start();
include "connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$item_id = $_POST['item_id'];

// CHECK IF ITEM ALREADY EXISTS FOR THIS USER
$sql = "SELECT * FROM cart WHERE user_id=$user_id AND item_id=$item_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // UPDATE QUANTITY
    $conn->query("UPDATE cart SET quantity = quantity + 1 
                  WHERE user_id=$user_id AND item_id=$item_id");
} else {
    // ADD NEW ENTRY
    $conn->query("INSERT INTO cart (user_id, item_id, quantity) 
                  VALUES ($user_id, $item_id, 1)");
}

header("Location: cart.php");
?>