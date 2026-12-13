<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
require_role('agent');

$user = current_user();
$pageTitle = 'Agent Dashboard';

$totalListings = $pdo->prepare("SELECT COUNT(*) FROM properties WHERE agent_id = ?");
$totalListings->execute([$user['id']]);
$totalListings = $totalListings->fetchColumn();

$activeListings = $pdo->prepare("SELECT COUNT(*) FROM properties WHERE agent_id = ? AND status = 'approved'");
$activeListings->execute([$user['id']]);
$activeListings = $activeListings->fetchColumn();

$pendingListings = $pdo->prepare("SELECT COUNT(*) FROM properties WHERE agent_id = ? AND status = 'pending'");
$pendingListings->execute([$user['id']]);
$pendingListings = $pendingListings->fetchColumn();

$totalInquiries = $pdo->prepare("SELECT COUNT(*) FROM inquiries WHERE agent_id = ?");
$totalInquiries->execute([$user['id']]);
$totalInquiries = $totalInquiries->fetchColumn();

$recentListings = $pdo->prepare("SELECT * FROM properties WHERE agent_id = ? ORDER BY created_at DESC LIMIT 5");
$recentListings->execute([$user['id']]);
$recentListings = $recentListings->fetchAll();

$recentInquiries = $pdo->prepare("SELECT i.*, p.title FROM inquiries i JOIN properties p ON i.property_id = p.id WHERE i.agent_id = ? ORDER BY i.created_at DESC LIMIT 5");
$recentInquiries->execute([$user['id']]);
$recentInquiries = $recentInquiries->fetchAll();

require_once '../includes/header.php';
?>
<div class="container py-4">
  <div class="row">
    <div class="col-lg-3 mb-4"><?php include '../includes/agent-sidebar.php'; ?></div>
    <div class="col-lg-9">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Welcome, <?= clean($user['name']) ?></h4>
        <a href="add-listing.php" class="btn btn-brand btn-sm"><i class="bi bi-plus-circle"></i> Add New Listing</a>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-md-3 col-6"><div class="stat-card c1"><i class="bi bi-houses-fill fs-3"></i><h3 class="mt-2 mb-0"><?= $totalListings ?></h3><small>Total Listings</small></div></div>
        <div class="col-md-3 col-6"><div class="stat-card c2"><i class="bi bi-check-circle-fill fs-3"></i><h3 class="mt-2 mb-0"><?= $activeListings ?></h3><small>Active</small></div></div>
        <div class="col-md-3 col-6"><div class="stat-card c3"><i class="bi bi-hourglass-split fs-3"></i><h3 class="mt-2 mb-0"><?= $pendingListings ?></h3><small>Pending Review</small></div></div>
        <div class="col-md-3 col-6"><div class="stat-card c4"><i class="bi bi-envelope-paper-fill fs-3"></i><h3 class="mt-2 mb-0"><?= $totalInquiries ?></h3><small>Total Inquiries</small></div></div>
      </div>

      <div class="row g-4">
        <div class="col-md-7">
          <div class="dashboard-sidebar">
            <h6 class="fw-bold mb-3">Recent Listings</h6>
            <?php if (empty($recentListings)): ?>
              <p class="text-muted small">No listings yet.</p>
            <?php else: foreach ($recentListings as $l): ?>
              <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                <div>
                  <a href="<?= BASE_URL ?>/listing-details.php?id=<?= $l['id'] ?>" class="text-dark text-decoration-none fw-semibold small"><?= clean($l['title']) ?></a>
                  <div class="small text-muted"><?= format_price($l['price']) ?></div>
                </div>
                <span class="badge bg-<?= $l['status'] === 'approved' ? 'success' : ($l['status'] === 'pending' ? 'warning text-dark' : 'secondary') ?>"><?= ucfirst($l['status']) ?></span>
              </div>
            <?php endforeach; endif; ?>
          </div>
        </div>
        <div class="col-md-5">
          <div class="dashboard-sidebar">
            <h6 class="fw-bold mb-3">Recent Inquiries</h6>
            <?php if (empty($recentInquiries)): ?>
              <p class="text-muted small">No inquiries yet.</p>
            <?php else: foreach ($recentInquiries as $i): ?>
              <div class="border-bottom py-2">
                <strong class="small"><?= clean($i['name']) ?></strong>
                <p class="small text-muted mb-0 text-truncate"><?= clean($i['title']) ?></p>
                <p class="small text-muted mb-0" style="font-size:.72rem;"><?= time_ago($i['created_at']) ?></p>
              </div>
            <?php endforeach; endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once '../includes/footer.php'; ?>
