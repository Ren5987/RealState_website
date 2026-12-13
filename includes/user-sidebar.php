<?php $current = basename($_SERVER['PHP_SELF']); ?>
<div class="dashboard-sidebar">
  <div class="text-center mb-3">
    <i class="bi bi-person-circle fs-1 text-brand"></i>
    <h6 class="fw-bold mt-1 mb-0"><?= clean($user['name']) ?></h6>
    <span class="badge bg-light text-dark border">Buyer Account</span>
  </div>
  <ul class="nav flex-column gap-1">
    <li><a class="nav-link <?= $current === 'dashboard.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/user/dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a class="nav-link <?= $current === 'favorites.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/user/favorites.php"><i class="bi bi-heart"></i> Saved Properties</a></li>
    <li><a class="nav-link <?= $current === 'messages.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/user/messages.php"><i class="bi bi-chat-dots"></i> Messages</a></li>
    <li><a class="nav-link" href="<?= BASE_URL ?>/listings.php"><i class="bi bi-search"></i> Browse Listings</a></li>
    <li><a class="nav-link text-danger" href="<?= BASE_URL ?>/auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
  </ul>
</div>
