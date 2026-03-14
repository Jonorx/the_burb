<?php
session_start();
header('Content-Type: application/json');

require_once "../classes/Moderator.php";
$moderator = new Moderator;

$id = $_POST['event_id'] ?? null;
$comId = $_SESSION['current_community'];

if (!$id) {
    echo json_encode(["status" => "error", "message" => "Missing event ID"]);
    exit;
}

// 1. Get existing event
$existing = $moderator->getEventById($id, $comId);

if (!$existing) {
    echo json_encode(["status" => "error", "message" => "Event not found"]);
    exit;
}

// 2. Use existing values if fields are empty
$title     = $_POST['event_title']       ?: $existing['event_title'];
$desc      = $_POST['event_description'] ?: $existing['event_description'];
$location  = $_POST['event_location']    ?: $existing['event_location'];
$date      = $_POST['event_date']        ?: $existing['event_date'];
$time      = $_POST['event_time']        ?: $existing['event_time'];

// 3. Handle image
$image = $existing['event_image'];

if (!empty($_FILES['event_image']['name']) && $_FILES['event_image']['error'] === 0) {
    $filename = time() . "_" . basename($_FILES['event_image']['name']);
    $target = "../uploads/event/" . $filename;
    move_uploaded_file($_FILES['event_image']['tmp_name'], $target);
    $image = $filename;
}

// 4. Update event
$success = $moderator->updateEvent($id, $title, $desc, $location, $date, $time, $image);

echo json_encode([
    "status" => $success ? "success" : "error",
    "message" => $success ? "Event updated successfully" : "Failed to update event"
]);
