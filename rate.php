<?php
require_once 'includes/db.php';

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accommodationName = trim($_POST['accommodationName'] ?? '');
    $monthlyRent = (int)($_POST['monthlyRent'] ?? 0);
    $cleanliness = (int)($_POST['cleanliness'] ?? 0);
    $internet = (int)($_POST['internet'] ?? 0);
    $physical = (int)($_POST['physical'] ?? 0);
    $location = (int)($_POST['location'] ?? 0);
    $prosAndCons = trim($_POST['prosAndCons'] ?? '');

    if ($accommodationName && $monthlyRent > 0 && $cleanliness && $internet && $physical && $location && $prosAndCons) {
        try {
            $stmt = $pdo->prepare("SELECT id FROM dormitories WHERE name = ?");
            $stmt->execute([$accommodationName]);
            $dorm = $stmt->fetch();
            $dormId = $dorm ? $dorm['id'] : null;

            $overall = round(($cleanliness + $internet + $physical + $location) / 4, 1);

            $stmt = $pdo->prepare("INSERT INTO ratings (dormitory_id, accommodation_name, monthly_rent, cleanliness, internet, physical_conditions, location, overall_rating, pros_cons) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$dormId, $accommodationName, $monthlyRent, $cleanliness, $internet, $physical, $location, $overall, $prosAndCons]);
            $success = true;
        } catch (PDOException $e) { $error = 'Submission failed. Please try again.'; }
    } else { $error = 'Please fill in all required fields and select all ratings.'; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'includes/head.php'; ?>
  <meta name="description" content="Rate your student dormitory experience in Maribor.">
  <title>Rate Your Stay - UniStay Maribor</title>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>
  <main class="page-section py-5">
    <div class="container" style="max-width: 720px;">
      <hgroup class="mb-4">
        <h1 class="section-title">Rate Your Stay</h1>
        <p class="section-subtitle">Share your experience to help fellow students</p>
      </hgroup>

      <?php if ($success): ?>
      <div class="success-card" id="rate-success">
        <div class="success-icon"><i class="bi bi-check-lg"></i></div>
        <h2 class="success-title">Thank You!</h2>
        <p class="success-text">Your rating has been submitted successfully.</p>
        <a href="rate.php" class="btn-submit mt-3" style="text-decoration:none;display:inline-block;">Submit Another</a>
      </div>
      <?php else: ?>

      <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

      <section class="info-card" id="rate-form-card">
        <div class="card-header">
          <h2 class="card-title h5 mb-1">Submit Your Rating</h2>
          <p class="card-subtitle mb-0">Help other students make informed decisions</p>
        </div>
        <div class="card-body">
          <form id="rate-form" class="form-section" method="POST" action="rate.php">
            <div class="mb-4">
              <label for="accommodationName" class="form-label">Name of Accommodation:</label>
              <input type="text" class="form-control" id="accommodationName" name="accommodationName" placeholder="Enter accommodation name" required>
            </div>
            <div class="mb-4">
              <label for="monthlyRent" class="form-label">Monthly Rent (&euro;):</label>
              <input type="number" class="form-control" id="monthlyRent" name="monthlyRent" placeholder="e.g., 350" required>
            </div>

            <!-- Star Ratings with hidden inputs -->
            <div class="mb-4">
              <label class="form-label">Cleanliness Rating:</label>
              <input type="hidden" name="cleanliness" id="cleanliness-input" value="0">
              <div class="star-rating" id="stars-cleanliness" data-value="0" data-input="cleanliness-input">
                <button type="button" class="star" data-star="1"><i class="bi bi-star-fill"></i></button>
                <button type="button" class="star" data-star="2"><i class="bi bi-star-fill"></i></button>
                <button type="button" class="star" data-star="3"><i class="bi bi-star-fill"></i></button>
                <button type="button" class="star" data-star="4"><i class="bi bi-star-fill"></i></button>
                <button type="button" class="star" data-star="5"><i class="bi bi-star-fill"></i></button>
              </div>
            </div>
            <div class="mb-4">
              <label class="form-label">Internet Reliability:</label>
              <input type="hidden" name="internet" id="internet-input" value="0">
              <div class="star-rating" id="stars-internet" data-value="0" data-input="internet-input">
                <button type="button" class="star" data-star="1"><i class="bi bi-star-fill"></i></button>
                <button type="button" class="star" data-star="2"><i class="bi bi-star-fill"></i></button>
                <button type="button" class="star" data-star="3"><i class="bi bi-star-fill"></i></button>
                <button type="button" class="star" data-star="4"><i class="bi bi-star-fill"></i></button>
                <button type="button" class="star" data-star="5"><i class="bi bi-star-fill"></i></button>
              </div>
            </div>
            <div class="mb-4">
              <label class="form-label">Physical Conditions:</label>
              <input type="hidden" name="physical" id="physical-input" value="0">
              <div class="star-rating" id="stars-physical" data-value="0" data-input="physical-input">
                <button type="button" class="star" data-star="1"><i class="bi bi-star-fill"></i></button>
                <button type="button" class="star" data-star="2"><i class="bi bi-star-fill"></i></button>
                <button type="button" class="star" data-star="3"><i class="bi bi-star-fill"></i></button>
                <button type="button" class="star" data-star="4"><i class="bi bi-star-fill"></i></button>
                <button type="button" class="star" data-star="5"><i class="bi bi-star-fill"></i></button>
              </div>
            </div>
            <div class="mb-4">
              <label class="form-label">Location:</label>
              <input type="hidden" name="location" id="location-input" value="0">
              <div class="star-rating" id="stars-location" data-value="0" data-input="location-input">
                <button type="button" class="star" data-star="1"><i class="bi bi-star-fill"></i></button>
                <button type="button" class="star" data-star="2"><i class="bi bi-star-fill"></i></button>
                <button type="button" class="star" data-star="3"><i class="bi bi-star-fill"></i></button>
                <button type="button" class="star" data-star="4"><i class="bi bi-star-fill"></i></button>
                <button type="button" class="star" data-star="5"><i class="bi bi-star-fill"></i></button>
              </div>
            </div>

            <div class="mb-4">
              <label for="prosAndCons" class="form-label">Pros and Cons:</label>
              <textarea class="form-control" id="prosAndCons" name="prosAndCons" rows="4" placeholder="Share what you liked and what could be improved..." required></textarea>
            </div>

            <button type="submit" class="btn-submit" id="submit-rating-btn" disabled>Submit</button>
          </form>
        </div>
      </section>
      <?php endif; ?>
    </div>
  </main>
  <?php include 'includes/footer.php'; ?>

  <script>
    (function () {
      var ratingGroups = document.querySelectorAll(".star-rating");
      var submitBtn = document.getElementById("submit-rating-btn");
      if (!submitBtn) return;

      ratingGroups.forEach(function (group) {
        var stars = group.querySelectorAll(".star");
        var hiddenId = group.dataset.input;

        function updateStars(val, isHover) {
          stars.forEach(function (s) {
            var sv = parseInt(s.dataset.star);
            if (sv <= val) s.classList.add(isHover ? "hovered" : "filled");
            else s.classList.remove(isHover ? "hovered" : "filled");
          });
        }

        stars.forEach(function (star) {
          star.addEventListener("click", function () {
            group.dataset.value = star.dataset.star;
            if (hiddenId) document.getElementById(hiddenId).value = star.dataset.star;
            updateStars(parseInt(star.dataset.star), false);
            checkSubmit();
          });
          star.addEventListener("mouseenter", function () {
            updateStars(parseInt(star.dataset.star), true);
          });
          star.addEventListener("mouseleave", function () {
            stars.forEach(function (s) { s.classList.remove("hovered"); });
          });
        });
      });

      function checkSubmit() {
        var allRated = true;
        ratingGroups.forEach(function (g) {
          if (parseInt(g.dataset.value) === 0) allRated = false;
        });
        submitBtn.disabled = !allRated;
      }
    })();
  </script>
</body>
</html>
