<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
require_role('buyer');

$user = current_user();
$pageTitle = 'Saved Properties';

$stmt = $pdo->prepare("SELECT p.* FROM favorites f JOIN properties p ON f.property_id = p.id WHERE f.user_id = ? ORDER BY f.created_at DESC");
$stmt->execute([$user['id']]);
$favorites = $stmt->fetchAll();

require_once '../includes/header.php';
?>
<div class="container py-4">
  <div class="row">
    <div class="col-lg-3 mb-4"><?php include '../includes/user-sidebar.php'; ?></div>
    <div class="col-lg-9">
      <h4 class="fw-bold mb-4">Saved Properties</h4>
      <div class="row g-4">
        <?php if (empty($favorites)): ?>
          <p class="text-muted">No saved properties yet. <a href="<?= BASE_URL ?>/listings.php">Browse listings</a> and tap the heart icon to save one.</p>
        <?php else: foreach ($favorites as $p): include '../includes/property-card.php'; endforeach; endif; ?>
      </div>
    </div>
  </div>
</div>
<?php require_once '../includes/footer.php'; ?>
