<?php
// Session helper functions

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['username']);
}

// Check if user is admin
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Check if user is student
function isStudent() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'student';
}

// Check if user is superadmin
function isSuperAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'superadmin';
}

// Get current user ID
function getUserId() {
    return isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
}

// Get current username
function getUsername() {
    return isset($_SESSION['username']) ? $_SESSION['username'] : null;
}

// Get current user role
function getUserRole() {
    return isset($_SESSION['role']) ? $_SESSION['role'] : null;
}

// Require login - redirect to login if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /quizyall/login');
        exit();
    }
}

// Require admin - redirect if not admin or superadmin
function requireAdmin() {
    requireLogin();
    if (!isAdmin() && !isSuperAdmin()) {
        header('Location: /quizyall/dashboard');
        exit();
    }
}

// Require student - redirect if not student
function requireStudent() {
    requireLogin();
    if (!isStudent()) {
        header('Location: /quizyall/admin');
        exit();
    }
}

?>

