<?php
include_once __DIR__ . '/../../includes/helpers.php';

$data = getJsonInput();
$emailRaw = requireJsonField($data, 'email');
$password = requireJsonField($data, 'password');
$email = sanitizeEmail($emailRaw);

if (!$email) {
    jsonResponse('error', 'Invalid email address', null, 422);
}

$conn = getDbConnection();
$stmt = $conn->prepare('SELECT id, name, email, password, role FROM users WHERE email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user || !password_verify($password, $user['password'])) {
    jsonResponse('error', 'Invalid credentials', null, 401);
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$_SESSION['user_id'] = $user['id'];
$_SESSION['name'] = $user['name'];
$_SESSION['email'] = $user['email'];
$_SESSION['role'] = $user['role'];

jsonResponse('success', 'Login successful', [
    'user_id' => $user['id'],
    'name' => $user['name'],
    'role' => $user['role'],
]);
?>