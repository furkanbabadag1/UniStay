<?php require_once 'includes/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'includes/head.php'; ?>
  <meta name="description" content="Read real student reviews and experiences from dormitories in Maribor. Filter by rating and search by dorm name.">
  <title>Student Stays &amp; Reviews - UniStay Maribor</title>
</head>
<body>

  <!-- ===== NAVBAR ===== -->
  <?php include 'includes/navbar.php'; ?>

  <main class="page-section py-5">
    <div class="container">
      <hgroup class="mb-4">
        <h1 class="section-title">Student Stays &amp; Reviews</h1>
        <p class="section-subtitle">Real experiences from students living in Maribor</p>
      </hgroup>

      <!-- ===== FILTERS ===== -->
      <section class="filter-bar form-section" id="filters">
        <div class="filter-search">
          <input type="text" class="form-control" id="search-input"
                 placeholder="Search by dorm name, location, or student...">
        </div>
        <div class="filter-select">
          <select class="form-select" id="rating-filter">
            <option value="all">All Ratings</option>
            <option value="5">5 Stars</option>
            <option value="4">4+ Stars</option>
            <option value="3">3+ Stars</option>
          </select>
        </div>
      </section>

      <?php
      // Fetch stays / reviews from database
      try {
          $stmt = $pdo->query("
              SELECT s.*, d.name AS dorm_name, d.location AS dorm_location
              FROM stays s
              JOIN dormitories d ON s.dormitory_id = d.id
              ORDER BY s.created_at DESC
          ");
          $stays = $stmt->fetchAll();
      } catch (PDOException $e) {
          $stays = [];
      }
      ?>

      <p class="results-count" id="results-count">Showing <?= count($stays) ?> stays</p>

      <!-- ===== STAYS LIST ===== -->
      <section id="stays-list" class="d-flex flex-column gap-4">

        <?php foreach ($stays as $stay):
            $searchData = strtolower($stay['dorm_name'] . ' ' . $stay['dorm_location'] . ' ' . $stay['student_name']);
        ?>
        <article class="stay-card" data-rating="<?= htmlspecialchars($stay['rating']) ?>" data-search="<?= htmlspecialchars($searchData) ?>">
          <div class="stay-card-header">
            <div>
              <h2 class="stay-card-title"><?= htmlspecialchars($stay['dorm_name']) ?></h2>
              <p class="stay-card-location mb-0"><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($stay['dorm_location']) ?></p>
            </div>
            <div class="stay-rating-badge">
              <i class="bi bi-star-fill"></i> <?= htmlspecialchars($stay['rating']) ?>
            </div>
          </div>
          <p class="stay-card-review">"<?= htmlspecialchars($stay['review_text']) ?>"</p>
          <div class="stay-card-meta">
            <span class="meta-item"><i class="bi bi-person"></i> <?= htmlspecialchars($stay['student_name']) ?></span>
            <span class="meta-item"><i class="bi bi-calendar3"></i> <?= htmlspecialchars($stay['semester']) ?></span>
            <span class="meta-badge"><?= date('n/j/Y', strtotime($stay['created_at'])) ?></span>
          </div>
        </article>
        <?php endforeach; ?>

      </section>

      <div class="no-results" id="no-results" style="display:none;">
        No stays found matching your criteria.
      </div>
    </div>
  </main>

  <!-- ===== FOOTER ===== -->
  <?php include 'includes/footer.php'; ?>

  <script>
    // Stays page filter logic
    (function () {
      const searchInput = document.getElementById("search-input");
      const ratingFilter = document.getElementById("rating-filter");
      const staysList = document.getElementById("stays-list");
      const resultsCount = document.getElementById("results-count");
      const noResults = document.getElementById("no-results");
      const cards = staysList.querySelectorAll(".stay-card");

      function filterStays() {
        const query = searchInput.value.toLowerCase().trim();
        const ratingVal = ratingFilter.value;
        let visible = 0;

        cards.forEach(function (card) {
          const search = card.dataset.search;
          const rating = parseFloat(card.dataset.rating);
          let show = true;

          if (query && !search.includes(query)) show = false;

          if (ratingVal === "5" && rating !== 5) show = false;
          else if (ratingVal === "4" && rating < 4) show = false;
          else if (ratingVal === "3" && rating < 3) show = false;

          card.style.display = show ? "" : "none";
          if (show) visible++;
        });

        resultsCount.textContent = "Showing " + visible + " " + (visible === 1 ? "stay" : "stays");
        noResults.style.display = visible === 0 ? "" : "none";
      }

      searchInput.addEventListener("input", filterStays);
      ratingFilter.addEventListener("change", filterStays);
    })();
  </script>
</body>
</html>
