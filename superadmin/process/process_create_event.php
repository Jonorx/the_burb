<?php
session_start();

header('Content-Type: application/json');

require_once "../classes/Moderator.php";
$moderator = new Moderator;

// Collect POST data
$event_title    = $_POST['event_title'] ?? null;
$event_desc     = $_POST['event_description'] ?? null;
$event_location = $_POST['event_location'] ?? null;
$event_date     = $_POST['event_date'] ?? null;
$event_time     = $_POST['event_time'] ?? null;

// Validation
if(!$event_title || !$event_date || !$event_time){
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit;
}

// Handle file upload
$event_image = null;
if (isset($_FILES['event_image']) && $_FILES['event_image']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = "../../uploads/event/";
    // Ensure directory exists
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileName = time() . "_" . basename($_FILES['event_image']['name']);
    $targetFile = $uploadDir . $fileName;

    if (move_uploaded_file($_FILES['event_image']['tmp_name'], $targetFile)) {
        $event_image = $fileName; 
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to upload image"]);
        exit;
    }
}


$success = $moderator->createEvent(
    $event_title,
    $event_desc,
    $event_location,
    $event_date,
    $event_time,
    $_SESSION['moderator_online'],
    $_SESSION['current_community'],
    $event_image 
);

if($success){
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to create event"]);
}
