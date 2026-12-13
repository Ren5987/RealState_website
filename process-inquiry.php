<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(BASE_URL . '/listings.php');

$user = current_user();
$propertyId = (int)($_POST['property_id'] ?? 0);
$name = clean($_POST['name'] ?? '');
$email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
$phone = clean($_POST['phone'] ?? '');
$message = clean($_POST['message'] ?? '');

if (!$propertyId || !$name || !$email || !$message) {
    set_flash('error', 'Please fill in all required fields.');
    redirect(BASE_URL . '/listing-details.php?id=' . $propertyId);
}

$stmt = $pdo->prepare("SELECT agent_id, title FROM properties WHERE id = ?");
$stmt->execute([$propertyId]);
$property = $stmt->fetch();

if (!$property) {
    set_flash('error', 'That property no longer exists.');
    redirect(BASE_URL . '/listings.php');
}

$pdo->prepare("INSERT INTO inquiries (property_id, user_id, agent_id, name, email, phone, message) VALUES (?, ?, ?, ?, ?, ?, ?)")
    ->execute([$propertyId, $user['id'] ?? null, $property['agent_id'], $name, $email, $phone, $message]);

// Also drop it into the messaging system so the agent sees it in their inbox
if ($user) {
    $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, property_id, message) VALUES (?, ?, ?, ?)")
        ->execute([$user['id'], $property['agent_id'], $propertyId, $message]);
}

set_flash('success', 'Your inquiry was sent to the agent!');
redirect(BASE_URL . '/listing-details.php?id=' . $propertyId);
