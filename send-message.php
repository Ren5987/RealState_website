<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(BASE_URL . '/index.php');

$user = current_user();
$receiverId = (int)($_POST['receiver_id'] ?? 0);
$propertyId = (int)($_POST['property_id'] ?? 0) ?: null;
$message = clean($_POST['message'] ?? '');
$redirectTo = $_POST['redirect_to'] ?? (BASE_URL . '/index.php');

if ($receiverId && $message) {
    $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, property_id, message) VALUES (?, ?, ?, ?)")
        ->execute([$user['id'], $receiverId, $propertyId, $message]);
}

// redirect_to comes from PHP_SELF (e.g. /realestate/user/messages.php?to=5) - domain-root relative already.
$safePath = preg_replace('/[^a-zA-Z0-9\/\?\=\&\_\-\.]/', '', $redirectTo);
if ($safePath === '' || $safePath[0] !== '/') $safePath = '/' . $safePath;
redirect($safePath);
