<?php
include_once __DIR__ . '/../../includes/helpers.php';

$session = requireAuth();
jsonResponse('success', 'Authenticated', [
    'user_id' => $session['user_id'],
    'name' => $session['name'] ?? null,
    'email' => $session['email'] ?? null,
    'role' => $session['role'] ?? null,
]);
