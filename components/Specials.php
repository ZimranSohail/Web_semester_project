<?php
include __DIR__ . "/../connection.php"; 

// Get current day (monday, tuesday, ...)
$day = strtolower(date('l'));

// Fetch ALL specials for today
$all_specials_query = $conn->prepare(
    "SELECT * FROM specials WHERE day = ? ORDER BY id ASC"
);
$all_specials_query->bind_param("s", $day);
$all_specials_query->execute();
$all_specials_result = $all_specials_query->get_result();

// Store results in array
$all_specials = [];
while ($row = $all_specials_result->fetch_assoc()) {
    $all_specials[] = $row;
}

// First 5 specials for the tab section
$tab_specials = array_slice($all_specials, 0, 5);
?>
<style>
  /* Dark Restaurantly Modal */
  #viewAllModal .modal-content {
    background: #0c0b09 !important;
    color: #fff;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 12px;
    box-shadow: 0 0 25px rgba(0, 0, 0, 0.6);
  }

  /* Modal Header */
  #viewAllModal .modal-header {
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  }

  #viewAllModal .modal-title {
    font-family: "Playfair Display", serif;
    font-weight: 700;
    color: var(--accent-color);
  }

  /* Close button */
  #viewAllModal .btn-close {
    filter: invert(1);
  }

  /* Cards inside modal */
  #viewAllModal .card {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    overflow: hidden;
    transition: 0.3s;
  }

  #viewAllModal .card:hover {
    transform: translateY(-4px);
    box-shadow: 0 0 18px rgba(0, 0, 0, 0.4);
  }

  #viewAllModal .card-img-top {
    height: 180px;
    object-fit: cover;
  }

  #viewAllModal .card-title {
    color: var(--accent-color);
    font-family: "Playfair Display", serif;
    font-weight: 600;
    font-size: 20px;
  }

  #viewAllModal .card-text {
    color: #ddd;
  }

  /* Footer */
  #viewAllModal .modal-footer {
    border-top: 1px solid rgba(255, 255, 255, 0.08);
  }

  #viewAllModal .btn-secondary {
    background: var(--accent-color);
    border: none;
    color: #fff;
    padding: 8px 22px;
    border-radius: 50px;
  }

  #viewAllModal .btn-secondary:hover {
    background: #b58e4f;
    color: #fff;
  }
</style>




<!-- Specials Section -->
<section id="specials" class="specials section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Specials</h2>
    <p>Check Our Specials</p>
    <div class="mt-4">
      <button type="button" class="btn" data-bs-toggle="modal" data-bs-target="#viewAllModal">
        View All
      </button>
    </div>
  </div>

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row">
      <div class="col-lg-3">
        <ul class="nav nav-tabs flex-column">

          <?php foreach ($tab_specials as $index => $s): ?>
            <li class="nav-item">
              <a class="nav-link <?= $index === 0 ? 'active show' : '' ?>"
                 data-bs-toggle="tab"
                 href="#specials-tab-<?= $index+1 ?>">
                <?= htmlspecialchars($s['title']) ?>
              </a>
            </li>
          <?php endforeach; ?>

        </ul>
      </div>

      <div class="col-lg-9 mt-4 mt-lg-0">
        <div class="tab-content">

          <?php foreach ($tab_specials as $index => $s): ?>
            <div class="tab-pane <?= $index === 0 ? 'active show' : '' ?>"
                 id="specials-tab-<?= $index+1 ?>">
              <div class="row">
                <div class="col-lg-8 details order-2 order-lg-1">
                  <h3><?= htmlspecialchars($s['title']) ?></h3>
                  <p class="fst-italic"><?= htmlspecialchars($s['subtitle']) ?></p>
                  <p><?= htmlspecialchars($s['description']) ?></p>
                </div>
                <div class="col-lg-4 text-center order-1 order-lg-2">
                  <img src="<?= htmlspecialchars($s['image']) ?>" 
                       alt="" class="img-fluid">
                </div>
              </div>
            </div>
          <?php endforeach; ?>

        </div>
      </div>
    </div>

  </div>

</section>


<!-- View All Modal -->
<div class="modal fade" id="viewAllModal" tabindex="-1" aria-labelledby="viewAllModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="viewAllModalLabel">All Specials for Today</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <div class="row">
          <?php foreach ($all_specials as $s): ?>
            <div class="col-md-6 mb-3">
              <div class="card">
                <img src="<?= htmlspecialchars($s['image']) ?>" 
                     class="card-img-top" alt="">
                <div class="card-body">
                  <h5 class="card-title"><?= htmlspecialchars($s['title']) ?></h5>
                  <p class="card-text"><?= htmlspecialchars($s['subtitle']) ?></p>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div> 