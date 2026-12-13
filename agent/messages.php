<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
require_role('agent');

$user = current_user();
$pageTitle = 'Messages';
$sidebarPath = __DIR__ . '/../includes/agent-sidebar.php';

require_once '../includes/header.php';
require_once '../includes/messages-page.php';
require_once '../includes/footer.php';
