<?php
include_once __DIR__ . '/../../includes/helpers.php';

$session = requireAuth();
$data = getJsonInput();

$title = sanitizeText(requireJsonField($data, 'title'));
$description = sanitizeText(requireJsonField($data, 'description'));
$type = sanitizeText(requireJsonField($data, 'type'));

$allowedTypes = ['phishing', 'malware', 'unauthorized access', 'data leak', 'suspicious', 'other'];
if (!in_array(strtolower($type), $allowedTypes, true)) {
    $type = 'other';
}

$classify = buildSeverity($type, $description);
$severity = $classify['severity'];
$risk_score = $classify['risk_score'];
$userId = $session['user_id'];
$userName = $session['name'] ?? 'User';

$conn = getDbConnection();
$stmt = $conn->prepare('INSERT INTO incidents (user_id, title, description, type, severity, risk_score) VALUES (?, ?, ?, ?, ?, ?)');
$stmt->bind_param('isssii', $userId, $title, $description, $type, $severity, $risk_score);
if (!$stmt->execute()) {
    jsonResponse('error', 'Unable to create incident', null, 500);
}

$incidentId = $stmt->insert_id;
$stmt->close();

$historyStmt = $conn->prepare('INSERT INTO incident_history (incident_id, status, note) VALUES (?, ?, ?)');
$status = 'reported';
$note = 'Incident created and auto-classified';
$historyStmt->bind_param('iss', $incidentId, $status, $note);
$historyStmt->execute();
$historyStmt->close();

$alertMessage = sprintf('New %s severity %s incident reported by %s.', ucfirst($severity), ucfirst($type), $userName);
$alertStmt = $conn->prepare('INSERT INTO alerts (message, incident_id, is_manual) VALUES (?, ?, 0)');
$alertStmt->bind_param('si', $alertMessage, $incidentId);
$alertStmt->execute();
$alertStmt->close();

jsonResponse('success', 'Incident reported', ['severity' => $severity, 'risk_score' => $risk_score, 'incident_id' => $incidentId]);
?>