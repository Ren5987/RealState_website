<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

$user = current_user();
$pageTitle = 'Browse Listings';

// ---- Build filter query ----
$where = ["status = 'approved'"];
$params = [];

if (!empty($_GET['city'])) { $where[] = "city LIKE ?"; $params[] = '%' . $_GET['city'] . '%'; }
if (!empty($_GET['property_type'])) { $where[] = "property_type = ?"; $params[] = $_GET['property_type']; }
if (!empty($_GET['listing_type'])) { $where[] = "listing_type = ?"; $params[] = $_GET['listing_type']; }
if (!empty($_GET['max_price'])) { $where[] = "price <= ?"; $params[] = $_GET['max_price']; }
if (!empty($_GET['min_price'])) { $where[] = "price >= ?"; $params[] = $_GET['min_price']; }
if (!empty($_GET['bedrooms'])) { $where[] = "bedrooms >= ?"; $params[] = $_GET['bedrooms']; }
if (!empty($_GET['q'])) { $where[] = "(title LIKE ? OR description LIKE ?)"; $params[] = '%'.$_GET['q'].'%'; $params[] = '%'.$_GET['q'].'%'; }

$sql = "SELECT * FROM properties WHERE " . implode(' AND ', $where);

$sort = $_GET['sort'] ?? 'newest';
switch ($sort) {
    case 'price_low': $sql .= " ORDER BY price ASC"; break;
    case 'price_high': $sql .= " ORDER BY price DESC"; break;
    default: $sql .= " ORDER BY created_at DESC";
}

// Pagination
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 9;
$countStmt = $pdo->prepare(str_replace('SELECT *', 'SELECT COUNT(*)', $sql));
$countStmt->execute($params);
$total = $countStmt->fetchColumn();
$totalPages = max(1, ceil($total / $perPage));

$sql .= " LIMIT $perPage OFFSET " . (($page - 1) * $perPage);
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$properties = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<div class="container py-4">
  <h3 class="fw-bold mb-4">Browse Properties <span class="text-muted fs-6">(<?= number_format($total) ?> found)</span></h3>

  <div class="row">
    <div class="col-lg-3 mb-4">
      <div class="dashboard-sidebar">
        <form method="GET">
          <label class="form-label small fw-semibold">Keyword</label>
          <input type="text" name="q" class="form-control form-control-sm mb-3" value="<?= clean($_GET['q'] ?? '') ?>" placeholder="Search title or description">

          <label class="form-label small fw-semibold">City</label>
          <input type="text" name="city" class="form-control form-control-sm mb-3" value="<?= clean($_GET['city'] ?? '') ?>">

          <label class="form-label small fw-semibold">Property Type</label>
          <select name="property_type" class="form-select form-select-sm mb-3">
            <option value="">Any</option>
            <?php foreach (['House','Apartment','Villa','Condo','Land','Commercial'] as $t): ?>
              <option <?= (($_GET['property_type'] ?? '') === $t) ? 'selected' : '' ?>><?= $t ?></option>
            <?php endforeach; ?>
          </select>

          <label class="form-label small fw-semibold">Purpose</label>
          <select name="listing_type" class="form-select form-select-sm mb-3">
            <option value="">Any</option>
            <option value="sale" <?= (($_GET['listing_type'] ?? '') === 'sale') ? 'selected' : '' ?>>For Sale</option>
            <option value="rent" <?= (($_GET['listing_type'] ?? '') === 'rent') ? 'selected' : '' ?>>For Rent</option>
          </select>

          <label class="form-label small fw-semibold">Price Range</label>
          <div class="d-flex gap-2 mb-3">
            <input type="number" name="min_price" class="form-control form-control-sm" placeholder="Min" value="<?= clean($_GET['min_price'] ?? '') ?>">
            <input type="number" name="max_price" class="form-control form-control-sm" placeholder="Max" value="<?= clean($_GET['max_price'] ?? '') ?>">
          </div>

          <label class="form-label small fw-semibold">Min Bedrooms</label>
          <select name="bedrooms" class="form-select form-select-sm mb-3">
            <option value="">Any</option>
            <?php for ($i=1;$i<=5;$i++): ?><option value="<?= $i ?>" <?= (($_GET['bedrooms'] ?? '') == $i) ? 'selected' : '' ?>><?= $i ?>+</option><?php endfor; ?>
          </select>

          <button class="btn btn-brand btn-sm w-100">Apply Filters</button>
          <a href="listings.php" class="btn btn-outline-secondary btn-sm w-100 mt-2">Clear</a>
        </form>
      </div>
    </div>

    <div class="col-lg-9">
      <div class="d-flex justify-content-end mb-3">
        <form method="GET" id="sortForm" class="d-flex align-items-center gap-2">
          <?php foreach ($_GET as $k => $v) if ($k !== 'sort') echo '<input type="hidden" name="'.clean($k).'" value="'.clean($v).'">'; ?>
          <label class="small text-muted mb-0">Sort:</label>
          <select name="sort" class="form-select form-select-sm" style="width:auto" onchange="document.getElementById('sortForm').submit()">
            <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest</option>
            <option value="price_low" <?= $sort === 'price_low' ? 'selected' : '' ?>>Price: Low to High</option>
            <option value="price_high" <?= $sort === 'price_high' ? 'selected' : '' ?>>Price: High to Low</option>
          </select>
        </form>
      </div>

      <div class="row g-4">
        <?php if (empty($properties)): ?>
          <div class="col-12 text-center py-5">
            <i class="bi bi-house-x fs-1 text-muted"></i>
            <p class="text-muted mt-2">No properties match your filters.</p>
          </div>
        <?php else: foreach ($properties as $p): include 'includes/property-card.php'; endforeach; endif; ?>
      </div>

      <?php if ($totalPages > 1): ?>
      <nav class="mt-4">
        <ul class="pagination justify-content-center">
          <?php for ($i = 1; $i <= $totalPages; $i++):
            $q = $_GET; $q['page'] = $i; ?>
            <li class="page-item <?= $i === $page ? 'active' : '' ?>">
              <a class="page-link" href="?<?= http_build_query($q) ?>"><?= $i ?></a>
            </li>
          <?php endfor; ?>
        </ul>
      </nav>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
