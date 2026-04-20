<?php
session_start();

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/functions.php';

$database = new Database();
$db = $database->getConnection();

// global cart count for navbar
$user_id = $_SESSION['user_id'] ?? null;
$cart_count = getCartCount($db, $user_id);