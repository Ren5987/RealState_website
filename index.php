<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

$user = current_user();
$pageTitle = 'Home';

// Featured listings
$featured = $pdo->query("SELECT * FROM properties WHERE status='approved' AND featured=1 ORDER BY created_at DESC LIMIT 6")->fetchAll();
if (count($featured) < 6) {
    $more = $pdo->prepare("SELECT * FROM properties WHERE status='approved' ORDER BY created_at DESC LIMIT ?");
    $limit = 6 - count($featured);
    $more->bindValue(1, $limit, PDO::PARAM_INT);
    $more->execute();
    $extra = $more->fetchAll();
    $ids = array_column($featured, 'id');
    foreach ($extra as $e) if (!in_array($e['id'], $ids)) $featured[] = $e;
}

$totalListings = $pdo->query("SELECT COUNT(*) FROM properties WHERE status='approved'")->fetchColumn();
$totalAgents = $pdo->query("SELECT COUNT(*) FROM users WHERE role='agent' AND agent_status='approved'")->fetchColumn();
$cities = $pdo->query("SELECT DISTINCT city FROM properties WHERE status='approved' ORDER BY city LIMIT 8")->fetchAll(PDO::FETCH_COLUMN);

require_once 'includes/header.php';
?>

<section class="hero-section text-center">
  <div class="container">
    <h1 class="fw-bold">Find Your Perfect Place to Call Home</h1>
    <p class="lead opacity-75 mb-0">Browse thousands of listings for sale and rent, posted by trusted local agents.</p>
  </div>
</section>

<div class="container">
  <div class="search-card">
    <form action="listings.php" method="GET" class="row g-2 align-items-end">
      <div class="col-md-3">
        <label class="form-label small text-muted mb-1">Location</label>
        <input type="text" name="city" class="form-control" placeholder="City e.g. Kathmandu">
      </div>
      <div class="col-md-2">
        <label class="form-label small text-muted mb-1">Type</label>
        <select name="property_type" class="form-select">
          <option value="">Any Type</option>
          <option>House</option><option>Apartment</option><option>Villa</option><option>Condo</option><option>Land</option><option>Commercial</option>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label small text-muted mb-1">Purpose</label>
        <select name="listing_type" class="form-select">
          <option value="">Buy or Rent</option>
          <option value="sale">For Sale</option>
          <option value="rent">For Rent</option>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label small text-muted mb-1">Max Price</label>
        <input type="number" name="max_price" class="form-control" placeholder="Any">
      </div>
      <div class="col-md-3">
        <button class="btn btn-brand w-100"><i class="bi bi-search"></i> Search Properties</button>
      </div>
    </form>
  </div>
</div>

<div class="container my-5">
  <div class="row text-center g-4">
    <div class="col-6 col-md-3">
      <h3 class="fw-bold text-brand mb-0"><?= number_format($totalListings) ?>+</h3>
      <p class="text-muted small mb-0">Active Listings</p>
    </div>
    <div class="col-6 col-md-3">
      <h3 class="fw-bold text-brand mb-0"><?= number_format($totalAgents) ?>+</h3>
      <p class="text-muted small mb-0">Verified Agents</p>
    </div>
    <div class="col-6 col-md-3">
      <h3 class="fw-bold text-brand mb-0"><?= count($cities) ?>+</h3>
      <p class="text-muted small mb-0">Cities Covered</p>
    </div>
    <div class="col-6 col-md-3">
      <h3 class="fw-bold text-brand mb-0">24/7</h3>
      <p class="text-muted small mb-0">Agent Messaging</p>
    </div>
  </div>
</div>

<div class="container my-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Featured Properties</h3>
    <a href="listings.php" class="btn btn-outline-brand btn-sm">View All <i class="bi bi-arrow-right"></i></a>
  </div>
  <div class="row g-4">
    <?php if (empty($featured)): ?>
      <p class="text-muted">No listings yet. Check back soon!</p>
    <?php else: foreach ($featured as $p): include 'includes/property-card.php'; endforeach; endif; ?>
  </div>
</div>

<div class="container my-5">
  <div class="row g-4 text-center">
    <div class="col-md-4">
      <div class="feature-icon mx-auto mb-3"><i class="bi bi-search"></i></div>
      <h6 class="fw-semibold">Smart Search</h6>
      <p class="text-muted small">Filter by location, price, type and more to find exactly what you need.</p>
    </div>
    <div class="col-md-4">
      <div class="feature-icon mx-auto mb-3"><i class="bi bi-shield-check"></i></div>
      <h6 class="fw-semibold">Verified Agents</h6>
      <p class="text-muted small">Every agent listing is reviewed by our admin team before it goes live.</p>
    </div>
    <div class="col-md-4">
      <div class="feature-icon mx-auto mb-3"><i class="bi bi-chat-dots"></i></div>
      <h6 class="fw-semibold">Direct Messaging</h6>
      <p class="text-muted small">Message agents directly and track every inquiry from your dashboard.</p>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
