<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

header('Content-Type: application/json');

if (!is_logged_in()) {
    echo json_encode(['status' => 'login_required']);
    exit;
}

$user = current_user();
$propertyId = (int)($_POST['property_id'] ?? 0);

if (!$propertyId) {
    echo json_encode(['status' => 'error']);
    exit;
}

$check = $pdo->prepare("SELECT id FROM favorites WHERE user_id = ? AND property_id = ?");
$check->execute([$user['id'], $propertyId]);
$existing = $check->fetch();

if ($existing) {
    $pdo->prepare("DELETE FROM favorites WHERE id = ?")->execute([$existing['id']]);
    echo json_encode(['status' => 'removed']);
} else {
    $pdo->prepare("INSERT INTO favorites (user_id, property_id) VALUES (?, ?)")->execute([$user['id'], $propertyId]);
    echo json_encode(['status' => 'added']);
}
