<?php
// Determine which page is active based on the current script name
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<header>
  <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top" id="main-navbar">
    <div class="container">
      <a class="navbar-brand" href="index.php">Uni<span class="brand-accent">Stay</span></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
              aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto gap-1">
          <li class="nav-item">
            <a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>"
               <?= $currentPage === 'index.php' ? 'aria-current="page"' : '' ?>
               href="index.php">
              <i class="bi bi-house-door me-1"></i>Home
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $currentPage === 'stays.php' ? 'active' : '' ?>"
               <?= $currentPage === 'stays.php' ? 'aria-current="page"' : '' ?>
               href="stays.php">
              <i class="bi bi-journal-text me-1"></i>Stays
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $currentPage === 'new-stay.php' ? 'active' : '' ?>"
               <?= $currentPage === 'new-stay.php' ? 'aria-current="page"' : '' ?>
               href="new-stay.php">
              <i class="bi bi-lightbulb me-1"></i>Suggest
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $currentPage === 'rate.php' ? 'active' : '' ?>"
               <?= $currentPage === 'rate.php' ? 'aria-current="page"' : '' ?>
               href="rate.php">
              <i class="bi bi-star me-1"></i>Rate
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $currentPage === 'resources.php' ? 'active' : '' ?>"
               <?= $currentPage === 'resources.php' ? 'aria-current="page"' : '' ?>
               href="resources.php">
              <i class="bi bi-info-circle me-1"></i>Resources
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>"
               <?= $currentPage === 'dashboard.php' ? 'aria-current="page"' : '' ?>
               href="dashboard.php">
              <i class="bi bi-speedometer2 me-1"></i>Dashboard
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</header>
