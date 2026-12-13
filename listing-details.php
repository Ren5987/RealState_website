<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

$user = current_user();
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT p.*, u.name AS agent_name, u.phone AS agent_phone, u.email AS agent_email, u.avatar AS agent_avatar
                        FROM properties p JOIN users u ON p.agent_id = u.id WHERE p.id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();

if (!$p || ($p['status'] !== 'approved' && (!$user || ($user['id'] != $p['agent_id'] && $user['role'] !== 'admin')))) {
    set_flash('error', 'That listing is not available.');
    redirect(BASE_URL . '/listings.php');
}

// increment views (only for approved, publicly viewed listings)
if ($p['status'] === 'approved') {
    $pdo->prepare("UPDATE properties SET views = views + 1 WHERE id = ?")->execute([$id]);
}

$images = $pdo->prepare("SELECT * FROM property_images WHERE property_id = ? ORDER BY is_primary DESC, id ASC");
$images->execute([$id]);
$images = $images->fetchAll();
if (empty($images)) $images = [['image_path' => 'assets/img/placeholder.jpg']];

$isFav = false;
if ($user) {
    $fs = $pdo->prepare("SELECT 1 FROM favorites WHERE user_id=? AND property_id=?");
    $fs->execute([$user['id'], $id]);
    $isFav = (bool)$fs->fetchColumn();
}

$similar = $pdo->prepare("SELECT * FROM properties WHERE city = ? AND id != ? AND status='approved' LIMIT 3");
$similar->execute([$p['city'], $id]);
$similar = $similar->fetchAll();

$pageTitle = $p['title'];
require_once 'includes/header.php';
?>

<div class="container py-4">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb small">
      <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Home</a></li>
      <li class="breadcrumb-item"><a href="listings.php" class="text-decoration-none">Listings</a></li>
      <li class="breadcrumb-item active"><?= clean($p['title']) ?></li>
    </ol>
  </nav>

  <div class="row g-4">
    <div class="col-lg-8">
      <div id="galleryCarousel" class="carousel slide rounded-4 overflow-hidden shadow-sm mb-4" data-bs-ride="carousel">
        <div class="carousel-inner">
          <?php foreach ($images as $i => $img): ?>
          <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
            <img src="<?= BASE_URL ?>/<?= clean($img['image_path']) ?>" class="d-block w-100" style="height:420px;object-fit:cover;" onerror="this.src='<?= BASE_URL ?>/assets/img/placeholder.jpg'">
          </div>
          <?php endforeach; ?>
        </div>
        <?php if (count($images) > 1): ?>
        <button class="carousel-control-prev" type="button" data-bs-target="#galleryCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
        <button class="carousel-control-next" type="button" data-bs-target="#galleryCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        <?php endif; ?>
      </div>

      <div class="d-flex justify-content-between align-items-start mb-2">
        <div>
          <span class="badge bg-brand mb-2">For <?= $p['listing_type'] === 'rent' ? 'Rent' : 'Sale' ?></span>
          <h3 class="fw-bold mb-1"><?= clean($p['title']) ?></h3>
          <p class="text-muted mb-0"><i class="bi bi-geo-alt"></i> <?= clean($p['address']) ?>, <?= clean($p['city']) ?><?= $p['state'] ? ', '.clean($p['state']) : '' ?></p>
        </div>
        <div class="text-end">
          <h4 class="fw-bold text-brand mb-0"><?= format_price($p['price']) ?><?= $p['listing_type'] === 'rent' ? '<span class="fs-6 text-muted">/mo</span>' : '' ?></h4>
          <?php if ($user && $user['role'] === 'buyer'): ?>
          <button class="btn btn-sm btn-outline-danger mt-2 fav-btn-inline" onclick="toggleFavorite(this, <?= $p['id'] ?>)" id="favInline">
            <i class="bi bi-heart<?= $isFav ? '-fill' : '' ?>"></i> <?= $isFav ? 'Saved' : 'Save' ?>
          </button>
          <?php endif; ?>
        </div>
      </div>

      <div class="d-flex gap-4 py-3 border-top border-bottom my-3 flex-wrap">
        <span><i class="bi bi-door-closed text-brand"></i> <?= (int)$p['bedrooms'] ?> Bedrooms</span>
        <span><i class="bi bi-droplet text-brand"></i> <?= (int)$p['bathrooms'] ?> Bathrooms</span>
        <span><i class="bi bi-rulers text-brand"></i> <?= number_format($p['area_sqft']) ?> sqft</span>
        <span><i class="bi bi-building text-brand"></i> <?= clean($p['property_type']) ?></span>
        <span><i class="bi bi-eye text-brand"></i> <?= (int)$p['views'] ?> views</span>
      </div>

      <h5 class="fw-semibold">Description</h5>
      <p class="text-muted"><?= nl2br(clean($p['description'])) ?></p>

      <?php if (!empty($p['amenities'])): ?>
      <h5 class="fw-semibold mt-4">Amenities</h5>
      <div class="d-flex flex-wrap gap-2">
        <?php foreach (explode(',', $p['amenities']) as $a): if (trim($a) === '') continue; ?>
          <span class="badge bg-light text-dark border"><i class="bi bi-check-circle text-brand"></i> <?= clean(trim($a)) ?></span>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

      <?php if ($p['latitude'] && $p['longitude']): ?>
      <h5 class="fw-semibold mt-4">Location</h5>
      <div id="map" style="height:320px;"></div>
      <?php endif; ?>

      <?php if (!empty($similar)): ?>
      <h5 class="fw-semibold mt-5 mb-3">Similar Properties in <?= clean($p['city']) ?></h5>
      <div class="row g-4">
        <?php foreach ($similar as $sp): include 'includes/property-card.php'; ?>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>

    <div class="col-lg-4">
      <div class="dashboard-sidebar mb-4">
        <div class="d-flex align-items-center gap-2 mb-3">
          <div class="feature-icon"><i class="bi bi-person"></i></div>
          <div>
            <h6 class="mb-0 fw-semibold"><?= clean($p['agent_name']) ?></h6>
            <span class="small text-muted">Listing Agent</span>
          </div>
        </div>
        <p class="small text-muted mb-1"><i class="bi bi-telephone"></i> <?= clean($p['agent_phone'] ?: 'Not provided') ?></p>
        <p class="small text-muted mb-3"><i class="bi bi-envelope"></i> <?= clean($p['agent_email']) ?></p>

        <?php if ($user && $user['id'] != $p['agent_id']): ?>
        <a href="user/messages.php?to=<?= $p['agent_id'] ?>&property_id=<?= $p['id'] ?>" class="btn btn-outline-brand btn-sm w-100 mb-3">
          <i class="bi bi-chat-dots"></i> Message Agent
        </a>
        <?php endif; ?>

        <hr>
        <h6 class="fw-semibold">Request Information</h6>
        <form method="POST" action="process-inquiry.php">
          <input type="hidden" name="property_id" value="<?= $p['id'] ?>">
          <input type="text" name="name" class="form-control form-control-sm mb-2" placeholder="Your Name" value="<?= $user ? clean($user['name']) : '' ?>" required>
          <input type="email" name="email" class="form-control form-control-sm mb-2" placeholder="Email" value="<?= $user ? clean($user['email']) : '' ?>" required>
          <input type="text" name="phone" class="form-control form-control-sm mb-2" placeholder="Phone">
          <textarea name="message" class="form-control form-control-sm mb-2" rows="3" placeholder="I'm interested in this property..." required>I'm interested in "<?= clean($p['title']) ?>". Please contact me with more details.</textarea>
          <button class="btn btn-brand btn-sm w-100">Send Inquiry</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php if ($p['latitude'] && $p['longitude']): ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
  const map = L.map('map').setView([<?= $p['latitude'] ?>, <?= $p['longitude'] ?>], 15);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap contributors' }).addTo(map);
  L.marker([<?= $p['latitude'] ?>, <?= $p['longitude'] ?>]).addTo(map).bindPopup(<?= json_encode($p['title']) ?>);
</script>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
