<?php
// Admin Router - handles /admin routes
session_start();

// Check if user is trying to access admin panel
$request_uri = $_SERVER['REQUEST_URI'];

// If accessing /admin directly, redirect to login
if ($request_uri === '/admin' || $request_uri === '/admin/') {
    header('Location: /admin-simple.html');
    exit;
}

// If accessing /admin/dashboard, check session and redirect
if ($request_uri === '/admin/dashboard') {
    // Check if user is logged in
    if (!isset($_SESSION['admin_id'])) {
        header('Location: /admin-simple.html');
        exit;
    }
    
    // User is logged in, show admin panel
    include 'admin-free-entry.html';
    exit;
}

// Default: redirect to login
header('Location: /admin-simple.html');
exit;
?>

