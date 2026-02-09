<?php
include __DIR__ . "/../connection.php"; // Adjust path if needed

// Fetch testimonials
$stmt = $conn->prepare("SELECT * FROM testimonials ORDER BY created_at DESC");
$stmt->execute();
$result = $stmt->get_result();
$testimonials = $result->fetch_all(MYSQLI_ASSOC);
?>

<style>
/* Dark Mode for All Reviews Modal */
#allReviewsModal .modal-content {
    background: #0c0b09 !important;
    color: #fff;
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 12px;
    box-shadow: 0 0 25px rgba(0,0,0,0.6);
}

/* Header */
#allReviewsModal .modal-header {
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

#allReviewsModal .modal-title {
    font-family: "Playfair Display", serif;
    color: var(--accent-color);
    font-weight: 700;
    font-size: 28px;
}

/* Close button */
#allReviewsModal .btn-close {
    filter: invert(1);
}

/* Body */
#allReviewsModal .modal-body {
    padding: 20px;
}

/* Each review item */
#allReviewsModal .list-group-item {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.08);
    color: #fff;
    margin-bottom: 12px;
    border-radius: 8px;
    padding: 15px 18px;
    transition: 0.25s ease;
}

/* Slight hover effect */
#allReviewsModal .list-group-item:hover {
    background: rgba(255,255,255,0.12);
    transform: translateY(-3px);
}

/* Name + role */
#allReviewsModal .list-group-item h6 {
    margin: 0 0 6px;
    font-size: 18px;
    font-weight: 600;
}

#allReviewsModal small.text-muted {
    color: #ccc !important;
}

/* Review text */
#allReviewsModal .list-group-item p {
    margin: 8px 0 0;
    color: #ddd;
    line-height: 1.5;
}

/* Rating stars */
#allReviewsModal .testimonial-stars i {
    font-size: 18px;
}

/* Footer */
#allReviewsModal .modal-footer {
    border-top: 1px solid rgba(255,255,255,0.08);
}

#allReviewsModal .btn-secondary {
    background: var(--accent-color);
    border: none;
    padding: 8px 22px;
    border-radius: 50px;
}

#allReviewsModal .btn-secondary:hover {
    background: #b58e4f;
}
.testimonials button {
  background-color: var(--accent-color) !important;
  color: #fff;
}

.testimonials a{
  background-color: var(--accent-color) !important;
  color: #fff;
}

</style>



<!-- Testimonials Section -->
<section id="testimonials" class="testimonials section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Testimonials</h2>
    <p>What they're saying about us</p>
    <!-- See All Reviews Button -->
    <button type="button" class="btn" data-bs-toggle="modal" data-bs-target="#allReviewsModal">
      See All Reviews
    </button>
  </div><!-- End Section Title -->

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="swiper init-swiper" data-speed="600" data-delay="5000" data-breakpoints='{ "320": { "slidesPerView": 1, "spaceBetween": 40 }, "1200": { "slidesPerView": 3, "spaceBetween": 20 } }'>
      <script type="application/json" class="swiper-config">
        {
          "loop": true,
          "speed": 600,
          "autoplay": { "delay": 5000 },
          "slidesPerView": "auto",
          "pagination": { "el": ".swiper-pagination", "type": "bullets", "clickable": true },
          "breakpoints": {
            "320": { "slidesPerView": 1, "spaceBetween": 40 },
            "1200": { "slidesPerView": 3, "spaceBetween": 20 }
          }
        }
      </script>

      <div class="swiper-wrapper">
<?php foreach($testimonials as $t): ?>
    <div class="swiper-slide">
        <div class="testimonial-item">
            <p>
                <i class="bi bi-quote quote-icon-left"></i>
                <?= htmlspecialchars($t['message']) ?>
                <i class="bi bi-quote quote-icon-right"></i>
            </p>
            <img src="<?= $t['image'] ? htmlspecialchars($t['image']) : 'assets/img/testimonials/default-user.jpg' ?>" 
            class="testimonial-img" 
            alt="">

            <h3><?= htmlspecialchars($t['name']) ?></h3>
            <h4><?= htmlspecialchars($t['role']) ?></h4>
            <div class="testimonial-stars mt-2">
                <?php for($i=1; $i<=5; $i++): ?>
                    <i class="bi bi-star<?= $i <= $t['rating'] ? '-fill' : '' ?> text-warning"></i>
                <?php endfor; ?>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>



      <div class="swiper-pagination"></div>
    </div>
          <div class="text-center mt-4">
          <?php if (isset($_SESSION['user_id'])): ?>
            <a href="leave-review.php" class="btn">Leave a Review</a>
          <?php else: ?>
            <a href="login.php" class="btn">Leave a Review</a>
          <?php endif; ?>

    </div>

  </div>

</section><!-- /Testimonials Section -->

<!-- All Reviews Modal -->
<div class="modal fade" id="allReviewsModal" tabindex="-1" aria-labelledby="allReviewsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="allReviewsModalLabel">All Reviews</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <!-- Full list of testimonials for modal -->
        <div class="list-group">
          <?php foreach($testimonials as $t): ?>
              <div class="list-group-item">
                  <h6><?= htmlspecialchars($t['name']) ?> <small class="text-muted"><?= htmlspecialchars($t['role']) ?></small></h6>
                  <div class="testimonial-stars mb-1">
                      <?php for($i=1; $i<=5; $i++): ?>
                          <i class="bi bi-star<?= $i <= $t['rating'] ? '-fill' : '' ?> text-warning"></i>
                      <?php endfor; ?>
                  </div>
                  <p><?= htmlspecialchars($t['message']) ?></p>
              </div>
          <?php endforeach; ?>
          </div>


      </div>
    </div>
  </div>
</div>
