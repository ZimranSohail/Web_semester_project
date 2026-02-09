<?php
include __DIR__ . "/../connection.php";

// Fetch all events
$events_query = $conn->prepare("SELECT * FROM events ORDER BY id ASC");
$events_query->execute();
$events_result = $events_query->get_result();

$events = [];
while ($row = $events_result->fetch_assoc()) {
    // Convert features string to array
    $row['features'] = explode(',', $row['features']);
    $events[] = $row;
}

// For slider, pick first 3 events
$slider_events = array_slice($events, 0, 10);
?>


  

<!-- Events Section -->
    <!-- Events Section -->
<section id="events" class="events section">
  <img class="slider-bg" src="assets/img/events-bg.jpg" alt="" data-aos="fade-in">

  <div class="container">
    <div class="section-title d-flex justify-content-between align-items-center mb-4" data-aos="fade-up">
      <h2 class="mb-0">Events</h2>
      <a href="#all-events" class="btn btn-sm">View All</a>
    </div>

    <div class="swiper init-swiper" data-aos="fade-up" data-aos-delay="100">
      <script type="application/json" class="swiper-config">
        {
          "loop": true,
          "speed": 600,
          "autoplay": {"delay": 5000},
          "slidesPerView": "auto",
          "pagination": {"el": ".swiper-pagination","type": "bullets","clickable": true}
        }
      </script>
      <div class="swiper-wrapper">
        <?php foreach ($slider_events as $event): ?>
          <div class="swiper-slide">
            <div class="row gy-4 event-item">
              <div class="col-lg-6">
                <img src="<?= htmlspecialchars($event['image']) ?>" class="img-fluid" alt="">
              </div>
              <div class="col-lg-6 pt-4 pt-lg-0 content">
                <h3><?= htmlspecialchars($event['title']) ?></h3>
                <div class="price"><p><span>$<?= htmlspecialchars($event['price']) ?></span></p></div>
                <p class="fst-italic"><?= htmlspecialchars($event['description']) ?></p>
                <ul>
                  <?php foreach ($event['features'] as $feature): ?>
                    <li><i class="bi bi-check2-circle"></i> <span><?= htmlspecialchars($feature) ?></span></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="swiper-pagination"></div>
    </div>
  </div>
</section>

<!-- Full Events List -->
<section id="all-events" class="section mt-5">
  <div class="container" data-aos="fade-up">
    <h2 class="mb-4">All Event Types</h2>
    <div class="row">

      <?php foreach ($events as $event): ?>
        <div class="col-md-6 col-lg-4 mb-4">
          <div class="card">
            <img src="<?= htmlspecialchars($event['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($event['title']) ?> "  onerror="this.remove();">
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($event['title']) ?></h5>
              <p class="card-text"><strong>Price:</strong> $<?= htmlspecialchars($event['price']) ?></p>
              <p class="card-text description-short"><?= htmlspecialchars($event['description']) ?></p>
              <a href="javascript:void(0);" class="read-more">Read More</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>

    </div>
  </div>
</section>


