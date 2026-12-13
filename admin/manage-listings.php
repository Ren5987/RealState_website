<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
require_role('admin');

$user = current_user();
$pageTitle = 'Manage Listings';

// Actions
if (isset($_GET['approve'])) {
    $pdo->prepare("UPDATE properties SET status='approved' WHERE id=?")->execute([(int)$_GET['approve']]);
    set_flash('success', 'Listing approved.');
    redirect(BASE_URL . '/admin/manage-listings.php');
}
if (isset($_GET['reject'])) {
    $pdo->prepare("UPDATE properties SET status='rejected' WHERE id=?")->execute([(int)$_GET['reject']]);
    set_flash('success', 'Listing rejected.');
    redirect(BASE_URL . '/admin/manage-listings.php');
}
if (isset($_GET['feature'])) {
    $pdo->prepare("UPDATE properties SET featured = 1 - featured WHERE id=?")->execute([(int)$_GET['feature']]);
    redirect(BASE_URL . '/admin/manage-listings.php');
}
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM properties WHERE id=?")->execute([(int)$_GET['delete']]);
    set_flash('success', 'Listing deleted.');
    redirect(BASE_URL . '/admin/manage-listings.php');
}

$filter = $_GET['status'] ?? 'all';
$sql = "SELECT p.*, u.name AS agent_name FROM properties p JOIN users u ON p.agent_id = u.id";
if ($filter !== 'all') $sql .= " WHERE p.status = " . $pdo->quote($filter);
$sql .= " ORDER BY p.created_at DESC";
$listings = $pdo->query($sql)->fetchAll();

require_once '../includes/header.php';
?>
<div class="container py-4">
  <div class="row">
    <div class="col-lg-3 mb-4"><?php include '../includes/admin-sidebar.php'; ?></div>
    <div class="col-lg-9">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">Manage Listings</h4>
        <div class="btn-group btn-group-sm">
          <?php foreach (['all'=>'All','pending'=>'Pending','approved'=>'Approved','rejected'=>'Rejected'] as $k=>$label): ?>
            <a href="?status=<?= $k ?>" class="btn btn-outline-brand <?= $filter === $k ? 'active' : '' ?>"><?= $label ?></a>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="dashboard-sidebar p-0" style="border-radius:14px; overflow:hidden;">
        <table class="table table-hover mb-0 align-middle">
          <thead class="table-light"><tr><th>Property</th><th>Agent</th><th>Price</th><th>Status</th><th>Featured</th><th>Actions</th></tr></thead>
          <tbody>
            <?php if (empty($listings)): ?>
              <tr><td colspan="6" class="text-center text-muted py-4">No listings found.</td></tr>
            <?php else: foreach ($listings as $l): ?>
              <tr>
                <td><a href="<?= BASE_URL ?>/listing-details.php?id=<?= $l['id'] ?>" class="text-dark text-decoration-none fw-semibold"><?= clean($l['title']) ?></a></td>
                <td><?= clean($l['agent_name']) ?></td>
                <td><?= format_price($l['price']) ?></td>
                <td><span class="badge bg-<?= $l['status'] === 'approved' ? 'success' : ($l['status'] === 'pending' ? 'warning text-dark' : 'secondary') ?>"><?= ucfirst($l['status']) ?></span></td>
                <td><a href="?feature=<?= $l['id'] ?>" class="text-decoration-none"><i class="bi bi-star<?= $l['featured'] ? '-fill text-warning' : '' ?>"></i></a></td>
                <td>
                  <?php if ($l['status'] === 'pending'): ?>
                    <a href="?approve=<?= $l['id'] ?>" class="btn btn-sm btn-success"><i class="bi bi-check"></i></a>
                    <a href="?reject=<?= $l['id'] ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-x"></i></a>
                  <?php endif; ?>
                  <a href="?delete=<?= $l['id'] ?>" class="btn btn-sm btn-outline-secondary" onclick="return confirm('Delete this listing?')"><i class="bi bi-trash"></i></a>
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
