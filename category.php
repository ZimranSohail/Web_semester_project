<?php
session_start();
include "connection.php";
include "header.php";

// Get category slug from URL (safe)
$slug = $_GET['cat'] ?? '';
$_SESSION["last_category"] = $slug;
$slug = $conn->real_escape_string($slug);

// Fetch category details
$cat_sql = "SELECT * FROM categories WHERE slug='$slug'";
$cat_result = $conn->query($cat_sql);

if ($cat_result->num_rows == 0) {
    die("Category not found.");
}

$category = $cat_result->fetch_assoc();

// Fetch menu items belonging to this category
$item_sql = "SELECT * FROM menu_items WHERE category_id = " . (int) $category['id'];
$items = $conn->query($item_sql);


$ref = $_SERVER['HTTP_REFERER'] ?? '';

if (str_contains($ref, "full_menu.php")) {
    $back_url = "full_menu.php";
} elseif (str_contains($ref, "index.php")) {
    $back_url = "index.php";
} else {
    $back_url = "index.php";  // default fallback
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($category['name']); ?> Dishes</title>

    <!-- AOS CSS -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="assets/css/main.css" rel="stylesheet">

    <style>
        :root {
            --background-color: #111;
            --default-color: #fff;
            --heading-color: #ff1a1a;
            --surface-color: #1a1a1a;
            --accent-color: #ff1a1a;
            --contrast-color: #fff;
            --default-font: 'Arial', sans-serif;
            --heading-font: 'Georgia', serif;
        }

        body {
            background-color: var(--background-color);
            color: var(--default-color);
            font-family: var(--default-font);
            margin: 0;
        }

        .category-page {
            padding: 60px 20px;
        }

        .category-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .category-header h1 {
            font-family: var(--heading-font);
            font-size: 36px;
            font-weight: 700;
            color: var(--heading-color);
            text-transform: uppercase;
        }

        .category-header p {
            font-size: 16px;
            color: rgba(255, 26, 26, 0.7);
            margin-top: 10px;
        }

        .category-items {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            justify-content: center;
        }

        .category-item {
            background-color: var(--surface-color);
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease-in-out;
            width: 300px;
            text-align: center;
            position: relative;
            padding: 20px;
            box-shadow: 0 0 20px rgba(255, 26, 26, 0.4);
        }

        .category-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            border: 3px solid rgba(255, 26, 26, 0.2);
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        }

        .category-item img:hover {
            transform: scale(1.05);
            box-shadow: 0 0 15px rgba(255, 26, 26, 0.8);
        }

        .category-item h4 {
            margin-top: 15px;
            font-size: 20px;
            color: var(--heading-color);
            font-weight: 600;
        }

        .category-item p {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.7);
            margin-top: 8px;
        }

        .category-item button,
        .login-btn {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 20px;
            border-radius: 50px;
            border: none;
            background-color: var(--accent-color);
            color: var(--contrast-color);
            font-weight: 600;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.4s ease-in-out, transform 0.3s ease-in-out;
            text-decoration: none;
        }

        .category-item button:hover,
        .login-btn:hover {
            transform: scale(1.1) rotate(-2deg);
            background-color: #990000;
            box-shadow: 0 0 20px rgba(255, 26, 26, 0.9);
        }

        .category-item::before {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(255, 26, 26, 0.1);
    opacity: 0;
    transition: opacity 0.3s ease-in-out;
    border-radius: 15px;
    pointer-events: none; /* FIX BUTTON UNCLICKABLE BUG */
}


        .category-item:hover::before {
            opacity: 1;
        }

        .category-item:hover {
            transform: translateY(-10px) scale(1.03);
            box-shadow: 0 15px 30px rgba(255, 26, 26, 0.6);
        }

        @media (max-width: 768px) {
            .category-items {
                flex-direction: column;
                align-items: center;
            }

            .category-item {
                width: 90%;
            }
        }

        .go-back-btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: #b32020; /* wine red */
  color: #fff;
  padding: 10px 28px;
  border-radius: 8px;
  border: none;
  font-weight: 600;
  font-size: 15px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  box-shadow: 0 0 12px rgba(255, 0, 0, 0.4);
  transition: all 0.25s ease;

    margin-bottom: 25px;
  margin-top: 10px;
}

.go-back-btn:hover {
  background: #ff1a1a;
  color: #fff;
  box-shadow: 0 0 18px rgba(255, 0, 0, 0.7);
  transform: translateX(-3px);
}

.go-back-btn i {
  font-size: 18px;
  transition: transform 0.25s ease;
}

.go-back-btn:hover i {
  transform: translateX(-4px);
}


    </style>
</head>

<body>

    <section class="category-page">

        <!-- CATEGORY TITLE -->
        <div class="category-header" data-aos="fade-down" data-aos-delay="50">
            <h1><?php echo htmlspecialchars($category['name']); ?></h1>
            <p>Explore more dishes in this category</p>
        </div>

        <a href="<?= $back_url ?>" class="go-back-btn my-3">
            <i class="bi bi-arrow-left"></i>
            Go Back
        </a>



        <!-- CATEGORY ITEMS -->
        <div class="category-items">
            <?php while ($item = $items->fetch_assoc()): ?>
                <div class="category-item" data-aos="fade-up">

                    <img src="assets/img/menu/<?php echo htmlspecialchars($item['image']); ?>" alt="">

                    <h4><?php echo htmlspecialchars($item['title']); ?></h4>

                    <p>$<?php echo number_format($item['price'], 2); ?></p>

                    <!-- LOGIN CHECK FOR ADD TO CART -->
                    <?php if (isset($_SESSION['user_id'])): ?>

                        <form action="add_to_cart.php" method="POST">
                            <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                            <button type="submit">Add to cart</button>
                        </form>

                    <?php else: ?>

                        <a href="login.php" class="login-btn">Login to Add to Cart</a>

                    <?php endif; ?>

                </div>
            <?php endwhile; ?>
        </div>

    </section>

    <!-- AOS JS -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            mirror: false
        });
    </script>

</body>

</html>