<?php
include "connection.php";

// Fetch data from DB
$query = "SELECT * FROM about_section LIMIT 1";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);
?>

<!-- About Section -->
<section id="about" class="about section" style="background:#1a1a1a; color:#ffffff; padding:100px 0;">

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row gy-5 align-items-center">

      <!-- About Image -->
      <div class="col-lg-6 order-1 order-lg-2">
        <div style="position:relative; overflow:hidden; border-radius:20px; box-shadow:0 10px 30px rgba(255,0,0,0.5);">
          <img src="<?php echo $data['image_path']; ?>" class="img-fluid" alt="About Image" style="transition: transform 0.5s ease;">
          <div style="position:absolute; top:0; left:0; width:100%; height:100%; background:rgba(255,26,26,0.25); mix-blend-mode: multiply;"></div>
        </div>
      </div>

      <!-- About Content -->
      <div class="col-lg-6 order-2 order-lg-1 content">
        
        <h3 style="color:#ff4d4d; font-weight:700; margin-bottom:20px;">
          <?php echo $data['title']; ?>
        </h3>

        <p class="fst-italic" style="color:#ffcccc; font-size:1.1rem;">
          <?php echo $data['subtitle']; ?>
        </p>

        <ul style="list-style:none; padding:0; margin-top:20px; margin-bottom:20px;">
          <li style="margin-bottom:15px; display:flex; align-items:center;">
            <i class="bi bi-check2-all" style="color:#ff1a1a; font-size:1.3rem; margin-right:10px;"></i>
            <span><?php echo $data['feature1']; ?></span>
          </li>

          <li style="margin-bottom:15px; display:flex; align-items:center;">
            <i class="bi bi-check2-all" style="color:#ff1a1a; font-size:1.3rem; margin-right:10px;"></i>
            <span><?php echo $data['feature2']; ?></span>
          </li>

          <li style="margin-bottom:15px; display:flex; align-items:center;">
            <i class="bi bi-check2-all" style="color:#ff1a1a; font-size:1.3rem; margin-right:10px;"></i>
            <span><?php echo $data['feature3']; ?></span>
          </li>
        </ul>

        <p style="color:#ffcccc; font-size:1rem;">
          <?php echo $data['description']; ?>
        </p>

      </div>

    </div>

  </div>

</section>