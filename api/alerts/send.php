<?php
include_once __DIR__ . '/../../includes/helpers.php';

requireAuth();
$data = getJsonInput();
$message = sanitizeText(requireJsonField($data, 'message'));
if (strlen($message) < 5) {
    jsonResponse('error', 'Alert message must be at least 5 characters', null, 422);
}

$conn = getDbConnection();
$stmt = $conn->prepare('INSERT INTO alerts (message, is_manual) VALUES (?, 1)');
$stmt->bind_param('s', $message);
if (!$stmt->execute()) {
    jsonResponse('error', 'Unable to create alert', null, 500);
}
jsonResponse('success', 'Alert created', ['alert_id' => $stmt->insert_id]);
?>