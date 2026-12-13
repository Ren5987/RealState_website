<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
require_role('admin');

$user = current_user();
$pageTitle = 'Manage Agents';

if (isset($_GET['approve'])) {
    $pdo->prepare("UPDATE users SET agent_status='approved' WHERE id=? AND role='agent'")->execute([(int)$_GET['approve']]);
    set_flash('success', 'Agent approved.');
    redirect(BASE_URL . '/admin/manage-agents.php');
}
if (isset($_GET['reject'])) {
    $pdo->prepare("UPDATE users SET agent_status='rejected' WHERE id=? AND role='agent'")->execute([(int)$_GET['reject']]);
    set_flash('success', 'Agent application rejected.');
    redirect(BASE_URL . '/admin/manage-agents.php');
}
if (isset($_GET['ban'])) {
    $pdo->prepare("UPDATE users SET status = IF(status='active','banned','active') WHERE id=? AND role='agent'")->execute([(int)$_GET['ban']]);
    redirect(BASE_URL . '/admin/manage-agents.php');
}

$agents = $pdo->query("SELECT u.*, (SELECT COUNT(*) FROM properties p WHERE p.agent_id = u.id) AS listing_count FROM users u WHERE role='agent' ORDER BY FIELD(agent_status,'pending','approved','rejected'), created_at DESC")->fetchAll();

require_once '../includes/header.php';
?>
<div class="container py-4">
  <div class="row">
    <div class="col-lg-3 mb-4"><?php include '../includes/admin-sidebar.php'; ?></div>
    <div class="col-lg-9">
      <h4 class="fw-bold mb-4">Manage Agents</h4>
      <div class="dashboard-sidebar p-0" style="border-radius:14px; overflow:hidden;">
        <table class="table table-hover mb-0 align-middle">
          <thead class="table-light"><tr><th>Name</th><th>Email</th><th>Listings</th><th>Status</th><th>Account</th><th>Actions</th></tr></thead>
          <tbody>
            <?php if (empty($agents)): ?>
              <tr><td colspan="6" class="text-center text-muted py-4">No agents registered yet.</td></tr>
            <?php else: foreach ($agents as $a): ?>
              <tr>
                <td><?= clean($a['name']) ?></td>
                <td><?= clean($a['email']) ?></td>
                <td><?= (int)$a['listing_count'] ?></td>
                <td><span class="badge bg-<?= $a['agent_status'] === 'approved' ? 'success' : ($a['agent_status'] === 'pending' ? 'warning text-dark' : 'secondary') ?>"><?= ucfirst($a['agent_status']) ?></span></td>
                <td><span class="badge bg-<?= $a['status'] === 'active' ? 'light text-dark border' : 'danger' ?>"><?= ucfirst($a['status']) ?></span></td>
                <td>
                  <?php if ($a['agent_status'] === 'pending'): ?>
                    <a href="?approve=<?= $a['id'] ?>" class="btn btn-sm btn-success"><i class="bi bi-check"></i> Approve</a>
                    <a href="?reject=<?= $a['id'] ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-x"></i> Reject</a>
                  <?php else: ?>
                    <a href="?ban=<?= $a['id'] ?>" class="btn btn-sm btn-outline-secondary"><?= $a['status'] === 'active' ? 'Suspend' : 'Reinstate' ?></a>
                  <?php endif; ?>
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
