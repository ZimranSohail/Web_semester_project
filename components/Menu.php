<?php
include __DIR__ . "/../connection.php";

// Fetch 1 item per category
$menu_items = [];
$q = $conn->query("
    SELECT mi.*, c.name AS category_name, c.slug
    FROM categories c
    INNER JOIN menu_items mi ON mi.category_id = c.id
    GROUP BY c.id
    ORDER BY c.id ASC
");


while ($row = $q->fetch_assoc()) {
  $menu_items[] = $row;
}
?>

<section id="menu" class="menu section" style="background:#1a1a1a; color:#ffffff; padding:50px 0;">

  <div class="container text-center mb-5" data-aos="fade-up">
    <h2 style="color:#ff1a1a; font-weight:800;">Menu</h2>
    <p style="color:#ff4d4d;">Explore Our Menu Categories</p>
  </div>

  <div class="text-center mb-4">
    <a href="full_menu.php" class="btn btn-danger px-4 py-2" style="font-size:1.1rem; border-radius:8px;">
      View Complete Menu
    </a>
  </div>

  <div class="container">
    <div id="menuCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">

        <?php foreach ($menu_items as $index => $item): ?>
          <div class="carousel-item <?= $index == 0 ? 'active' : '' ?>">
            <div class="row align-items-center">

              <h3 class="text-center my-3" style="color:#ff4d4d; font-weight:700;">
                Category: <?= htmlspecialchars($item['category_name']) ?>
              </h3>

              <div class="col-lg-6 mb-4 mb-lg-0">
                <a href="category.php?cat=<?= urlencode($item['slug']) ?>">
                  <img src="assets/img/menu/<?= htmlspecialchars($item['image']) ?>" class="d-block w-100"
                    style="border-radius:20px;">
                </a>
              </div>

              <div class="col-lg-6">
                <a href="category.php?cat=<?= urlencode($item['slug']) ?>"
                  style="color:inherit; text-decoration:none;">

                  <h3 style="color:#ff4d4d; font-weight:800;">
                    <?= htmlspecialchars($item['title']) ?>
                  </h3>

                  <h4 style="color:#ff1a1a; font-weight:700;">
                    $<?= number_format($item['price'], 2) ?>
                  </h4>

                  <p style="color:#ffcccc;">
                    Click to explore more dishes in <?= htmlspecialchars($item['category_name']) ?>.
                  </p>

                </a>
              </div>

            </div>
          </div>
        <?php endforeach; ?>

      </div>

      <button class="carousel-control-prev" type="button" data-bs-target="#menuCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" style="filter:invert(1);"></span>
      </button>

      <button class="carousel-control-next" type="button" data-bs-target="#menuCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" style="filter:invert(1);"></span>
      </button>

    </div>
  </div>

</section>