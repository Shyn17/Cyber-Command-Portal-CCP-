<?php
include_once __DIR__ . '/../../includes/helpers.php';

requireAuth();
$data = getJsonInput();
$limit = 10;
if (isset($data->limit) && intval($data->limit) > 0) {
    $limit = min(50, intval($data->limit));
}

$conn = getDbConnection();
$stmt = $conn->prepare('SELECT id, message, incident_id, is_manual, created_at FROM alerts ORDER BY created_at DESC LIMIT ?');
$stmt->bind_param('i', $limit);
$stmt->execute();
$result = $stmt->get_result();
$alerts = [];
while ($row = $result->fetch_assoc()) {
    $alerts[] = $row;
}
jsonResponse('success', 'Alerts retrieved', ['alerts' => $alerts]);
?>