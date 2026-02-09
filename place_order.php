<?php
session_start();
include "connection.php";

$payment_method = $_POST['payment_method'] ?? 'COD';

// User must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=login_required");
    exit;
}



// Prevent back-button cached version after order
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

$user_id = $_SESSION['user_id'];

// Fetch cart items
$cart_query = $conn->query("
    SELECT c.*, mi.title, mi.price
    FROM cart c
    JOIN menu_items mi ON c.item_id = mi.id
    WHERE c.user_id = $user_id
");

if ($cart_query->num_rows == 0) {
    header("Location: cart.php?empty=1");
    exit;
}

// Calculate total
$total_amount = 0;
while ($row = $cart_query->fetch_assoc()) {
    $total_amount += $row['price'] * $row['quantity'];
}

// Get user details
$user_query = $conn->query("SELECT fullname, email, phone, address FROM users WHERE id = $user_id");
$user = $user_query->fetch_assoc();

// Insert order
$order_stmt = $conn->prepare("
    INSERT INTO orders (user_id, fullname, email, phone, address, total_amount, payment_method)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");
$order_stmt->bind_param(
    "issssds",
    $user_id,
    $user['fullname'],
    $user['email'],
    $user['phone'],
    $user['address'],
    $total_amount,
    $payment_method
);

$order_stmt->execute();

$order_id = $order_stmt->insert_id;

// Insert order items
$cart_query->data_seek(0); // rewind
while ($item = $cart_query->fetch_assoc()) {
    $stmt = $conn->prepare("
        INSERT INTO order_items (order_id, item_id, quantity, price)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->bind_param("iiid", $order_id, $item['item_id'], $item['quantity'], $item['price']);
    $stmt->execute();
}

// Clear cart
$conn->query("DELETE FROM cart WHERE user_id = $user_id");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Placed</title>

    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/main.css" rel="stylesheet">
    <!-- Prevent showing old page when pressing back -->
    <script>
        window.history.pushState(null, "", window.location.href);
        window.onpopstate = function () {
            window.location.href = "index.php";
        };
    </script>
</head>

<body>

    <?php include "header.php"; ?>

    <section class="place_order section py-5">
        <div class="container text-center">

            <h2 class="text-success mb-4">🎉 Your Order Has Been Placed!</h2>

            <p class="text-white">
                Thank you, <strong><?php echo htmlspecialchars($user['fullname']); ?></strong>!
                Your order ID is:
            </p>

            <h3 class="text-warning">#<?php echo $order_id; ?></h3>

            <p class="text-white mt-3">Our team will contact you soon.</p>

            <div class="mt-4">
                <a href="index.php" class="btn">Return to Home</a>
            </div>

        </div>
    </section>

    <?php include "footer.php"; ?>

</body>

</html>