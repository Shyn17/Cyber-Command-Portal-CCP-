<?php
include_once __DIR__ . '/../../includes/helpers.php';

requireAuth();
$data = getJsonInput();
$incidentId = intval(requireJsonField($data, 'incident_id'));
$status = sanitizeText(requireJsonField($data, 'status'));

$allowed = ['reported', 'investigating', 'resolved'];
if (!in_array($status, $allowed, true)) {
    jsonResponse('error', 'Invalid incident status', null, 422);
}

$conn = getDbConnection();
$stmt = $conn->prepare('UPDATE incidents SET status = ? WHERE id = ?');
$stmt->bind_param('si', $status, $incidentId);
if (!$stmt->execute()) {
    jsonResponse('error', 'Unable to update incident status', null, 500);
}

$note = 'Status changed to ' . $status;
$historyStmt = $conn->prepare('INSERT INTO incident_history (incident_id, status, note) VALUES (?, ?, ?)');
$historyStmt->bind_param('iss', $incidentId, $status, $note);
$historyStmt->execute();

$alertMessage = sprintf('Incident #%d status changed to %s.', $incidentId, ucfirst($status));
$alertStmt = $conn->prepare('INSERT INTO alerts (message, incident_id, is_manual) VALUES (?, ?, 0)');
$alertStmt->bind_param('si', $alertMessage, $incidentId);
$alertStmt->execute();

jsonResponse('success', 'Incident updated', ['incident_id' => $incidentId, 'status' => $status]);
?>