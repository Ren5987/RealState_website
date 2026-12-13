<?php
// Expects $p (a property row from DB) and $pdo and $user in scope
$img = get_property_image($pdo, $p['id']);
$isFav = false;
if (!empty($user)) {
    $fs = $pdo->prepare("SELECT 1 FROM favorites WHERE user_id=? AND property_id=?");
    $fs->execute([$user['id'], $p['id']]);
    $isFav = (bool)$fs->fetchColumn();
}
?>
<div class="col-md-6 col-lg-4">
  <div class="property-card">
    <div class="card-img-wrap">
      <a href="<?= BASE_URL ?>/listing-details.php?id=<?= $p['id'] ?>">
        <img src="<?= BASE_URL ?>/<?= clean($img) ?>" alt="<?= clean($p['title']) ?>" onerror="this.src='<?= BASE_URL ?>/assets/img/placeholder.jpg'">
      </a>
      <span class="listing-badge">For <?= $p['listing_type'] === 'rent' ? 'Rent' : 'Sale' ?></span>
      <?php if (!empty($user) && $user['role'] === 'buyer'): ?>
      <button class="fav-btn <?= $isFav ? 'active' : '' ?>" onclick="toggleFavorite(this, <?= $p['id'] ?>)">
        <i class="bi bi-heart<?= $isFav ? '-fill' : '' ?>"></i>
      </button>
      <?php endif; ?>
      <span class="price-tag"><?= format_price($p['price']) ?><?= $p['listing_type'] === 'rent' ? '/mo' : '' ?></span>
    </div>
    <div class="card-body">
      <h6 class="fw-semibold mb-1 text-truncate"><a href="<?= BASE_URL ?>/listing-details.php?id=<?= $p['id'] ?>" class="text-dark text-decoration-none"><?= clean($p['title']) ?></a></h6>
      <p class="text-muted small mb-2"><i class="bi bi-geo-alt"></i> <?= clean($p['city']) ?><?= $p['state'] ? ', ' . clean($p['state']) : '' ?></p>
      <div class="d-flex gap-3 small text-muted">
        <span><i class="bi bi-door-closed"></i> <?= (int)$p['bedrooms'] ?> Beds</span>
        <span><i class="bi bi-droplet"></i> <?= (int)$p['bathrooms'] ?> Baths</span>
        <span><i class="bi bi-rulers"></i> <?= number_format($p['area_sqft']) ?> sqft</span>
      </div>
    </div>
  </div>
</div>
