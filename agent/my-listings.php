<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
require_role('agent');

$user = current_user();
$pageTitle = 'My Listings';

$stmt = $pdo->prepare("SELECT * FROM properties WHERE agent_id = ? ORDER BY created_at DESC");
$stmt->execute([$user['id']]);
$listings = $stmt->fetchAll();

require_once '../includes/header.php';
?>
<div class="container py-4">
  <div class="row">
    <div class="col-lg-3 mb-4"><?php include '../includes/agent-sidebar.php'; ?></div>
    <div class="col-lg-9">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">My Listings</h4>
        <a href="add-listing.php" class="btn btn-brand btn-sm"><i class="bi bi-plus-circle"></i> Add New</a>
      </div>

      <div class="dashboard-sidebar p-0" style="border-radius:14px; overflow:hidden;">
        <table class="table table-hover mb-0 align-middle">
          <thead class="table-light">
            <tr><th>Property</th><th>Price</th><th>Type</th><th>Status</th><th>Views</th><th>Actions</th></tr>
          </thead>
          <tbody>
            <?php if (empty($listings)): ?>
              <tr><td colspan="6" class="text-center text-muted py-4">You haven't posted any listings yet.</td></tr>
            <?php else: foreach ($listings as $l): ?>
              <tr>
                <td>
                  <a href="<?= BASE_URL ?>/listing-details.php?id=<?= $l['id'] ?>" class="text-dark text-decoration-none fw-semibold"><?= clean($l['title']) ?></a>
                  <div class="small text-muted"><?= clean($l['city']) ?></div>
                </td>
                <td><?= format_price($l['price']) ?></td>
                <td><?= $l['listing_type'] === 'rent' ? 'Rent' : 'Sale' ?></td>
                <td><span class="badge bg-<?= $l['status'] === 'approved' ? 'success' : ($l['status'] === 'pending' ? 'warning text-dark' : 'secondary') ?>"><?= ucfirst($l['status']) ?></span></td>
                <td><?= (int)$l['views'] ?></td>
                <td>
                  <a href="edit-listing.php?id=<?= $l['id'] ?>" class="btn btn-sm btn-outline-brand"><i class="bi bi-pencil"></i></a>
                  <a href="delete-listing.php?id=<?= $l['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this listing permanently?')"><i class="bi bi-trash"></i></a>
                </td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php require_once '../includes/footer.php'; ?>
