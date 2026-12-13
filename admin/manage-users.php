<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
require_role('admin');

$user = current_user();
$pageTitle = 'Manage Users';

if (isset($_GET['ban'])) {
    $pdo->prepare("UPDATE users SET status = IF(status='active','banned','active') WHERE id=? AND role='buyer'")->execute([(int)$_GET['ban']]);
    redirect(BASE_URL . '/admin/manage-users.php');
}

$users = $pdo->query("SELECT u.*, (SELECT COUNT(*) FROM favorites f WHERE f.user_id=u.id) AS fav_count FROM users u WHERE role='buyer' ORDER BY created_at DESC")->fetchAll();

require_once '../includes/header.php';
?>
<div class="container py-4">
  <div class="row">
    <div class="col-lg-3 mb-4"><?php include '../includes/admin-sidebar.php'; ?></div>
    <div class="col-lg-9">
      <h4 class="fw-bold mb-4">Manage Users</h4>
      <div class="dashboard-sidebar p-0" style="border-radius:14px; overflow:hidden;">
        <table class="table table-hover mb-0 align-middle">
          <thead class="table-light"><tr><th>Name</th><th>Email</th><th>Phone</th><th>Saved</th><th>Status</th><th>Joined</th><th>Actions</th></tr></thead>
          <tbody>
            <?php if (empty($users)): ?>
              <tr><td colspan="7" class="text-center text-muted py-4">No users registered yet.</td></tr>
            <?php else: foreach ($users as $u): ?>
              <tr>
                <td><?= clean($u['name']) ?></td>
                <td><?= clean($u['email']) ?></td>
                <td><?= clean($u['phone'] ?: '-') ?></td>
                <td><?= (int)$u['fav_count'] ?></td>
                <td><span class="badge bg-<?= $u['status'] === 'active' ? 'light text-dark border' : 'danger' ?>"><?= ucfirst($u['status']) ?></span></td>
                <td class="small text-muted"><?= date('M j, Y', strtotime($u['created_at'])) ?></td>
                <td><a href="?ban=<?= $u['id'] ?>" class="btn btn-sm btn-outline-secondary"><?= $u['status'] === 'active' ? 'Suspend' : 'Reinstate' ?></a></td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php require_once '../includes/footer.php'; ?>
