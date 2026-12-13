<?php
// ================= HELPER FUNCTIONS =================

function clean($str) {
    return htmlspecialchars(trim($str ?? ''), ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function set_flash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash() {
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function format_price($price) {
    return 'Rs. ' . number_format((float)$price, 0);
}

function time_ago($datetime) {
    $diff = time() - strtotime($datetime);
    if ($diff < 60) return $diff . 's ago';
    if ($diff < 3600) return floor($diff / 60) . 'm ago';
    if ($diff < 86400) return floor($diff / 3600) . 'h ago';
    if ($diff < 2592000) return floor($diff / 86400) . 'd ago';
    return date('M j, Y', strtotime($datetime));
}

// Upload an image file, returns the relative path stored in DB, or false on failure
function upload_image($file, $destFolder = 'assets/uploads/properties/') {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) return false;

    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) return false;

    // 5MB max
    if ($file['size'] > 5 * 1024 * 1024) return false;

    $filename = uniqid('img_', true) . '.' . $ext;
    $targetPath = __DIR__ . '/../' . $destFolder . $filename;

    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return $destFolder . $filename;
    }
    return false;
}

function get_property_image($pdo, $propertyId) {
    $stmt = $pdo->prepare("SELECT image_path FROM property_images WHERE property_id = ? ORDER BY is_primary DESC, id ASC LIMIT 1");
    $stmt->execute([$propertyId]);
    $row = $stmt->fetch();
    return $row ? $row['image_path'] : 'assets/img/placeholder.jpg';
}

function unread_message_count($pdo, $userId) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM messages WHERE receiver_id = ? AND is_read = 0");
    $stmt->execute([$userId]);
    return (int)$stmt->fetchColumn();
}
