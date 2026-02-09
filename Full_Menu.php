<?php
include "connection.php";

// Fetch categories with one image from menu_items
$sql = "
    SELECT c.id, c.name, c.slug, 
           (SELECT mi.image FROM menu_items mi WHERE mi.category_id = c.id LIMIT 1) AS image
    FROM categories c
";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Our Menu</title>
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="assets/css/main.css" rel="stylesheet">

    <style>
        body {
            font-family: "Open Sans", sans-serif;
            background: #0c0b09;
            color: #fff;
            margin: 0;
            padding: 0;
            text-align: center;
        }

        h1 {
            margin-top: 40px;
            font-size: 42px;
            font-weight: 700;
            text-transform: uppercase;
            color: #ff1a1a;
        }

        p.subtitle {
            margin-top: -10px;
            margin-bottom: 40px;
            color: #ff9999;
        }

        /* CATEGORY GRID */
        .menu-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 35px;
            padding: 20px;
        }

        /* CARD */
        .menu-category {
            background: #1a1814;
            border: 1px solid rgba(255, 255, 255, 0.1);
            width: 280px;
            border-radius: 12px;
            overflow: hidden;
            transition: 0.3s ease-in-out;
            cursor: pointer;
            box-shadow: 0px 3px 20px rgba(0, 0, 0, 0.4);
            text-decoration: none;
        }

        .menu-category:hover {
            transform: translateY(-10px);
            box-shadow: 0 0 25px rgba(255, 26, 26, 0.8);
            background: #ff1a1a;
        }

        /* IMAGE */
        .menu-category img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        /* TITLE */
        .menu-category h2 {
            margin: 15px 0;
            font-size: 22px;
            color: white;
        }

        a {
            text-decoration: none;
        }
        .Menu-section{
            margin-top: 150px;
        }
    </style>
</head>

<body>
<?php include "header.php" ?>
<div class="Menu-section">
    <h1>Our Menu</h1>
    <p class="subtitle">Choose a category to explore</p>

    <div class="menu-container">

        <?php while ($row = $result->fetch_assoc()): ?>
            <?php
                // Use category image (from first menu item) or fallback image
                $img = $row['image'] 
                    ? "assets/img/menu/" . $row['image'] 
                    : "assets/img/menu//default.jpg"; 
            ?>

            <a href="category.php?cat=<?php echo $row['slug']; ?>">
                <div class="menu-category">
                    <img src="<?php echo $img; ?>" alt="<?php echo $row['name']; ?>">
                    <h2><?php echo ucfirst($row['name']); ?></h2>
                </div>
            </a>
        <?php endwhile; ?>

    </div>
    </div>

</body>

</html>
