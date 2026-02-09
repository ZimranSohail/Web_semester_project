<?php
session_start();
include "connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=login_required");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user info (address, phone)
$user_sql = "SELECT fullname, email, phone, address FROM users WHERE id = ?";
$stmt_user = $conn->prepare($user_sql);
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$user = $stmt_user->get_result()->fetch_assoc();

// Fetch cart items
$sql = "SELECT c.id AS cart_id, c.quantity, mi.title, mi.price 
        FROM cart c
        JOIN menu_items mi ON c.item_id = mi.id
        WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Calculate total
$grand_total = 0;
$items = [];
while ($row = $result->fetch_assoc()) {
    $items[] = $row;
    $grand_total += $row["price"] * $row["quantity"];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Checkout</title>

    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/main.css" rel="stylesheet">

    <style>
        body {
            background: #111;
            color: #fff;
        }

        .checkout-card {
            background: #1a1a1a;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #ff1a1a;
        }

        .section-title {
            color: #ff1a1a;
            font-weight: 800;
        }

        .summary-card {
            background: #1a1a1a;
            border: 1px solid #ff4d4d;
            padding: 20px;
            border-radius: 10px;
        }

        .btn-checkout {
            background: #ff1a1a;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 700;
        }

        .btn-checkout:hover {
            background: #cc0000;
        }

        label {
            color: #ff4d4d;
            font-weight: 600;
        }
    </style>
</head>

<body>

    <?php include "header.php"; ?>

    <div class="container py-5 my-5">

        <h1 class="text-center section-title mb-4">Checkout</h1>

        <div class="row">

            <!-- LEFT: USER DETAILS -->
            <div class="col-lg-6 mb-4">
                <div class="checkout-card">

                    <h3 class="mb-3" style="color:#ff4d4d;">Billing Details</h3>

                    <form action="place_order.php" method="POST">

                        <div class="mb-3">
                            <label>Full Name</label>
                            <input type="text" name="fullname" class="form-control"
                                value="<?= htmlspecialchars($user['fullname']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control"
                                value="<?= htmlspecialchars($user['email']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label>Phone</label>
                            <input type="text" name="phone" class="form-control"
                                value="<?= htmlspecialchars($user['phone']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label>Delivery Address</label>
                            <textarea name="address" class="form-control" rows="3"
                                required><?= htmlspecialchars($user['address']) ?></textarea>
                        </div>

                        <!-- PAYMENT METHOD -->
                        <div class="mb-4">
                            <label>Payment Method</label>
                            <div class="form-control" style="background:#111; border:1px solid #ff4d4d; color:#fff;">
                                <input type="radio" name="payment_method" value="COD" checked>
                                <span class="ms-2">Cash on Delivery</span>
                            </div>
                        </div>



                        <input type="hidden" name="total_amount" value="<?= $grand_total ?>">

                        <button type="submit" class="btn-checkout w-100 mt-3">
                            Place Order ($<?= number_format($grand_total, 2) ?>)
                        </button>

                    </form>

                </div>
            </div>

            <!-- RIGHT: ORDER SUMMARY -->
            <div class="col-lg-6">
                <div class="summary-card">

                    <h3 class="mb-3" style="color:#ff4d4d;">Order Summary</h3>

                    <?php if (empty($items)): ?>
                        <div class="alert alert-warning">Your cart is empty.</div>
                    <?php else: ?>

                        <?php foreach ($items as $item): ?>
                            <div class="d-flex justify-content-between border-bottom py-2">
                                <strong><?= htmlspecialchars($item['title']); ?></strong>
                                <span>
                                    <?= $item['quantity']; ?> × $<?= number_format($item["price"], 2); ?>
                                </span>
                            </div>
                        <?php endforeach; ?>

                        <div class="d-flex justify-content-between mt-3" style="font-size:1.3rem;">
                            <strong style="color:#ff1a1a;">Grand Total:</strong>
                            <strong>$<?= number_format($grand_total, 2); ?></strong>
                        </div>

                    <?php endif; ?>

                </div>
            </div>

        </div>

    </div>

    <?php include "footer.php"; ?>

</body>

</html>