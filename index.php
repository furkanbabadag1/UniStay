<?php require_once 'includes/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'includes/head.php'; ?>
  <meta name="description" content="UniStay Maribor - Discover the best student dormitories in Maribor with real ratings from fellow students. Find your perfect student home today.">
  <title>UniStay Maribor - Find Your Perfect Student Home</title>
</head>
<body>

  <!-- ===== NAVBAR ===== -->
  <?php include 'includes/navbar.php'; ?>

  <main>
    <!-- ===== HERO SECTION ===== -->
    <section class="hero-section" id="hero">
      <div class="container">
        <h1 class="hero-title">Find Your Perfect<br>Student Home in Maribor</h1>
        <p class="hero-subtitle">Discover the best student dormitories with real ratings from fellow students</p>
      </div>
    </section>

    <!-- ===== DORMS GRID ===== -->
    <section class="page-section py-5" id="dorms">
      <div class="container">
        <hgroup class="mb-4">
          <h2 class="section-title">Popular Dormitories</h2>
          <p class="section-subtitle">Rated by students, for students</p>
        </hgroup>

        <div class="row g-4">
          <?php
          // Fetch dormitories with overall + detailed average ratings
          try {
              $stmt = $pdo->query("
                  SELECT d.*,
                         COALESCE(AVG(r.overall_rating), 0) AS avg_rating,
                         COUNT(r.id) AS review_count,
                         COALESCE(AVG(r.cleanliness), 0) AS avg_cleanliness,
                         COALESCE(AVG(r.internet), 0) AS avg_internet,
                         COALESCE(AVG(r.physical_conditions), 0) AS avg_physical,
                         COALESCE(AVG(r.location), 0) AS avg_location
                  FROM dormitories d
                  LEFT JOIN ratings r ON d.id = r.dormitory_id
                  GROUP BY d.id
                  ORDER BY avg_rating DESC
              ");
              $dorms = $stmt->fetchAll();
          } catch (PDOException $e) {
              $dorms = [];
          }

          if (!empty($dorms)):
              foreach ($dorms as $dorm):
                  $slug = strtolower(str_replace(' ', '-', $dorm['name']));
                  $amenities = json_decode($dorm['amenities'], true) ?: [];
                  $avgRating = round($dorm['avg_rating'], 1);
          ?>
          <div class="col-12 col-md-6 col-lg-4">
            <article class="dorm-card fade-in-up" id="dorm-<?= htmlspecialchars($slug) ?>"
                     style="cursor:pointer;"
                     data-bs-toggle="modal"
                     data-bs-target="#dormModal"
                     data-name="<?= htmlspecialchars($dorm['name']) ?>"
                     data-location="<?= htmlspecialchars($dorm['location']) ?>"
                     data-price="<?= htmlspecialchars($dorm['price_per_month']) ?>"
                     data-rating="<?= $avgRating ?>"
                     data-reviews="<?= (int)$dorm['review_count'] ?>"
                     data-cleanliness="<?= round($dorm['avg_cleanliness'], 1) ?>"
                     data-internet="<?= round($dorm['avg_internet'], 1) ?>"
                     data-physical="<?= round($dorm['avg_physical'], 1) ?>"
                     data-location-rating="<?= round($dorm['avg_location'], 1) ?>"
                     data-amenities="<?= htmlspecialchars(json_encode($amenities)) ?>"
                     data-image="<?= htmlspecialchars($dorm['image_url']) ?>">
              <figure class="dorm-card-img mb-0">
                <img src="<?= htmlspecialchars($dorm['image_url']) ?>"
                     alt="<?= htmlspecialchars($dorm['name']) ?> dormitory" loading="lazy">
              </figure>
              <div class="dorm-card-body">
                <div class="d-flex justify-content-between align-items-start mb-1">
                  <h3 class="dorm-card-title"><?= htmlspecialchars($dorm['name']) ?></h3>
                  <span class="price-badge">&euro;<?= htmlspecialchars($dorm['price_per_month']) ?>/mo</span>
                </div>
                <p class="dorm-card-location">
                  <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($dorm['location']) ?>
                </p>
                <div class="dorm-card-rating">
                  <i class="bi bi-star-fill text-warning"></i>
                  <span class="rating-value"><?= $avgRating > 0 ? $avgRating : 'N/A' ?></span>
                  <span class="review-count">(<?= (int)$dorm['review_count'] ?> reviews)</span>
                </div>
                <div class="dorm-card-amenities">
                  <?php
                  $iconMap = [
                      'WiFi' => 'bi-wifi',
                      'Gym' => 'bi-dribbble',
                      'Study Room' => 'bi-book',
                      'Cafeteria' => 'bi-cup-hot',
                      'Laundry' => 'bi-water',
                      'Garden' => 'bi-tree',
                      'Rooftop' => 'bi-building',
                  ];
                  foreach ($amenities as $amenity):
                      $icon = $iconMap[$amenity] ?? 'bi-check-circle';
                  ?>
                  <span class="amenity-badge"><i class="bi <?= $icon ?>"></i> <?= htmlspecialchars($amenity) ?></span>
                  <?php endforeach; ?>
                </div>
              </div>
            </article>
          </div>
          <?php
              endforeach;
          else:
          ?>
          <div class="col-12">
            <p class="text-center text-muted">No dormitories found. Please check back later.</p>
          </div>
          <?php endif; ?>

        </div>
      </div>
    </section>
  </main>

  <!-- ===== DORM DETAIL MODAL ===== -->
  <div class="modal fade" id="dormModal" tabindex="-1" aria-labelledby="dormModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content dorm-modal-content">
        <button type="button" class="btn-close btn-close-white dorm-modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="dorm-modal-body">
          <div class="dorm-modal-ratings-centered">
            <div class="rating-group">
              <h3 class="rating-title">Cleanliness Rating:</h3>
              <div class="star-display" id="stars-cleanliness"></div>
            </div>
            <div class="rating-group">
              <h3 class="rating-title">Internet Reliability:</h3>
              <div class="star-display" id="stars-internet"></div>
            </div>
            <div class="rating-group">
              <h3 class="rating-title">Physical Conditions:</h3>
              <div class="star-display" id="stars-physical"></div>
            </div>
            <div class="rating-group">
              <h3 class="rating-title">Location:</h3>
              <div class="star-display" id="stars-location"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ===== FOOTER ===== -->
  <?php include 'includes/footer.php'; ?>

  <script>
    // Populate modal when a dorm card is clicked
    document.getElementById('dormModal').addEventListener('show.bs.modal', function (event) {
      var card = event.relatedTarget;

      // Detailed rating stars
      var categories = ['cleanliness', 'internet', 'physical', 'location'];
      var dataKeys = ['cleanliness', 'internet', 'physical', 'locationRating'];
      categories.forEach(function (cat, i) {
        var val = parseFloat(card.dataset[dataKeys[i]]) || 0;
        var roundedVal = Math.round(val);
        var starHtml = '';
        for (var j = 1; j <= 5; j++) {
          if (j <= roundedVal) {
             starHtml += '<i class="bi bi-star-fill" style="color: #60a5fa; font-size: 2rem; margin-right: 0.2rem;"></i>';
          } else {
             starHtml += '<i class="bi bi-star-fill" style="color: #475569; font-size: 2rem; margin-right: 0.2rem;"></i>';
          }
        }
        document.getElementById('stars-' + cat).innerHTML = starHtml;
      });
    });
  </script>
</body>
</html>
