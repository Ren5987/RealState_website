<?php $current = basename($_SERVER['PHP_SELF']); ?>
<div class="dashboard-sidebar">
  <div class="text-center mb-3">
    <i class="bi bi-person-badge fs-1 text-brand"></i>
    <h6 class="fw-bold mt-1 mb-0"><?= clean($user['name']) ?></h6>
    <span class="badge bg-light text-dark border">Agent Account</span>
  </div>
  <ul class="nav flex-column gap-1">
    <li><a class="nav-link <?= $current === 'dashboard.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/agent/dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a class="nav-link <?= $current === 'my-listings.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/agent/my-listings.php"><i class="bi bi-houses"></i> My Listings</a></li>
    <li><a class="nav-link <?= $current === 'add-listing.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/agent/add-listing.php"><i class="bi bi-plus-circle"></i> Add Listing</a></li>
    <li><a class="nav-link <?= $current === 'inquiries.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/agent/inquiries.php"><i class="bi bi-envelope-paper"></i> Inquiries</a></li>
    <li><a class="nav-link <?= $current === 'messages.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/agent/messages.php"><i class="bi bi-chat-dots"></i> Messages</a></li>
    <li><a class="nav-link text-danger" href="<?= BASE_URL ?>/auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
  </ul>
</div>
