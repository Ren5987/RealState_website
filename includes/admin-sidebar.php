<?php $current = basename($_SERVER['PHP_SELF']); ?>
<div class="dashboard-sidebar">
  <div class="text-center mb-3">
    <i class="bi bi-shield-lock-fill fs-1 text-brand"></i>
    <h6 class="fw-bold mt-1 mb-0"><?= clean($user['name']) ?></h6>
    <span class="badge bg-light text-dark border">Administrator</span>
  </div>
  <ul class="nav flex-column gap-1">
    <li><a class="nav-link <?= $current === 'dashboard.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a class="nav-link <?= $current === 'manage-listings.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/manage-listings.php"><i class="bi bi-houses"></i> Manage Listings</a></li>
    <li><a class="nav-link <?= $current === 'manage-agents.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/manage-agents.php"><i class="bi bi-person-badge"></i> Manage Agents</a></li>
    <li><a class="nav-link <?= $current === 'manage-users.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/manage-users.php"><i class="bi bi-people"></i> Manage Users</a></li>
    <li><a class="nav-link text-danger" href="<?= BASE_URL ?>/auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
  </ul>
</div>
