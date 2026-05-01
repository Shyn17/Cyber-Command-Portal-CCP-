<?php
include_once __DIR__ . '/../../includes/helpers.php';

$session = requireAuth();
$data = getJsonInput();
$incidentId = intval(requireJsonField($data, 'incident_id'));

$conn = getDbConnection();
$sql = 'SELECT h.id, h.status, h.note, h.changed_at FROM incident_history h JOIN incidents i ON i.id = h.incident_id';
$params = [];
$types = '';

if ($session['role'] !== 'admin') {
    $sql .= ' WHERE i.user_id = ? AND i.id = ?';
    $params[] = $session['user_id'];
    $params[] = $incidentId;
    $types .= 'ii';
} else {
    $sql .= ' WHERE i.id = ?';
    $params[] = $incidentId;
    $types .= 'i';
}

$sql .= ' ORDER BY h.changed_at DESC';
$stmt = $conn->prepare($sql);
if ($stmt === false) {
    jsonResponse('error', 'Unable to prepare history query', null, 500);
}
if (!empty($params)) {
    $bindNames = [$types];
    for ($i = 0; $i < count($params); $i++) {
        $bindNames[] = &$params[$i];
    }
    call_user_func_array([$stmt, 'bind_param'], $bindNames);
}
$stmt->execute();
$result = $stmt->get_result();
$history = [];
while ($row = $result->fetch_assoc()) {
    $history[] = $row;
}
jsonResponse('success', 'History retrieved', ['history' => $history]);
?>