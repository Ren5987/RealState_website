<?php
// Must be included AFTER session_start() and database.php

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function current_user() {
    global $pdo;
    if (!is_logged_in()) return null;
    static $cached = null;
    if ($cached !== null) return $cached;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $cached = $stmt->fetch();
    return $cached;
}

function require_login() {
    if (!is_logged_in()) {
        set_flash('error', 'Please log in to continue.');
        redirect(BASE_URL . '/auth/login.php');
    }
}

function require_role($role) {
    require_login();
    $user = current_user();
    $roles = is_array($role) ? $role : [$role];
    if (!$user || !in_array($user['role'], $roles)) {
        set_flash('error', 'You do not have permission to access that page.');
        redirect(BASE_URL . '/index.php');
    }
}
