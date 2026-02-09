<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Leave a Review - Restaurant</title>
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/main.css" rel="stylesheet">
  

</head>
<body>

  <!-- Header can be included if you have a header.php -->
 <div>
  <?php include 'header.php'; ?>
</div>
  <section id="leave-review" class="leave-review section py-5">
    <div class="container" data-aos="fade-up">
      <div class="section-title text-center mb-3">
        <h2>Leave a Review</h2>
        <p>We’d love to hear your thoughts!</p>
      </div>

      <div class="row justify-content-center">
        <div class="col-lg-8">
          <form action="forms/submit-review.php" method="post" enctype="multipart/form-data" class="php-email-form">
            
            <!-- Name & Email -->
                    <div class="row g-3">
            <!-- Name -->
            <div class="col-md-4">
              <input type="text" name="name" class="form-control" placeholder="Your Name" required>
            </div>

            <!-- Email -->
            <div class="col-md-4">
              <input type="email" name="email" class="form-control" placeholder="Your Email" required>
            </div>

            <!-- Phone -->
            <div class="col-md-4">
              <input type="tel" name="phone" class="form-control" placeholder="Your Phone" required>
            </div>
          </div>

            

            <!-- Rating -->
            <!-- Star Rating -->
            <div class="mb-3">
              <label class="form-label" for="rating">Your Rating</label>
              <div class="gm-star-rating" tabindex="0" role="radiogroup" aria-label="Star rating">
                <span class="star" data-value="5" role="radio" aria-checked="false" aria-label="5 stars">★</span>
                <span class="star" data-value="4" role="radio" aria-checked="false" aria-label="4 stars">★</span>
                <span class="star" data-value="3" role="radio" aria-checked="false" aria-label="3 stars">★</span>
                <span class="star" data-value="2" role="radio" aria-checked="false" aria-label="2 stars">★</span>
                <span class="star" data-value="1" role="radio" aria-checked="false" aria-label="1 star">★</span>
              </div>
              <!-- hidden input to submit rating -->
              <input type="hidden" name="rating" id="rating-input" value="">
            </div>


            <!-- Review Text -->
            <div class="mt-3">
              <textarea name="review" class="form-control" rows="5" placeholder="Write your review..." required></textarea>
            </div>

            <!-- How did you hear about us -->
            <div class="mt-3">
              <select name="source" class="form-select" required>
                <option value="">How did you hear about us?</option>
                <option value="friends">Friends/Family</option>
                <option value="social">Social Media</option>
                <option value="search">Search Engine</option>
                <option value="walkin">Walk-in / Passed By</option>
                <option value="other">Other</option>
              </select>
            </div>


             <div class="mt-3">
            <label for="photo" class="form-label">Upload your photo (optional)</label>
            <input type="file" name="photo" class="form-control" accept="image/*">
        </div>

            <!-- Submit -->
            <div class="text-center mt-4">
              <div class="loading">Loading</div>
              <div class="error-message"></div>
              <div class="sent-message">Thank you! Your review has been submitted.</div>
              <button type="submit" class="btn btn-primary btn-lg">Submit Review</button>
            </div>

          </form>
        </div>
      </div>
    </div>
  </section>

  <?php include 'footer.php'; ?>

  <script src="assets/js/main.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
  document.addEventListener("DOMContentLoaded", function() {
  const stars = document.querySelectorAll('.gm-star-rating .star');
  const ratingInput = document.getElementById('rating-input');
  let currentRating = 0;

  function setStars(rating) {
    stars.forEach(star => {
      const val = Number(star.dataset.value);
      star.classList.toggle('filled', val <= rating);
      star.setAttribute('aria-checked', val === rating ? 'true' : 'false');
    });
  }

  stars.forEach(star => {
    star.addEventListener('mouseenter', () => {
      const hoverVal = Number(star.dataset.value);
      stars.forEach(s =>
        s.classList.toggle('hover', Number(s.dataset.value) <= hoverVal)
      );

    });


    star.addEventListener('mouseleave', () => {
    stars.forEach(s => s.classList.remove('hover'));
  setStars(currentRating);
    });

    star.addEventListener('click', () => {
    currentRating = Number(star.dataset.value);
  ratingInput.value = currentRating;
  setStars(currentRating);
    });
  });

  // Keyboard navigation: left/right arrows
  const container = document.querySelector('.gm-star-rating');
  container.addEventListener('keydown', (e) => {
    const max = stars.length;
  if (e.key === 'ArrowLeft') {
    e.preventDefault();
  currentRating = Math.max(1, currentRating - 1 || 1);
    } else if (e.key === 'ArrowRight') {
    e.preventDefault();
  currentRating = Math.min(max, currentRating + 1);
    } else if (e.key === 'Home') {
    e.preventDefault();
  currentRating = 1;
    } else if (e.key === 'End') {
    e.preventDefault();
  currentRating = max;
    }
  ratingInput.value = currentRating;
  setStars(currentRating);
  });

  // Optional: set default 5 stars
  // currentRating = 5; ratingInput.value = 5; setStars(5);
});

</script>

</body>
</html>
