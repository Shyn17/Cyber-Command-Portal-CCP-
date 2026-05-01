<?php
include("../../config/db.php");

$result = $conn->query("SELECT * FROM alerts ORDER BY created_at DESC LIMIT 5");

$alerts = [];

while ($row = $result->fetch_assoc()) {
    $alerts[] = $row;
}

echo json_encode($alerts);
?>