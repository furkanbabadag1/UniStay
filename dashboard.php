<?php
require_once 'includes/db.php';

$section  = $_GET['section'] ?? 'ratings';
$action   = $_POST['action'] ?? '';
$flash    = '';
$flashType = 'success';

// ===== HANDLE ACTIONS =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // --- DELETE RATING ---
    if ($action === 'delete_rating') {
        $id = (int)($_POST['id'] ?? 0);
        try {
            $pdo->prepare("DELETE FROM ratings WHERE id = ?")->execute([$id]);
            $flash = 'Rating deleted successfully.';
        } catch (PDOException $e) { $flash = 'Delete failed.'; $flashType = 'danger'; }

    // --- UPDATE RATING ---
    } elseif ($action === 'update_rating') {
        $id     = (int)($_POST['id'] ?? 0);
        $name   = trim($_POST['accommodation_name'] ?? '');
        $rent   = (float)($_POST['monthly_rent'] ?? 0);
        $clean  = (int)($_POST['cleanliness'] ?? 0);
        $net    = (int)($_POST['internet'] ?? 0);
        $phys   = (int)($_POST['physical_conditions'] ?? 0);
        $loc    = (int)($_POST['location'] ?? 0);
        $pros   = trim($_POST['pros_cons'] ?? '');
        $overall = round(($clean + $net + $phys + $loc) / 4, 1);
        try {
            $stmt = $pdo->prepare("UPDATE ratings SET accommodation_name=?, monthly_rent=?, cleanliness=?, internet=?, physical_conditions=?, location=?, overall_rating=?, pros_cons=? WHERE id=?");
            $stmt->execute([$name, $rent, $clean, $net, $phys, $loc, $overall, $pros, $id]);
            $flash = 'Rating updated successfully.';
        } catch (PDOException $e) { $flash = 'Update failed.'; $flashType = 'danger'; }

    // --- DELETE SUGGESTION ---
    } elseif ($action === 'delete_suggestion') {
        $id = (int)($_POST['id'] ?? 0);
        try {
            $pdo->prepare("DELETE FROM suggestions WHERE id = ?")->execute([$id]);
            $flash = 'Suggestion deleted successfully.';
        } catch (PDOException $e) { $flash = 'Delete failed.'; $flashType = 'danger'; }

    // --- UPDATE SUGGESTION STATUS ---
    } elseif ($action === 'update_suggestion') {
        $id     = (int)($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? 'pending';
        try {
            $pdo->prepare("UPDATE suggestions SET status=? WHERE id=?")->execute([$status, $id]);
            $flash = 'Suggestion updated successfully.';
        } catch (PDOException $e) { $flash = 'Update failed.'; $flashType = 'danger'; }
    }

    // Redirect to prevent re-submission on refresh
    $qs = http_build_query(['section' => $section, 'flash' => urlencode($flash), 'flashType' => $flashType]);
    header("Location: dashboard.php?$qs");
    exit;
}

// Carry flash message from redirect
if (empty($flash) && isset($_GET['flash'])) {
    $flash = urldecode($_GET['flash']);
    $flashType = $_GET['flashType'] ?? 'success';
}

// ===== FETCH DATA =====
$editId = (int)($_GET['edit'] ?? 0);

try {
    $ratings = $pdo->query("SELECT * FROM ratings ORDER BY created_at DESC")->fetchAll();
} catch (PDOException $e) { $ratings = []; }

try {
    $suggestions = $pdo->query("SELECT * FROM suggestions ORDER BY created_at DESC")->fetchAll();
} catch (PDOException $e) { $suggestions = []; }

// Fetch the record being edited
$editRating     = null;
$editSuggestion = null;
if ($editId > 0) {
    if ($section === 'ratings') {
        $stmt = $pdo->prepare("SELECT * FROM ratings WHERE id = ?");
        $stmt->execute([$editId]);
        $editRating = $stmt->fetch();
    } elseif ($section === 'suggestions') {
        $stmt = $pdo->prepare("SELECT * FROM suggestions WHERE id = ?");
        $stmt->execute([$editId]);
        $editSuggestion = $stmt->fetch();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'includes/head.php'; ?>
  <meta name="description" content="UniStay admin dashboard — manage ratings and dorm suggestions.">
  <title>Dashboard - UniStay Maribor</title>
  <style>
    /* ===== DASHBOARD-SPECIFIC STYLES ===== */
    .dash-hero {
      background: linear-gradient(135deg, var(--color-primary, #6c63ff) 0%, #2d2a5e 100%);
      padding: 2.5rem 0 1.5rem;
      margin-bottom: 2rem;
    }
    .dash-hero h1 { font-size: 2rem; font-weight: 800; color: #fff; }
    .dash-hero p  { color: rgba(255,255,255,.75); }

    .dash-tabs { display:flex; gap:.5rem; margin-bottom:1.75rem; flex-wrap:wrap; }
    .dash-tab {
      padding: .55rem 1.4rem;
      border-radius: 2rem;
      font-weight: 600;
      font-size: .9rem;
      text-decoration: none;
      border: 2px solid transparent;
      transition: all .2s;
      color: rgba(255,255,255,.7);
      background: rgba(255,255,255,.07);
    }
    .dash-tab:hover  { background: rgba(255,255,255,.15); color: #fff; }
    .dash-tab.active { background: var(--color-primary, #6c63ff); color: #fff; border-color: var(--color-primary,#6c63ff); }

    .stats-row { display:flex; gap:1rem; flex-wrap:wrap; margin-bottom:1.75rem; }
    .stat-card {
      flex:1; min-width:140px;
      background: rgba(255,255,255,.05);
      border: 1px solid rgba(255,255,255,.1);
      border-radius: 1rem;
      padding: 1.25rem 1.5rem;
      text-align: center;
    }
    .stat-num  { font-size: 2rem; font-weight: 800; color: var(--color-primary,#6c63ff); }
    .stat-label{ font-size:.8rem; color: rgba(255,255,255,.55); text-transform:uppercase; letter-spacing:.06em; }

    .dash-table-wrap {
      overflow-x: auto;
      border-radius: 1rem;
      border: 1px solid rgba(255,255,255,.1);
    }
    .dash-table {
      width: 100%;
      border-collapse: collapse;
      font-size: .88rem;
    }
    .dash-table th {
      background: rgba(108,99,255,.25);
      color: rgba(255,255,255,.85);
      font-weight: 700;
      padding: .85rem 1rem;
      text-align: left;
      white-space: nowrap;
    }
    .dash-table td {
      padding: .8rem 1rem;
      border-top: 1px solid rgba(255,255,255,.07);
      color: rgba(255,255,255,.8);
      vertical-align: middle;
    }
    .dash-table tr:hover td { background: rgba(255,255,255,.04); }

    .badge-pending  { background:#f59e0b; color:#000; padding:.2rem .6rem; border-radius:.4rem; font-size:.75rem; font-weight:700; }
    .badge-approved { background:#10b981; color:#fff; padding:.2rem .6rem; border-radius:.4rem; font-size:.75rem; font-weight:700; }
    .badge-rejected { background:#ef4444; color:#fff; padding:.2rem .6rem; border-radius:.4rem; font-size:.75rem; font-weight:700; }

    .btn-action {
      padding:.35rem .85rem;
      border-radius:.5rem;
      font-size:.8rem;
      font-weight:600;
      border:none;
      cursor:pointer;
      text-decoration:none;
      display:inline-block;
      transition: opacity .15s;
    }
    .btn-action:hover { opacity:.85; }
    .btn-edit   { background:rgba(108,99,255,.85); color:#fff; }
    .btn-delete { background:rgba(239,68,68,.85);  color:#fff; }

    .edit-panel {
      background: rgba(255,255,255,.06);
      border: 1px solid rgba(255,255,255,.15);
      border-radius: 1rem;
      padding: 1.75rem;
      margin-bottom: 1.75rem;
    }
    .edit-panel h2 { font-size:1.15rem; font-weight:700; margin-bottom:1.25rem; color:#fff; }

    .rating-stars { color: #f59e0b; font-size:.85rem; }

    .flash-msg {
      padding: .9rem 1.25rem;
      border-radius: .75rem;
      margin-bottom: 1.25rem;
      font-weight: 600;
    }
    .flash-success { background:rgba(16,185,129,.2); border:1px solid rgba(16,185,129,.5); color:#6ee7b7; }
    .flash-danger  { background:rgba(239,68,68,.2);  border:1px solid rgba(239,68,68,.5);  color:#fca5a5; }

    /* confirm-delete modal */
    .modal-overlay {
      display:none; position:fixed; inset:0;
      background:rgba(0,0,0,.6); backdrop-filter:blur(4px);
      z-index:9999; align-items:center; justify-content:center;
    }
    .modal-overlay.open { display:flex; }
    .modal-box {
      background:#1e1b3a; border:1px solid rgba(255,255,255,.15);
      border-radius:1.25rem; padding:2rem; max-width:380px; width:90%; text-align:center;
    }
    .modal-box h3 { font-weight:800; color:#fff; margin-bottom:.5rem; }
    .modal-box p  { color:rgba(255,255,255,.65); margin-bottom:1.5rem; }
    .modal-actions { display:flex; gap:.75rem; justify-content:center; }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <!-- Hero -->
  <section class="dash-hero">
    <div class="container">
      <h1><i class="bi bi-speedometer2 me-2"></i>Admin Dashboard</h1>
      <p>Manage all ratings and dorm suggestions from a single place.</p>
    </div>
  </section>

  <main class="container pb-5">

    <?php if ($flash): ?>
    <div class="flash-msg flash-<?= htmlspecialchars($flashType) ?>">
      <i class="bi bi-<?= $flashType === 'success' ? 'check-circle' : 'exclamation-circle' ?> me-2"></i>
      <?= htmlspecialchars($flash) ?>
    </div>
    <?php endif; ?>

    <!-- Stats row -->
    <div class="stats-row">
      <div class="stat-card">
        <div class="stat-num"><?= count($ratings) ?></div>
        <div class="stat-label">Total Ratings</div>
      </div>
      <div class="stat-card">
        <div class="stat-num"><?= count($suggestions) ?></div>
        <div class="stat-label">Suggestions</div>
      </div>
      <div class="stat-card">
        <div class="stat-num"><?= count(array_filter($suggestions, fn($s) => $s['status'] === 'pending')) ?></div>
        <div class="stat-label">Pending</div>
      </div>
      <div class="stat-card">
        <?php
          $avgRating = count($ratings) ? round(array_sum(array_column($ratings,'overall_rating')) / count($ratings), 1) : '—';
        ?>
        <div class="stat-num"><?= $avgRating ?></div>
        <div class="stat-label">Avg Rating</div>
      </div>
    </div>

    <!-- Section tabs -->
    <div class="dash-tabs">
      <a href="dashboard.php?section=ratings"
         class="dash-tab <?= $section === 'ratings' ? 'active' : '' ?>" id="tab-ratings">
        <i class="bi bi-star me-1"></i>Ratings (<?= count($ratings) ?>)
      </a>
      <a href="dashboard.php?section=suggestions"
         class="dash-tab <?= $section === 'suggestions' ? 'active' : '' ?>" id="tab-suggestions">
        <i class="bi bi-lightbulb me-1"></i>Suggestions (<?= count($suggestions) ?>)
      </a>
    </div>

    <!-- ===== RATINGS SECTION ===== -->
    <?php if ($section === 'ratings'): ?>

      <?php if ($editRating): ?>
      <!-- Edit form for a rating -->
      <div class="edit-panel" id="edit-rating-panel">
        <h2><i class="bi bi-pencil-square me-2"></i>Edit Rating #<?= $editRating['id'] ?></h2>
        <form method="POST" action="dashboard.php?section=ratings" id="edit-rating-form">
          <input type="hidden" name="action" value="update_rating">
          <input type="hidden" name="id" value="<?= $editRating['id'] ?>">
          <div class="row g-3">
            <div class="col-12 col-md-6">
              <label class="form-label">Accommodation Name</label>
              <input type="text" name="accommodation_name" class="form-control"
                     value="<?= htmlspecialchars($editRating['accommodation_name']) ?>" required>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label">Monthly Rent (€)</label>
              <input type="number" name="monthly_rent" class="form-control"
                     value="<?= htmlspecialchars($editRating['monthly_rent']) ?>" required>
            </div>
            <div class="col-6 col-md-3">
              <label class="form-label">Cleanliness (1-5)</label>
              <input type="number" name="cleanliness" class="form-control" min="1" max="5"
                     value="<?= htmlspecialchars($editRating['cleanliness']) ?>" required>
            </div>
            <div class="col-6 col-md-3">
              <label class="form-label">Internet (1-5)</label>
              <input type="number" name="internet" class="form-control" min="1" max="5"
                     value="<?= htmlspecialchars($editRating['internet']) ?>" required>
            </div>
            <div class="col-6 col-md-3">
              <label class="form-label">Physical Conditions (1-5)</label>
              <input type="number" name="physical_conditions" class="form-control" min="1" max="5"
                     value="<?= htmlspecialchars($editRating['physical_conditions']) ?>" required>
            </div>
            <div class="col-6 col-md-3">
              <label class="form-label">Location (1-5)</label>
              <input type="number" name="location" class="form-control" min="1" max="5"
                     value="<?= htmlspecialchars($editRating['location']) ?>" required>
            </div>
            <div class="col-12">
              <label class="form-label">Pros &amp; Cons</label>
              <textarea name="pros_cons" class="form-control" rows="3"><?= htmlspecialchars($editRating['pros_cons']) ?></textarea>
            </div>
          </div>
          <div class="d-flex gap-2 mt-3">
            <input type="submit" class="btn-action btn-edit" id="save-rating-btn" value="Save Changes">
            <a href="dashboard.php?section=ratings" class="btn-action" style="background:rgba(255,255,255,.1);color:#fff;">Cancel</a>
          </div>
        </form>
      </div>
      <?php endif; ?>

      <!-- Ratings table -->
      <div class="dash-table-wrap">
        <table class="dash-table" id="ratings-table">
          <thead>
            <tr>
              <th>#</th>
              <th>Accommodation</th>
              <th>Rent</th>
              <th>Clean</th>
              <th>Net</th>
              <th>Phys</th>
              <th>Loc</th>
              <th>Overall</th>
              <th>Pros &amp; Cons</th>
              <th>Date</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($ratings as $r): ?>
            <tr>
              <td><?= $r['id'] ?></td>
              <td><?= htmlspecialchars($r['accommodation_name']) ?></td>
              <td>€<?= htmlspecialchars($r['monthly_rent']) ?></td>
              <td><span class="rating-stars"><?= str_repeat('★', $r['cleanliness']) . str_repeat('☆', 5-$r['cleanliness']) ?></span></td>
              <td><span class="rating-stars"><?= str_repeat('★', $r['internet'])    . str_repeat('☆', 5-$r['internet'])    ?></span></td>
              <td><span class="rating-stars"><?= str_repeat('★', $r['physical_conditions']) . str_repeat('☆', 5-$r['physical_conditions']) ?></span></td>
              <td><span class="rating-stars"><?= str_repeat('★', $r['location'])    . str_repeat('☆', 5-$r['location'])    ?></span></td>
              <td><strong><?= htmlspecialchars($r['overall_rating']) ?></strong></td>
              <td style="max-width:220px;"><?= htmlspecialchars(mb_strimwidth($r['pros_cons'], 0, 80, '…')) ?></td>
              <td style="white-space:nowrap;"><?= date('d.m.Y', strtotime($r['created_at'])) ?></td>
              <td style="white-space:nowrap;">
                <a href="dashboard.php?section=ratings&edit=<?= $r['id'] ?>" class="btn-action btn-edit" id="edit-rating-<?= $r['id'] ?>">
                  <i class="bi bi-pencil"></i> Edit
                </a>
                <button type="button" class="btn-action btn-delete ms-1"
                        onclick="confirmDelete('delete_rating', <?= $r['id'] ?>)" id="delete-rating-<?= $r['id'] ?>">
                  <i class="bi bi-trash"></i> Delete
                </button>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php if (!$ratings): ?>
            <tr><td colspan="11" style="text-align:center;padding:2rem;color:rgba(255,255,255,.4);">No ratings yet.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

    <!-- ===== SUGGESTIONS SECTION ===== -->
    <?php elseif ($section === 'suggestions'): ?>

      <?php if ($editSuggestion): ?>
      <!-- Edit form for a suggestion -->
      <div class="edit-panel" id="edit-suggestion-panel">
        <h2><i class="bi bi-pencil-square me-2"></i>Edit Suggestion #<?= $editSuggestion['id'] ?></h2>
        <form method="POST" action="dashboard.php?section=suggestions" id="edit-suggestion-form">
          <input type="hidden" name="action" value="update_suggestion">
          <input type="hidden" name="id" value="<?= $editSuggestion['id'] ?>">
          <div class="row g-3">
            <div class="col-12 col-md-6">
              <label class="form-label">Status</label>
              <select name="status" class="form-select" id="suggestion-status-select">
                <option value="pending"  <?= $editSuggestion['status']==='pending'  ? 'selected':'' ?>>Pending</option>
                <option value="approved" <?= $editSuggestion['status']==='approved' ? 'selected':'' ?>>Approved</option>
                <option value="rejected" <?= $editSuggestion['status']==='rejected' ? 'selected':'' ?>>Rejected</option>
              </select>
            </div>
          </div>
          <p class="mt-3" style="color:rgba(255,255,255,.55);font-size:.85rem;">
            <strong style="color:rgba(255,255,255,.75);">Dorm:</strong> <?= htmlspecialchars($editSuggestion['dorm_name']) ?> |
            <strong style="color:rgba(255,255,255,.75);">Submitted by:</strong> <?= htmlspecialchars($editSuggestion['sender_name']) ?>
            (<?= htmlspecialchars($editSuggestion['sender_email']) ?>)
          </p>
          <div class="d-flex gap-2 mt-2">
            <input type="submit" class="btn-action btn-edit" id="save-suggestion-btn" value="Save Changes">
            <a href="dashboard.php?section=suggestions" class="btn-action" style="background:rgba(255,255,255,.1);color:#fff;">Cancel</a>
          </div>
        </form>
      </div>
      <?php endif; ?>

      <!-- Suggestions table -->
      <div class="dash-table-wrap">
        <table class="dash-table" id="suggestions-table">
          <thead>
            <tr>
              <th>#</th>
              <th>Sender</th>
              <th>Email</th>
              <th>Dorm Name</th>
              <th>Address</th>
              <th>Website</th>
              <th>Parking</th>
              <th>Status</th>
              <th>Submitted</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($suggestions as $sg): ?>
            <tr>
              <td><?= $sg['id'] ?></td>
              <td><?= htmlspecialchars($sg['sender_name']) ?></td>
              <td><?= htmlspecialchars($sg['sender_email']) ?></td>
              <td><?= htmlspecialchars($sg['dorm_name']) ?></td>
              <td><?= htmlspecialchars($sg['dorm_address']) ?></td>
              <td>
                <?php if ($sg['dorm_website']): ?>
                  <a href="<?= htmlspecialchars($sg['dorm_website']) ?>" target="_blank" rel="noopener"
                     style="color:var(--color-primary,#6c63ff);">Link</a>
                <?php else: echo '—'; endif; ?>
              </td>
              <td><?= $sg['has_parking'] ? '<i class="bi bi-check-circle-fill" style="color:#10b981;"></i> Yes' : '<i class="bi bi-x-circle" style="color:rgba(255,255,255,.3);"></i> No' ?></td>
              <td><span class="badge-<?= $sg['status'] ?>"><?= ucfirst($sg['status']) ?></span></td>
              <td style="white-space:nowrap;"><?= date('d.m.Y', strtotime($sg['created_at'])) ?></td>
              <td style="white-space:nowrap;">
                <a href="dashboard.php?section=suggestions&edit=<?= $sg['id'] ?>" class="btn-action btn-edit" id="edit-suggestion-<?= $sg['id'] ?>">
                  <i class="bi bi-pencil"></i> Edit
                </a>
                <button type="button" class="btn-action btn-delete ms-1"
                        onclick="confirmDelete('delete_suggestion', <?= $sg['id'] ?>)" id="delete-suggestion-<?= $sg['id'] ?>">
                  <i class="bi bi-trash"></i> Delete
                </button>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php if (!$suggestions): ?>
            <tr><td colspan="10" style="text-align:center;padding:2rem;color:rgba(255,255,255,.4);">No suggestions yet.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

    <?php endif; ?>

  </main>

  <!-- Confirm-delete modal -->
  <div class="modal-overlay" id="delete-modal">
    <div class="modal-box">
      <h3><i class="bi bi-exclamation-triangle me-2" style="color:#ef4444;"></i>Confirm Delete</h3>
      <p>This action cannot be undone. Are you sure you want to delete this record?</p>
      <div class="modal-actions">
        <form method="POST" id="delete-form" action="dashboard.php?section=<?= htmlspecialchars($section) ?>">
          <input type="hidden" name="action" id="delete-action">
          <input type="hidden" name="id"     id="delete-id">
          <button type="submit" class="btn-action btn-delete" id="confirm-delete-btn">Yes, Delete</button>
        </form>
        <button type="button" class="btn-action" style="background:rgba(255,255,255,.1);color:#fff;"
                onclick="document.getElementById('delete-modal').classList.remove('open')" id="cancel-delete-btn">
          Cancel
        </button>
      </div>
    </div>
  </div>

  <?php include 'includes/footer.php'; ?>

  <script>
    function confirmDelete(action, id) {
      document.getElementById('delete-action').value = action;
      document.getElementById('delete-id').value = id;
      document.getElementById('delete-modal').classList.add('open');
    }
    // Close modal on overlay click
    document.getElementById('delete-modal').addEventListener('click', function(e) {
      if (e.target === this) this.classList.remove('open');
    });
  </script>
</body>
</html>
