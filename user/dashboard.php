<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
require_role('buyer');

$user = current_user();
$pageTitle = 'My Dashboard';

$favCount = $pdo->prepare("SELECT COUNT(*) FROM favorites WHERE user_id = ?");
$favCount->execute([$user['id']]);
$favCount = $favCount->fetchColumn();

$inqCount = $pdo->prepare("SELECT COUNT(*) FROM inquiries WHERE user_id = ?");
$inqCount->execute([$user['id']]);
$inqCount = $inqCount->fetchColumn();

$unread = unread_message_count($pdo, $user['id']);

$recentFavs = $pdo->prepare("SELECT p.* FROM favorites f JOIN properties p ON f.property_id = p.id WHERE f.user_id = ? ORDER BY f.created_at DESC LIMIT 3");
$recentFavs->execute([$user['id']]);
$recentFavs = $recentFavs->fetchAll();

require_once '../includes/header.php';
?>
<div class="container py-4">
  <div class="row">
    <div class="col-lg-3 mb-4">
      <?php include '../includes/user-sidebar.php'; ?>
    </div>
    <div class="col-lg-9">
      <h4 class="fw-bold mb-4">Welcome back, <?= clean($user['name']) ?> 👋</h4>
      <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="stat-card c1"><i class="bi bi-heart-fill fs-3"></i><h3 class="mt-2 mb-0"><?= $favCount ?></h3><small>Saved Properties</small></div></div>
        <div class="col-md-4"><div class="stat-card c2"><i class="bi bi-envelope-paper-fill fs-3"></i><h3 class="mt-2 mb-0"><?= $inqCount ?></h3><small>Inquiries Sent</small></div></div>
        <div class="col-md-4"><div class="stat-card c3"><i class="bi bi-chat-dots-fill fs-3"></i><h3 class="mt-2 mb-0"><?= $unread ?></h3><small>Unread Messages</small></div></div>
      </div>

      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Recently Saved</h6>
        <a href="favorites.php" class="small">View all</a>
      </div>
      <div class="row g-4">
        <?php if (empty($recentFavs)): ?>
          <p class="text-muted small">You haven't saved any properties yet. <a href="<?= BASE_URL ?>/listings.php">Browse listings</a></p>
        <?php else: foreach ($recentFavs as $p): include '../includes/property-card.php'; endforeach; endif; ?>
      </div>
    </div>
  </div>
</div>
<?php require_once '../includes/footer.php'; ?>
