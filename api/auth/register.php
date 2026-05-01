<?php
include_once __DIR__ . '/../../includes/helpers.php';

$data = getJsonInput();
$name = sanitizeText(requireJsonField($data, 'name'));
$emailRaw = requireJsonField($data, 'email');
$email = sanitizeEmail($emailRaw);
$password = requireJsonField($data, 'password');

if (!$email) {
    jsonResponse('error', 'Invalid email address', null, 422);
}

$conn = getDbConnection();
$stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    jsonResponse('error', 'Email is already registered', null, 409);
}
$stmt->close();

$role = 'user';
$result = $conn->query('SELECT COUNT(*) AS total FROM users');
if ($result) {
    $row = $result->fetch_assoc();
    if (isset($row['total']) && intval($row['total']) === 0) {
        $role = 'admin';
    }
}

$hash = password_hash($password, PASSWORD_BCRYPT);
$stmt = $conn->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
$stmt->bind_param('ssss', $name, $email, $hash, $role);
if ($stmt->execute()) {
    jsonResponse('success', 'Registration successful', ['role' => $role]);
}

jsonResponse('error', 'Registration failed', null, 500);
?>