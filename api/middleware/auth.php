<?php
// api/middleware/auth.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isAuthenticated() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isAuthenticated()) {
        header("Location: /login.php");
        exit();
    }
}

function requireRole($allowed_roles) {
    requireLogin();
    
    // Convert single role string to array
    if (!is_array($allowed_roles)) {
        $allowed_roles = [$allowed_roles];
    }
    
    if (!in_array($_SESSION['role'], $allowed_roles)) {
        // Redirect to their appropriate dashboard or show error
        $role = $_SESSION['role'];
        if ($role == 'admin') {
            header("Location: /admin/dashboard.php");
        } elseif ($role == 'transporter') {
            header("Location: /transporter/dashboard.php");
        } elseif ($role == 'driver') {
            header("Location: /driver/dashboard.php");
        } else {
             // Fallback
            echo "Access Denied. You do not have permission to view this page.";
            exit();
        }
        exit();
    }
}

// API Middleware versions (returning JSON instead of redirect)
function apiRequireLogin() {
    if (!isAuthenticated()) {
        http_response_code(401);
        echo json_encode(["message" => "Unauthorized access. Please login."]);
        exit();
    }
}

function apiRequireRole($allowed_roles) {
    apiRequireLogin();
    
    if (!is_array($allowed_roles)) {
        $allowed_roles = [$allowed_roles];
    }
    
    if (!in_array($_SESSION['role'], $allowed_roles)) {
        http_response_code(403);
        echo json_encode(["message" => "Access denied. Insufficient permissions."]);
        exit();
    }
}
?>
