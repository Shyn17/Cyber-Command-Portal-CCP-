<?php
include_once __DIR__ . '/../../includes/helpers.php';

$session = requireAuth();
$data = getJsonInput();

$conn = getDbConnection();
$filters = [];
$params = [];
$types = '';

$sql = 'SELECT i.id, i.title, i.description, i.type, i.severity, i.status, i.risk_score, i.created_at, i.updated_at, u.name AS reporter, u.email AS reporter_email FROM incidents i JOIN users u ON u.id = i.user_id';

if ($session['role'] !== 'admin') {
    $filters[] = 'i.user_id = ?';
    $params[] = $session['user_id'];
    $types .= 'i';
}

if (isset($data->type) && strlen(trim($data->type)) > 0) {
    $filters[] = 'i.type = ?';
    $params[] = sanitizeText($data->type);
    $types .= 's';
}
if (isset($data->severity) && strlen(trim($data->severity)) > 0) {
    $filters[] = 'i.severity = ?';
    $params[] = sanitizeText($data->severity);
    $types .= 's';
}
if (isset($data->status) && strlen(trim($data->status)) > 0) {
    $filters[] = 'i.status = ?';
    $params[] = sanitizeText($data->status);
    $types .= 's';
}

if (!empty($filters)) {
    $sql .= ' WHERE ' . implode(' AND ', $filters);
}
$sql .= ' ORDER BY i.created_at DESC';

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    jsonResponse('error', 'Query build failed', null, 500);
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

$incidents = [];
while ($row = $result->fetch_assoc()) {
    $incidents[] = $row;
}

jsonResponse('success', 'Incident list retrieved', ['incidents' => $incidents]);
?>