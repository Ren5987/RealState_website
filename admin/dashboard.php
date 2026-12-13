<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
require_role('admin');

$user = current_user();
$pageTitle = 'Admin Dashboard';

$totalUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE role='buyer'")->fetchColumn();
$totalAgents = $pdo->query("SELECT COUNT(*) FROM users WHERE role='agent'")->fetchColumn();
$totalListings = $pdo->query("SELECT COUNT(*) FROM properties")->fetchColumn();
$pendingListings = $pdo->query("SELECT COUNT(*) FROM properties WHERE status='pending'")->fetchColumn();
$pendingAgents = $pdo->query("SELECT COUNT(*) FROM users WHERE role='agent' AND agent_status='pending'")->fetchColumn();

$recentPending = $pdo->query("SELECT p.*, u.name AS agent_name FROM properties p JOIN users u ON p.agent_id=u.id WHERE p.status='pending' ORDER BY p.created_at DESC LIMIT 5")->fetchAll();

require_once '../includes/header.php';
?>
<div class="container py-4">
  <div class="row">
    <div class="col-lg-3 mb-4"><?php include '../includes/admin-sidebar.php'; ?></div>
    <div class="col-lg-9">
      <h4 class="fw-bold mb-4">Platform Overview</h4>
      <div class="row g-3 mb-4">
        <div class="col-md-3 col-6"><div class="stat-card c1"><i class="bi bi-people-fill fs-3"></i><h3 class="mt-2 mb-0"><?= $totalUsers ?></h3><small>Buyers</small></div></div>
        <div class="col-md-3 col-6"><div class="stat-card c2"><i class="bi bi-person-badge-fill fs-3"></i><h3 class="mt-2 mb-0"><?= $totalAgents ?></h3><small>Agents</small></div></div>
        <div class="col-md-3 col-6"><div class="stat-card c3"><i class="bi bi-houses-fill fs-3"></i><h3 class="mt-2 mb-0"><?= $totalListings ?></h3><small>Total Listings</small></div></div>
        <div class="col-md-3 col-6"><div class="stat-card c4"><i class="bi bi-hourglass-split fs-3"></i><h3 class="mt-2 mb-0"><?= $pendingListings + $pendingAgents ?></h3><small>Pending Approvals</small></div></div>
      </div>

      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Listings Awaiting Approval</h6>
        <a href="manage-listings.php" class="small">View all</a>
      </div>
      <div class="dashboard-sidebar p-0" style="border-radius:14px; overflow:hidden;">
        <table class="table mb-0 align-middle">
          <thead class="table-light"><tr><th>Property</th><th>Agent</th><th>Price</th><th>Action</th></tr></thead>
          <tbody>
            <?php if (empty($recentPending)): ?>
              <tr><td colspan="4" class="text-center text-muted py-4">Nothing pending review 🎉</td></tr>
            <?php else: foreach ($recentPending as $p): ?>
              <tr>
                <td><?= clean($p['title']) ?></td>
                <td><?= clean($p['agent_name']) ?></td>
                <td><?= format_price($p['price']) ?></td>
                <td><a href="manage-listings.php" class="btn btn-sm btn-brand">Review</a></td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php require_once '../includes/footer.php'; ?>
