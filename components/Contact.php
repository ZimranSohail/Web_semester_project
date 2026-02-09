<?php

?>

<!-- Contact Section -->
<section id="contact" class="contact section py-5">
  <div class="container section-title text-center mb-5" data-aos="fade-up">
    <h2 class="fw-bold">Get In Touch</h2>
    <p class="text-secondary">We're here to help and answer your questions</p>
  </div>

  <div class="container">
    <div class="row gy-5">

      <!-- Contact Info -->
      <div class="col-lg-5">
        <div class="contact-info-wrapper d-flex flex-column gap-4">
          <div class="contact-card p-4 rounded shadow-sm" data-aos="fade-right" data-aos-delay="100">
            <div class="d-flex align-items-start gap-3">
              <i class="bi bi-geo-alt-fill fs-2 text-primary"></i>
              <div>
                <h4 class="mb-1">Our Location</h4>
                <p class="text-light mb-0">A108 Adam Street, New York, NY 535022</p>
              </div>
            </div>
          </div>

          <div class="contact-card p-4 rounded shadow-sm" data-aos="fade-right" data-aos-delay="200">
            <div class="d-flex align-items-start gap-3">
              <i class="bi bi-clock-fill fs-2 text-success"></i>
              <div>
                <h4 class="mb-1">Working Hours</h4>
                <p class="text-light mb-0">Mon – Sat: 11:00 AM - 11:00 PM</p>
              </div>
            </div>
          </div>

          <div class="contact-card p-4 rounded shadow-sm" data-aos="fade-right" data-aos-delay="300">
            <div class="d-flex align-items-start gap-3">
              <i class="bi bi-telephone-fill fs-2 text-danger"></i>
              <div>
                <h4 class="mb-1">Call Us</h4>
                <p class="text-light mb-0">+1 5589 55488 55</p>
              </div>
            </div>
          </div>

          <div class="contact-card p-4 rounded shadow-sm" data-aos="fade-right" data-aos-delay="400">
            <div class="d-flex align-items-start gap-3">
              <i class="bi bi-envelope-fill fs-2 text-warning"></i>
              <div>
                <h4 class="mb-1">Email Us</h4>
                <p class="text-light mb-0">info@example.com</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Map + Form -->
      <div class="col-lg-7">
        <div class="rounded overflow-hidden shadow-sm mb-4" data-aos="fade-left">
          <iframe style="border:0; width:100%; height:250px;" 
                  src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d48389.78314118045!2d-74.006138!3d40.710059!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a22a3bda30d%3A0xb89d1fe6bc499443!2sDowntown%20Conference%20Center!5e0!3m2!1sen!2sus!4v1676961268712!5m2!1sen!2sus"
                  loading="lazy">
          </iframe>
        </div>

        <div class="p-4 rounded shadow-sm" data-aos="fade-left" data-aos-delay="150">
          <?php if (isset($_GET['contact'])): ?>
            <?php if ($_GET['contact'] == 'success'): ?>
              <div class="alert alert-success text-center">
                ✅ Your message has been sent successfully!
              </div>
            <?php elseif ($_GET['contact'] == 'error'): ?>
              <div class="alert alert-danger text-center">
                ❌ Something went wrong. Please try again.
              </div>
            <?php endif; ?>
          <?php endif; ?>

          <form action="./forms/contact.php" method="post" class="php-email-form">


            <div id="form-message"></div>
            <div class="row gy-4">
              <div class="col-md-6">
                <input type="text" name="name" class="form-control form-control-lg text-white" placeholder="Your Name" required="">
              </div>
              <div class="col-md-6">
                <input type="email" name="email" class="form-control form-control-lg text-white" placeholder="Your Email" required="">
              </div>
              <div class="col-md-12">
                <input type="text" name="subject" class="form-control form-control-lg text-white" placeholder="Subject" required="">
              </div>
              <div class="col-md-12 text-white">
                <textarea name="message" rows="5" class="form-control form-control-lg text-white" placeholder="Write your message here..." required=""></textarea>
              </div>
              <div class="col-md-12 text-center">
                <button type="submit" class="btn btn-primary px-5 py-2 mt-2 text-white" style="font-size: 1.1rem;">
                  Send Message
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</section>

<script> document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector(".php-email-form");

  if (form) {
    form.addEventListener("submit", function (e) {
      e.preventDefault();

      const formData = new FormData(form);

      fetch("forms/contact.php", {
        method: "POST",
        body: formData
      })
        .then(res => res.text())
        .then(data => {
          let msg = document.getElementById("form-message");

          if (data.trim() === "OK") {
            msg.innerHTML = "<div class='alert alert-success'>Your message has been sent successfully!</div>";
            form.reset();
          } else {
            msg.innerHTML = "<div class='alert alert-danger'>" + data + "</div>";
          }
        });
    });
    }
});
</script>
