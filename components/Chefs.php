<?php
include __DIR__ . '/../connection.php';

$query = "SELECT * FROM chefs ORDER BY id ASC";
$result = $conn->query($query);
?>

<style>
  .chefs .slider_btn {
    background-color: #fff !important;
  }

  /* Pagination bullets */
.swiper-pagination-bullet {
  background-color: #fff !important;
}

.swiper-pagination-bullet-active {
  background-color: #fff !important;
}

.chefs-slider {
  overflow: visible !important;  /* This is the key line */
  position: relative;
}

.chefs-slider .swiper-button-next,
.chefs-slider .swiper-button-prev {
  z-index: 9999 !important;
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
}

.chefs-slider .swiper-button-prev {
  left: 10px;
}
.chefs-slider .swiper-button-next {
  right: 10px;
}


/* Base arrows */
.swiper-button-next,
.swiper-button-prev {
  color: #fff !important;
  fill: #fff !important;
  stroke: #fff !important;
}

/* Arrow icons (actual visible icons) */
.swiper-button-next::after,
.swiper-button-prev::after {
  color: #fff !important;
  font-size: 28px !important;
}

/* When Swiper locks the arrows */
.swiper-button-next.swiper-button-lock,
.swiper-button-prev.swiper-button-lock {
  color: #fff !important;
}

/* When arrows get disabled temporarily */
.swiper-button-disabled {
  opacity: 1 !important;  /* stops disappearing */
  color: #fff !important;
}

/* Disabled arrow icon */
.swiper-button-disabled::after {
  color: #fff !important;
}



</style>

<section id="chefs" class="chefs section">

  <div class="container section-title" data-aos="fade-up">
    <h2>Team</h2>
    <p>Necessitatibus eius consequatur</p>
  </div>

  <div class="container" data-aos="fade-up">
    <div class="swiper chefs-slider">
      <div class="swiper-wrapper">

        <?php while ($row = $result->fetch_assoc()): ?>
          <div class="swiper-slide">
            <div class="member">

              <img src="assets/img/chefs/<?= htmlspecialchars($row['image']) ?>" class="img-fluid"
                alt="<?= htmlspecialchars($row['name']) ?>">

              <div class="member-info">
                <div class="member-info-content">
                  <h4><?= htmlspecialchars($row['name']) ?></h4>
                  <span><?= htmlspecialchars($row['role']) ?></span>
                </div>

                <div class="social">
                  <?php if (!empty($row['twitter'])): ?>
                    <a href="<?= $row['twitter'] ?>"><i class="bi bi-twitter-x"></i></a>
                  <?php endif; ?>

                  <?php if (!empty($row['facebook'])): ?>
                    <a href="<?= $row['facebook'] ?>"><i class="bi bi-facebook"></i></a>
                  <?php endif; ?>

                  <?php if (!empty($row['instagram'])): ?>
                    <a href="<?= $row['instagram'] ?>"><i class="bi bi-instagram"></i></a>
                  <?php endif; ?>

                  <?php if (!empty($row['linkedin'])): ?>
                    <a href="<?= $row['linkedin'] ?>"><i class="bi bi-linkedin"></i></a>
                  <?php endif; ?>
                </div>
              </div>

            </div>
          </div>
        <?php endwhile; ?>
</div>
      <div class="swiper-pagination"></div>
      <div class="swiper-button-prev"></div>
      <div class="swiper-button-next"></div>
      
    </div>


</section>
<script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

<script>
  new Swiper('.chefs-slider', {
    speed: 600,
    loop: true,
    autoplay: {
      delay: 5000,
    },
    slidesPerView: 'auto',
    pagination: {
      el: '.swiper-pagination',
      type: 'bullets',
      clickable: true
    },
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    }
  });
</script>
