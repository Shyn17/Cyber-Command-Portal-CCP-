<?php
session_start();
include("../../config/db.php");

$data = json_decode(file_get_contents("php://input"));

$user_id = $_SESSION['user_id'];
$title = $data->title;
$description = $data->description;
$type = $data->type;

// AI classification
$severity = "Low";
if (strpos(strtolower($description), "phishing") !== false) {
    $severity = "High";
}

$sql = "INSERT INTO incidents (user_id,title,description,type,severity)
        VALUES ('$user_id','$title','$description','$type','$severity')";

if ($conn->query($sql)) {

    // Create alert
    $conn->query("INSERT INTO alerts (message) VALUES ('New $type incident reported!')");

    echo json_encode(["message" => "Incident reported"]);
}
?>