<?php
session_start();
include "connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=login_required");
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT c.id AS cart_id, c.quantity, mi.title, mi.price, mi.image, mi.category_id 
        FROM cart c
        JOIN menu_items mi ON c.item_id = mi.id
        WHERE c.user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$grand_total = 0;

// Optional: Get category slug so "Back" returns to last viewed category
$last_category_slug = $_SESSION["last_category"] ?? "menu";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Your Cart</title>
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/main.css" rel="stylesheet">

    <style>
        body,
        h1,
        h3,
        h4,
        h5,
        p,
        span {
            color: #fff !important;
        }

        .card {
            color: #fff !important;
        }
    </style>
</head>

<body style="background:#111;">
    <?php include "header.php"; ?>

    <div class="container my-5 py-5">

        <!-- Back Button -->
        <a href="category.php?cat=<?= $last_category_slug ?>" class="btn btn-outline-light mb-4">
            ← Back to Category
        </a>

        <h1 class="text-center mb-4" style="color:#ff1a1a; font-weight:800;">Your Cart</h1>

        <?php if ($result->num_rows === 0): ?>
            <div class="alert alert-warning text-center">
                Your cart is empty.
            </div>
        <?php else: ?>

            <div class="row">
                <?php while ($row = $result->fetch_assoc()):
                    $item_total = $row['price'] * $row['quantity'];
                    $grand_total += $item_total;
                    ?>
                    <div class="col-md-6 mb-4">
                        <div class="card" style="background:#1a1a1a; border:1px solid #ff1a1a;">
                            <div class="row g-0">
                                <div class="col-4">
                                    <img src="assets/img/menu/<?php echo $row['image']; ?>" class="img-fluid rounded-start"
                                        style="height:100%; object-fit:cover;">
                                </div>

                                <div class="col-8">
                                    <div class="card-body">

                                        <h5 class="card-title" style="color:#ff4d4d;">
                                            <?= htmlspecialchars($row['title']); ?>
                                        </h5>

                                        <p>Price: <strong>$<?= $row['price']; ?></strong></p>

                                        <!-- Quantity Controls -->
                                        <div class="d-flex align-items-center mb-2">
                                            <form action="update_cart.php" method="POST" class="d-flex">
                                                <input type="hidden" name="cart_id" value="<?= $row['cart_id']; ?>">

                                                <button name="action" value="decrease" class="btn btn-danger btn-sm px-3">
                                                    -
                                                </button>

                                                <span class="mx-3" style="font-size:1.2rem;"><?= $row['quantity']; ?></span>

                                                <button name="action" value="increase" class="btn btn-success btn-sm px-3">
                                                    +
                                                </button>
                                            </form>
                                        </div>

                                        <p>Total:
                                            <strong style="color:#ff1a1a;">
                                                $<?= number_format($item_total, 2); ?>
                                            </strong>
                                        </p>

                                        <a href="remove_from_cart.php?id=<?= $row['cart_id']; ?>"
                                            class="btn btn-danger btn-sm mt-2">
                                            <i class="bi bi-trash"></i> Remove
                                        </a>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

            <!-- Grand Total -->
            <div class="text-center mt-4">
                <h3 style="color:#ff1a1a;">
                    Grand Total: $<?= number_format($grand_total, 2); ?>
                </h3>
                <a href="checkout.php" class="btn btn-success btn-lg mt-3">
                    Proceed to Checkout
                </a>
            </div>

        <?php endif; ?>
    </div>

    <?php include "footer.php"; ?>

</body>

</html>