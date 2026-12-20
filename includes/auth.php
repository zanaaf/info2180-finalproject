<?php
/* File: includes/auth.php
 * Purpose: Starts the session and holds shared helpers:
 *          require_login(), require_admin(), e() to escape output, clean() to clean input.
 */
session_start();

function require_login() {
    if (empty($_SESSION['user_id'])) {
        http_response_code(401);
        exit('<p>Please log in.</p>');
    }
}

function require_admin() {
    require_login();
    if (($_SESSION['role'] ?? '') !== 'Admin') {
        http_response_code(403);
        exit('<p>Admins only.</p>');
    }
}

function isAdmin() {
    return isset($_SESSION["role"]) && $_SESSION["role"] == "Admin";
}
function getUserID() {
    if (isset($_SESSION['user_id'])) {
        return $_SESSION['user_id'];
    }
    return -1;
}

function e($s) {
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}

function clean($s) {
    return trim(strip_tags($s ?? ''));
}