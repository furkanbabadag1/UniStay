<?php
require_once 'includes/db.php';

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $senderName  = trim($_POST['senderName'] ?? '');
    $senderEmail = trim($_POST['senderEmail'] ?? '');
    $dormName    = trim($_POST['dormName'] ?? '');
    $dormAddress = trim($_POST['dormAddress'] ?? '');
    $dormWebsite = trim($_POST['dormWebsite'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $hasParking  = isset($_POST['hasParking']) ? 1 : 0;

    if ($senderName && $senderEmail && $dormName && $dormAddress) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO suggestions
                    (sender_name, sender_email, dorm_name, dorm_address, dorm_website, description, has_parking)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$senderName, $senderEmail, $dormName, $dormAddress, $dormWebsite, $description, $hasParking]);
            $success = true;
        } catch (PDOException $e) {
            $error = 'Submission failed. Please try again.';
        }
    } else {
        $error = 'Please fill in all required fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'includes/head.php'; ?>
  <meta name="description" content="Suggest a new student dormitory to be added to UniStay Maribor.">
  <title>Suggest a Dorm - UniStay Maribor</title>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>
  <main class="page-section py-5">
    <div class="container" style="max-width: 720px;">
      <hgroup class="mb-4">
        <h1 class="section-title">Suggest a Dorm</h1>
        <p class="section-subtitle">Know a dormitory we're missing? Let us know and we'll add it!</p>
      </hgroup>

      <?php if ($success): ?>
      <div class="success-card" id="success-message">
        <div class="success-icon"><i class="bi bi-check-lg"></i></div>
        <h2 class="success-title">Suggestion Sent!</h2>
        <p class="success-text">Thank you! We'll review your suggestion and add the dormitory if it meets our criteria.</p>
        <a href="new-stay.php" class="btn-submit mt-3" style="text-decoration:none;display:inline-block;">Suggest Another</a>
      </div>
      <?php else: ?>

      <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

      <section class="info-card" id="suggest-form">
        <div class="card-header">
          <h2 class="card-title h5 mb-1">Dorm Suggestion Form</h2>
          <p class="card-subtitle mb-0">Fill in the details of the dormitory you'd like us to add</p>
        </div>
        <div class="card-body">
          <form id="new-stay-form" class="form-section" method="POST" action="new-stay.php">
            <!-- Submitter info -->
            <div class="row g-4">
              <div class="col-12 col-md-6">
                <label for="senderName" class="form-label">Your Name *</label>
                <input type="text" class="form-control" id="senderName" name="senderName"
                       placeholder="Enter your full name" required>
              </div>
              <div class="col-12 col-md-6">
                <label for="senderEmail" class="form-label">Your Email *</label>
                <input type="email" class="form-control" id="senderEmail" name="senderEmail"
                       placeholder="your.email@example.com" required>
              </div>
            </div>

            <hr class="my-4" style="border-color: rgba(255,255,255,.1);">

            <!-- Dorm info -->
            <div class="row g-4">
              <div class="col-12 col-md-6">
                <label for="dormName" class="form-label">Dormitory Name *</label>
                <input type="text" class="form-control" id="dormName" name="dormName"
                       placeholder="e.g. Študentski dom 10" required>
              </div>
              <div class="col-12 col-md-6">
                <label for="dormAddress" class="form-label">Address / Location *</label>
                <input type="text" class="form-control" id="dormAddress" name="dormAddress"
                       placeholder="e.g. Gosposvetska 83, Maribor" required>
              </div>
            </div>

            <div class="mt-4">
              <label for="dormWebsite" class="form-label">Website (Optional)</label>
              <input type="url" class="form-control" id="dormWebsite" name="dormWebsite"
                     placeholder="https://example.com">
            </div>

            <div class="mt-4">
              <label for="availableFrom" class="form-label">Available From (Optional)</label>
              <input type="date" class="form-control" id="availableFrom" name="availableFrom">
            </div>

            <div class="mt-4">
              <label for="description" class="form-label">Description (Optional)</label>
              <textarea class="form-control" id="description" name="description"
                        placeholder="Tell us a bit about this dormitory — room types, price range, amenities…"
                        rows="4"></textarea>
            </div>

            <div class="mt-4 d-flex align-items-center gap-3">
              <input type="checkbox" class="form-check-input" id="hasParking" name="hasParking" value="1" style="width:1.2rem;height:1.2rem;">
              <label for="hasParking" class="form-label mb-0">Parking available at this dormitory</label>
            </div>

            <input type="submit" class="btn-submit mt-4" id="submit-suggest-btn" value="Send Suggestion">
          </form>
        </div>
      </section>
      <?php endif; ?>
    </div>
  </main>
  <?php include 'includes/footer.php'; ?>
</body>
</html>
