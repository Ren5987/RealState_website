<?php
// $pageTitle and $user are expected to be set by the including page
if (!isset($pageTitle)) $pageTitle = 'Home';

// Figure out the correct dashboard link based on role
$dashboardLink = BASE_URL . '/index.php';
if ($user) {
    if (($user['role'] ?? '') === 'agent') {
        $dashboardLink = BASE_URL . '/agent/dashboard.php';
    } elseif (($user['role'] ?? '') === 'admin') {
        $dashboardLink = BASE_URL . '/admin/dashboard.php';
    } else {
        $dashboardLink = BASE_URL . '/user/dashboard.php';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?> | RealEstate</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
  <!-- Site CSS -->
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">
    <a class="navbar-brand" href="<?= BASE_URL ?>/index.php">
      <i class="bi bi-houses-fill"></i> RealEstate
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <li class="nav-item">
          <a class="nav-link <?= $pageTitle === 'Home' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $pageTitle === 'Listings' ? 'active' : '' ?>" href="<?= BASE_URL ?>/listings.php">Listings</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $pageTitle === 'Agents' ? 'active' : '' ?>" href="<?= BASE_URL ?>/agents.php">Agents</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $pageTitle === 'Contact' ? 'active' : '' ?>" href="<?= BASE_URL ?>/contact.php">Contact</a>
        </li>

        <?php if ($user): ?>
          <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>/messages.php"><i class="bi bi-chat-dots"></i></a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
              <?= htmlspecialchars($user['name'] ?? 'Account') ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="<?= $dashboardLink ?>">Dashboard</a></li>
              <?php if (($user['role'] ?? '') === 'agent'): ?>
                <li><a class="dropdown-item" href="<?= BASE_URL ?>/agent/my-listings.php">My Listings</a></li>
                <li><a class="dropdown-item" href="<?= BASE_URL ?>/agent/add-listing.php">Add Listing</a></li>
              <?php endif; ?>
              <li><a class="dropdown-item" href="<?= BASE_URL ?>/profile.php">Profile</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="<?= BASE_URL ?>/auth/logout.php">Logout</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>/auth/login.php">Login</a>
          </li>
          <li class="nav-item">
            <a class="btn btn-brand btn-sm ms-lg-2" href="<?= BASE_URL ?>/auth/register.php">Sign Up</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>  