<?php
// ===============================
// SECURE SESSION START
// ===============================
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

require_once "connection.php"; // Always load DB safely

// ===============================
// AUTO LOGIN WITH COOKIE
// ===============================

if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_me'])) {

  // Hash stored cookie for comparison
  $cookie_token = $_COOKIE['remember_me'];

  $stmt = $conn->prepare("
        SELECT id, fullname, remember_token 
        FROM users 
        WHERE remember_token IS NOT NULL
    ");
  $stmt->execute();
  $result = $stmt->get_result();

  while ($u = $result->fetch_assoc()) {
    if (password_verify($cookie_token, $u['remember_token'])) {
      // LOG USER IN
      $_SESSION['user_id'] = $u['id'];
      $_SESSION['fullname'] = $u['fullname'];

      // Refresh cookie for another 30 days
      setcookie("remember_me", $cookie_token, time() + (86400 * 30), "/", "", false, true);

      break;
    }
  }
}
?>

<header id="header" class="header fixed-top">

  <!-- TOP BAR -->
  <div class="topbar d-flex align-items-center">
    <div class="container d-flex justify-content-center justify-content-md-between">

      <div class="contact-info d-flex align-items-center">
        <i class="bi bi-envelope d-flex align-items-center">
          <a href="mailto:contact@example.com">contact@example.com</a>
        </i>
        <i class="bi bi-phone d-flex align-items-center ms-4">
          <span>+1 5589 55488 55</span>
        </i>
      </div>

      <div class="languages d-none d-md-flex align-items-center">
        <ul class="d-flex mb-0">
          <li class="me-2"><a href="#" class="active">En </a></li>
          <li><a href="#"> De</a></li>
        </ul>
      </div>

    </div>
  </div>
  <!-- END TOP BAR -->

  <!-- MAIN NAVBAR -->
  <div class="main-navbar">
    <div class="container position-relative d-flex align-items-center justify-content-between">

      <!-- LOGO -->
      <a href="index.php" class="logo d-flex align-items-center me-auto me-xl-0">
        <img src="assets/img/logo.jpeg" alt="Restaurantly Logo">
        <h1 class="sitename">DineAura</h1>
      </a>

      <!-- NAV -->
      <nav id="navmenu" class="navmenu">
        <ul class="d-flex align-items-center mb-0">

          <li><a href="index.php#hero" class="active">Home</a></li>
          <li><a href="index.php#about">About</a></li>
          <li><a href="index.php#menu">Menu</a></li>
          <li><a href="index.php#specials">Specials</a></li>
          <li><a href="index.php#events">Events</a></li>
          <li><a href="index.php#chefs">Chefs</a></li>
          <li><a href="index.php#gallery">Gallery</a></li>

          <li class="dropdown">
            <a href="#"><span>More</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
              <li><a href="index.php#testimonials">Testimonials</a></li>
              <li><a href="#">FAQs</a></li>
              <li><a href="#">Privacy Policy</a></li>
            </ul>
          </li>

          <li><a href="index.php#contact">Contact</a></li>

          <!-- USER AUTH -->
          <?php if (isset($_SESSION['user_id'])): ?>
           <li><a href="profile.php" class="text-success">
    Hello, <?= htmlspecialchars($_SESSION['fullname']); ?>
            </a></li>
          <li><a href="logout.php" class="text-danger">Logout</a></li>

          <?php else: ?>
            <li><a href="login.php">Login</a></li>
            <li><a href="signup.php">Signup</a></li>
          <?php endif; ?>

        </ul>

        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <a class="btn-book-a-table btn-primary" href="index.php#book-a-table">Book a Table</a>

    </div>
  </div>

</header>

<script>
  // Mobile navigation
  document.addEventListener("DOMContentLoaded", () => {
    const toggle = document.querySelector('.mobile-nav-toggle');
    const menu = document.getElementById('navmenu');

    toggle?.addEventListener("click", () => {
      menu.classList.toggle("mobile-nav-active");
    });
  });

  // Scroll effect
  window.addEventListener("scroll", () => {
    document.getElementById("header")
      .classList.toggle("scrolled", window.scrollY > 50);
  });
</script>