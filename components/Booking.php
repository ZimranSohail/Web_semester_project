<?php echo "<!-- BOOKING SECTION LOADED -->"; ?>

<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include __DIR__ . "/../connection.php";

$user = null;
if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    $q = $conn->query("SELECT fullname, email, phone FROM users WHERE id=$uid");
    $user = $q->fetch_assoc();
}
?>

<span id="book-a-table-anchor" style="position: relative; top: -120px;"></span>

<section id="book-a-table" class="book-a-table section">

  <div class="container section-title d-flex justify-content-between align-items-center" data-aos="fade-up">
    <div>
      <h2>RESERVATION</h2>
      <p>Book a Table</p>
    </div>
  </div>

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <form id="reservationForm" onsubmit="return false;">

      <div class="row gy-4">

        <div class="col-lg-4 col-md-6">
          <input type="text" name="name" class="form-control"
            value="<?= $user ? htmlspecialchars($user['fullname']) : '' ?>"
            placeholder="Your Name"
            <?= $user ? 'readonly' : 'required' ?>>
        </div>

        <div class="col-lg-4 col-md-6">
          <input type="email" name="email" class="form-control"
            value="<?= $user ? htmlspecialchars($user['email']) : '' ?>"
            placeholder="Your Email"
            <?= $user ? 'readonly' : 'required' ?>>
        </div>

        <div class="col-lg-4 col-md-6">
          <input type="text" name="phone" class="form-control"
            value="<?= $user ? htmlspecialchars($user['phone']) : '' ?>"
            placeholder="Your Phone"
            <?= $user ? 'readonly' : 'required' ?>>
        </div>

        <div class="col-lg-4 col-md-6">
          <input type="date" name="date" class="form-control" required>
        </div>

        <div class="col-lg-4 col-md-6">
          <input type="time" name="time" class="form-control" required>
        </div>

        <div class="col-lg-4 col-md-6">
          <input type="number" name="people" class="form-control" placeholder="# of People" required>
        </div>

        <div class="form-check mt-3">
          <input type="checkbox" name="flexible_time" class="form-check-input" id="flexible_time">
          <label class="form-check-label" for="flexible_time">I am flexible with the booking time</label>
        </div>

        <div class="col-lg-4 col-md-6 mt-3">
          <select name="seating" class="form-control">
            <option disabled selected>Preferred Seating</option>
            <option value="indoor">Indoor</option>
            <option value="outdoor">Outdoor / Patio</option>
            <option value="private">Private Room</option>
          </select>
        </div>

        <div class="form-group mt-3">
          <textarea name="special_requests" class="form-control" rows="3"
            placeholder="Any special requests?"></textarea>
        </div>

      </div>

      <div class="form-group mt-3">
        <textarea name="message" class="form-control" rows="5" placeholder="Message"></textarea>
      </div>

      <div class="text-center mt-3">
        <div class="loading" style="display:none;">Loading...</div>
        <div class="error-message" style="display:none;"></div>
        <div class="sent-message" style="display:none;"></div>
        <button id="reserveBtn" type="submit">Book a Table</button>
      </div>

    </form>
  </div>
</section>

<!-- EMBEDDED CSS (your red/black style) -->
<style>
#book-a-table {
    padding: 50px 0;
    background-color: #000; /* Black background */
    color: #fff;
    font-family: 'Arial', sans-serif;
}

#book-a-table .section-title h2 {
    font-size: 32px;
    font-weight: bold;
    color: #ff0000; /* Red title */
    margin-bottom: 5px;
}

#book-a-table .section-title p {
    font-size: 18px;
    color: #fff;
}

#book-a-table .form-control {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ff0000; /* Red border */
    border-radius: 5px;
    font-size: 14px;
    margin-bottom: 15px;
    background-color: #111; /* Dark input background */
    color: #fff; /* White text */
    box-sizing: border-box;
}

#book-a-table .form-control:focus {
    border-color: #ff0000;
    outline: none;
    box-shadow: 0 0 5px rgba(255,0,0,0.5);
}

#book-a-table .btn {
    background-color: #ff0000; /* Red button */
    color: #fff;
    padding: 12px 25px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
}

#book-a-table .btn:hover {
    background-color: #cc0000;
}

#book-a-table .form-check-label {
    color: #fff;
    font-size: 14px;
}

#book-a-table .loading {
    color: #ff0; /* yellow loading text */
}

#book-a-table .error-message {
    color: #ff0000; /* red error */
    background-color: #330000;
    padding: 8px;
    border-radius: 5px;
    display: block;
}

#book-a-table .sent-message {
    color: #00ff00; /* green success */
    background-color: #003300;
    padding: 8px;
    border-radius: 5px;
    margin-bottom: 10px;
    display: block;
}

#book-a-table #reserveBtn {
    background-color: #ff0000; /* Red background */
    color: #fff; /* White text */
    padding: 12px 25px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    transition: background 0.3s ease;
    margin-top: 5px;
}

#book-a-table #reserveBtn:hover {
    background-color: #cc0000; /* Darker red on hover */
}

#book-a-table textarea {
    background-color: #000; /* Black background */
    color: #fff; /* White text */
    border: 1px solid #ff0000; /* Red border */
    padding: 10px;
    border-radius: 5px;
    resize: none;
}

#book-a-table textarea::placeholder {
    color: #fff; /* White placeholder text */
    opacity: 0.7; /* Slightly dimmed */
}

</style>

<!-- JAVASCRIPT FIX (runs only once) -->
<script id="reservationScript">
(function(){

  const el = document.getElementById("reservationScript");
  if (el.dataset.loaded === "1") return;
  el.dataset.loaded = "1";

  const form = document.getElementById("reservationForm");
  const btn = document.getElementById("reserveBtn");
  const loading = form.querySelector(".loading");
  const error = form.querySelector(".error-message");
  const success = form.querySelector(".sent-message");

  const FORM_URL = "forms/book-a-table.php";

  form.addEventListener("submit", function(){
      btn.disabled = true;
      loading.style.display = "block";
      error.style.display = "none";
      success.style.display = "none";

      fetch(FORM_URL, {
        method: "POST",
        body: new FormData(form)
      })
      .then(res => res.json())
      .then(data => {
          loading.style.display = "none";
          btn.disabled = false;

          if (data.success) {
              success.textContent = data.message;
              success.style.display = "block";
              form.reset();
          } else {
              error.textContent = data.message;
              error.style.display = "block";
          }
      })
      .catch(()=>{
          loading.style.display = "none";
          btn.disabled = false;
          error.textContent = "An error occurred.";
          error.style.display = "block";
      });
  });

})();
</script>
