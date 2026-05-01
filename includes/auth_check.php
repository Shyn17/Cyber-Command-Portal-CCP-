<?php
include_once __DIR__ . '/helpers.php';

function requireLogin() {
    return requireAuth();
}

function requireAdmin() {
    return requireRole('admin');
}
