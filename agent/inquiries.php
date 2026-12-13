<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
require_role('agent');

$user = current_user();
$pageTitle = 'Inquiries';

if (isset($_GET['mark_closed'])) {
    $pdo->prepare("UPDATE inquiries SET status='closed' WHERE id=? AND agent_id=?")->execute([(int)$_GET['mark_closed'], $user['id']]);
    redirect(BASE_URL . '/agent/inquiries.php');
}

$stmt = $pdo->prepare("SELECT i.*, p.title AS property_title FROM inquiries i JOIN properties p ON i.property_id = p.id WHERE i.agent_id = ? ORDER BY i.created_at DESC");
$stmt->execute([$user['id']]);
$inquiries = $stmt->fetchAll();

require_once '../includes/header.php';
?>
<div class="container py-4">
  <div class="row">
    <div class="col-lg-3 mb-4"><?php include '../includes/agent-sidebar.php'; ?></div>
    <div class="col-lg-9">
      <h4 class="fw-bold mb-4">Inquiries</h4>
      <?php if (empty($inquiries)): ?>
        <p class="text-muted">No inquiries yet.</p>
      <?php else: foreach ($inquiries as $i): ?>
        <div class="dashboard-sidebar mb-3">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <h6 class="fw-semibold mb-1"><?= clean($i['name']) ?> <span class="badge bg-<?= $i['status'] === 'new' ? 'warning text-dark' : 'secondary' ?>"><?= ucfirst($i['status']) ?></span></h6>
              <p class="small text-muted mb-1">Re: <a href="<?= BASE_URL ?>/listing-details.php?id=<?= $i['property_id'] ?>"><?= clean($i['property_title']) ?></a></p>
              <p class="small mb-1"><?= nl2br(clean($i['message'])) ?></p>
              <p class="small text-muted mb-0"><i class="bi bi-envelope"></i> <?= clean($i['email']) ?> <?= $i['phone'] ? ' &middot; <i class="bi bi-telephone"></i> ' . clean($i['phone']) : '' ?></p>
            </div>
            <div class="text-end">
              <span class="small text-muted d-block mb-2"><?= time_ago($i['created_at']) ?></span>
              <?php if ($i['status'] !== 'closed'): ?>
                <a href="?mark_closed=<?= $i['id'] ?>" class="btn btn-sm btn-outline-secondary">Mark Closed</a>
              <?php endif; ?>
              <?php if ($i['user_id']): ?>
                <a href="messages.php?to=<?= $i['user_id'] ?>&property_id=<?= $i['property_id'] ?>" class="btn btn-sm btn-brand">Reply</a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</div>
<?php require_once '../includes/footer.php'; ?>
