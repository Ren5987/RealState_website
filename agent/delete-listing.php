<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
require_role('agent');

$user = current_user();
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("DELETE FROM properties WHERE id = ? AND agent_id = ?");
$stmt->execute([$id, $user['id']]);

set_flash('success', 'Listing deleted.');
redirect(BASE_URL . '/agent/my-listings.php');
