<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
require_role('agent');

$user = current_user();
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ? AND agent_id = ?");
$stmt->execute([$id, $user['id']]);
$listing = $stmt->fetch();

if (!$listing) {
    set_flash('error', 'Listing not found.');
    redirect(BASE_URL . '/agent/my-listings.php');
}

$pageTitle = 'Edit Listing';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = clean($_POST['title'] ?? '');
    $description = clean($_POST['description'] ?? '');
    $property_type = clean($_POST['property_type'] ?? 'House');
    $listing_type = in_array($_POST['listing_type'] ?? '', ['sale','rent']) ? $_POST['listing_type'] : 'sale';
    $price = (float)($_POST['price'] ?? 0);
    $bedrooms = (int)($_POST['bedrooms'] ?? 0);
    $bathrooms = (int)($_POST['bathrooms'] ?? 0);
    $area_sqft = (float)($_POST['area_sqft'] ?? 0);
    $amenities = clean($_POST['amenities'] ?? '');
    $address = clean($_POST['address'] ?? '');
    $city = clean($_POST['city'] ?? '');
    $state = clean($_POST['state'] ?? '');
    $zip = clean($_POST['zip'] ?? '');
    $latitude = $_POST['latitude'] !== '' ? (float)$_POST['latitude'] : null;
    $longitude = $_POST['longitude'] !== '' ? (float)$_POST['longitude'] : null;

    if (!$title || !$price || !$address || !$city) $errors[] = 'Please fill in all required fields.';

    if (empty($errors)) {
        // Any edit sends it back to pending review, except we keep sold/rented status
        $newStatus = in_array($listing['status'], ['sold','rented']) ? $listing['status'] : 'pending';

        $stmt = $pdo->prepare("UPDATE properties SET title=?, description=?, property_type=?, listing_type=?, price=?, bedrooms=?, bathrooms=?, area_sqft=?, amenities=?, address=?, city=?, state=?, zip=?, latitude=?, longitude=?, status=? WHERE id=? AND agent_id=?");
        $stmt->execute([$title, $description, $property_type, $listing_type, $price, $bedrooms, $bathrooms, $area_sqft, $amenities, $address, $city, $state, $zip, $latitude, $longitude, $newStatus, $id, $user['id']]);

        if (!empty($_FILES['images']['name'][0])) {
            foreach ($_FILES['images']['name'] as $i => $name) {
                if ($_FILES['images']['error'][$i] !== UPLOAD_ERR_OK) continue;
                $file = [
                    'name' => $_FILES['images']['name'][$i], 'type' => $_FILES['images']['type'][$i],
                    'tmp_name' => $_FILES['images']['tmp_name'][$i], 'error' => $_FILES['images']['error'][$i], 'size' => $_FILES['images']['size'][$i],
                ];
                $path = upload_image($file);
                if ($path) $pdo->prepare("INSERT INTO property_images (property_id, image_path, is_primary) VALUES (?, ?, 0)")->execute([$id, $path]);
            }
        }

        set_flash('success', 'Listing updated. It has been resubmitted for review.');
        redirect(BASE_URL . '/agent/my-listings.php');
    }
}

$images = $pdo->prepare("SELECT * FROM property_images WHERE property_id = ?");
$images->execute([$id]);
$images = $images->fetchAll();

require_once '../includes/header.php';
?>
<div class="container py-4">
  <div class="row">
    <div class="col-lg-3 mb-4"><?php include '../includes/agent-sidebar.php'; ?></div>
    <div class="col-lg-9">
      <div class="dashboard-sidebar">
        <h4 class="fw-bold mb-4">Edit Listing</h4>
        <?php foreach ($errors as $e): ?><div class="alert alert-danger py-2 small"><?= clean($e) ?></div><?php endforeach; ?>

        <?php if (!empty($images)): ?>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Current Photos</label>
          <div class="d-flex flex-wrap gap-2">
            <?php foreach ($images as $img): ?>
              <img src="<?= BASE_URL ?>/<?= clean($img['image_path']) ?>" style="width:90px;height:70px;object-fit:cover;border-radius:8px;">
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label small fw-semibold">Title *</label>
              <input type="text" name="title" class="form-control" required value="<?= clean($listing['title']) ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Price (Rs.) *</label>
              <input type="number" step="0.01" name="price" class="form-control" required value="<?= clean($listing['price']) ?>">
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold">Description</label>
              <textarea name="description" class="form-control" rows="4"><?= clean($listing['description']) ?></textarea>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Property Type</label>
              <select name="property_type" class="form-select">
                <?php foreach (['House','Apartment','Villa','Condo','Land','Commercial'] as $t): ?>
                  <option <?= $listing['property_type'] === $t ? 'selected' : '' ?>><?= $t ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Listing Type</label>
              <select name="listing_type" class="form-select">
                <option value="sale" <?= $listing['listing_type'] === 'sale' ? 'selected' : '' ?>>For Sale</option>
                <option value="rent" <?= $listing['listing_type'] === 'rent' ? 'selected' : '' ?>>For Rent</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Area (sqft)</label>
              <input type="number" step="0.01" name="area_sqft" class="form-control" value="<?= clean($listing['area_sqft']) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-semibold">Bedrooms</label>
              <input type="number" name="bedrooms" class="form-control" value="<?= clean($listing['bedrooms']) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-semibold">Bathrooms</label>
              <input type="number" name="bathrooms" class="form-control" value="<?= clean($listing['bathrooms']) ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Amenities (comma separated)</label>
              <input type="text" name="amenities" class="form-control" value="<?= clean($listing['amenities']) ?>">
            </div>
            <div class="col-12"><hr></div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Address *</label>
              <input type="text" name="address" class="form-control" required value="<?= clean($listing['address']) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-semibold">City *</label>
              <input type="text" name="city" class="form-control" required value="<?= clean($listing['city']) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-semibold">State</label>
              <input type="text" name="state" class="form-control" value="<?= clean($listing['state']) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-semibold">Zip</label>
              <input type="text" name="zip" class="form-control" value="<?= clean($listing['zip']) ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Latitude</label>
              <input type="text" name="latitude" class="form-control" value="<?= clean($listing['latitude']) ?>">
            </div>
            <div class="col-md-5">
              <label class="form-label small fw-semibold">Longitude</label>
              <input type="text" name="longitude" class="form-control" value="<?= clean($listing['longitude']) ?>">
            </div>
            <div class="col-12"><hr></div>
            <div class="col-12">
              <label class="form-label small fw-semibold">Add More Photos</label>
              <input type="file" name="images[]" class="form-control" multiple accept="image/*">
            </div>
            <div class="col-12">
              <button class="btn btn-brand px-4">Save Changes</button>
              <a href="my-listings.php" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require_once '../includes/footer.php'; ?>
