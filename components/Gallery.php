<?php
include __DIR__ . '/../connection.php';
?>

<section id="gallery" class="portfolio-section py-5">
  <div class="container" data-aos="fade-up">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Our Photo Gallery</h2>
      <p class="text-muted">A glimpse of our restaurant moments</p>
    </div>

    <div class="row gy-4 portfolio-container">

      <?php
      $result = $conn->query("SELECT * FROM gallery ORDER BY id ASC");

      while ($row = $result->fetch_assoc()):
        ?>
        <div class="col-lg-4 col-md-6 portfolio-item">
          <div class="portfolio-wrap">

            <img src="<?= htmlspecialchars($row['image_path']) ?>" class="img-fluid rounded"
              alt="<?= htmlspecialchars($row['title']) ?>">

            <div class="portfolio-info">
              <h4><?= htmlspecialchars($row['title']) ?></h4>
              <a href="<?= htmlspecialchars($row['image_path']) ?>" data-gallery="images-gallery"
                class="glightbox preview-link">View</a>
            </div>

          </div>
        </div>
      <?php endwhile; ?>

    </div>
  </div>
</section>

<script src="assets/vendor/glightbox/js/glightbox.min.js"></script>

<script >
  const lightbox = GLightbox({
    selector: '.glightbox'
  });
</script>
